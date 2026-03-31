<?php
// Start session only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/databasecafeteria.php';
require_once '../authentication/auth_check.php';
include '../authentication/auth_check.php'; // Pastikan user logged in, dan session valid

$user_id = $_SESSION['user_id'] ?? null;
$cart = $_SESSION['cart'] ?? [];

if (!$user_id) {
    header("Location: ../authentication/login.php");
    exit;
}

if (empty($cart)) {
    header("Location: homepage.php?msg=cart_empty");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit;
}

$order_type = $_POST['order_type'] ?? 'dine_in';
$payment_method = $_POST['payment_method'] ?? 'cash';

try {
    $pdo->beginTransaction();

    // 1) Create cart record
    $stmt = $pdo->prepare("INSERT INTO carts (user_id) VALUES (?)");
    $stmt->execute([$user_id]);
    $cart_id = $pdo->lastInsertId();

    $total = 0;

    // 2) Insert cart_items
    foreach ($cart as $item_id => $qty) {
        $stmt = $pdo->prepare("SELECT item_id, name, price FROM menu_items WHERE item_id = ?");
        $stmt->execute([$item_id]);
        $item = $stmt->fetch();

        if ($item) {
            $subtotal = $item['price'] * $qty;
            $total += $subtotal;

            $stmt = $pdo->prepare("
                INSERT INTO cart_items (cart_id, item_id, quantity, price_at_time)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$cart_id, $item_id, $qty, $item['price']]);
        }
    }

    // 3) Create order record
    $order_number = 'ORD' . date("Ymd") . rand(1000, 9999);

    $stmt = $pdo->prepare("
        INSERT INTO orders 
        (user_id, cart_id, order_number, total_amount, order_type, payment_method, order_status, payment_status)
        VALUES (?, ?, ?, ?, ?, ?, 'pending', 'pending')
    ");
    $stmt->execute([$user_id, $cart_id, $order_number, $total, $order_type, $payment_method]);
    $order_id = $pdo->lastInsertId();

    // 4) Insert order_items
    // it is to copy the cart items to order_items, 
    // so that even if the menu item details change later, 
    // the order record will still reflect the original details at the time of order placement.
    foreach ($cart as $item_id => $qty) {
        $stmt = $pdo->prepare("SELECT item_id, name, price, type FROM menu_items WHERE item_id = ?");
        $stmt->execute([$item_id]);
        $item = $stmt->fetch();

        if ($item) {
            $subtotal = $item['price'] * $qty;

            $stmt = $pdo->prepare("
                INSERT INTO order_items 
                (order_id, item_id, item_name, quantity, unit_price, total_price, type)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $order_id,
                $item_id,
                $item['name'],
                $qty,
                $item['price'],
                $subtotal,
                $item['type'] ?? 'a_la_carte'
            ]);
        }
    }

    // 5) Create payments record
    $stmt = $pdo->prepare("
        INSERT INTO payments (order_id, user_id, payment_method, payment_status, amount)
        VALUES (?, ?, ?, 'pending', ?)
    ");
    $stmt->execute([$order_id, $user_id, $payment_method, $total]);

    $pdo->commit();

    // Clear cart session
    $_SESSION['cart'] = [];

    // 6) Redirect based on payment method
    if ($payment_method === 'online') {
        // it is to redirect to toyyibpay_create_bill.php with order_id as query parameter, 
        // so that the bill can be created for that order
        header("Location: toyyibpay_create_bill.php?order_id=" . $order_id);
        exit;
    } else {
        // Cash → redirect ke order_success.php dulu, 
        // so that user can see the order details and the notice to proceed with cash payment at counter. 
        // The order will be updated to 'paid' once cashier confirms the payment at counter.
        header("Location: order_success.php?order_id=" . $order_id);
        exit;
    }

} catch (Exception $e) {
    $pdo->rollBack();
    
    // Log error untuk debugging
    error_log("Place order error: " . $e->getMessage());
    
    // show the mesej error to user, and suggest to try again or contact support
    die("Sorry, there was an error processing your order. Please try again or contact support.");
}
?>