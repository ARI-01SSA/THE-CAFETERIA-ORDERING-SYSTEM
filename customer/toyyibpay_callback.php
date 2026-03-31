<?php
require_once '../config/databasecafeteria.php';
require_once '../includes/email_helper.php';

// Log callback untuk debugging
$logData = [
    'time' => date('Y-m-d H:i:s'),
    'post' => $_POST,
    'get' => $_GET
];

$logFolder = __DIR__ . '/../logs';
if (!is_dir($logFolder)) {
    mkdir($logFolder, 0755, true);
}

file_put_contents(__DIR__ . '/../logs/toyyibpay_callback.log', json_encode($logData) . PHP_EOL, FILE_APPEND);

$billcode  = $_POST['billcode'] ?? $_GET['billcode'] ?? null;
$status_id = $_POST['status_id'] ?? $_GET['status_id'] ?? null;
$order_number = $_POST['order_id'] ?? $_GET['order_id'] ?? null;
$transaction_id = $_POST['transaction_id'] ?? $_GET['transaction_id'] ?? null;
$reason = $_POST['reason'] ?? $_GET['reason'] ?? ''; // Ambil reason dari callback

if (!$order_number) {
    http_response_code(400);
    echo "Missing order_id";
    exit;
}

try {
    $pdo->beginTransaction();
    
    // Cari order_id berdasarkan order_number
    $stmt = $pdo->prepare("SELECT order_id, user_id, total_amount FROM orders WHERE order_number = ?");
    $stmt->execute([$order_number]);
    $order = $stmt->fetch();

    if (!$order) {
        throw new Exception("Order not found: " . $order_number);
    }

    $order_id = $order['order_id'];

    // ToyyibPay status codes:
    // 1 = Success (Payment Approved)
    // 2 = Failed (explicit)
    // 3 = Pending or Failed - check reason
    
    if ($status_id == "1") {
        // ✅ Payment SUCCESSFUL
        $stmt = $pdo->prepare("
            UPDATE orders 
            SET payment_status = 'paid', 
                order_status = 'preparing' 
            WHERE order_number = ?
        ");
        $stmt->execute([$order_number]);

        $stmt_pay = $pdo->prepare("
            UPDATE payments 
            SET payment_status = 'paid', 
                bill_code = ?,
                transaction_id = ?
            WHERE order_id = ?
        ");
        $stmt_pay->execute([$billcode, $transaction_id, $order_id]);

        $pdo->commit();

        // Send email receipt
        if (function_exists('sendOrderReceipt')) {
            sendOrderReceipt($order_id);
        }

        echo "OK";
        
    } elseif ($status_id == "3") {
        // Check reason to determine if it's pending or failed
        if (stripos($reason, 'unsuccessful') !== false || stripos($reason, 'fail') !== false) {
            // ❌ Payment FAILED (Unsuccessful) → AUTO CANCEL ORDER
            $stmt = $pdo->prepare("
                UPDATE orders 
                SET payment_status = 'failed', 
                    order_status = 'cancelled' 
                WHERE order_number = ?
            ");
            $stmt->execute([$order_number]);
            
            $stmt_pay = $pdo->prepare("UPDATE payments SET payment_status = 'failed' WHERE order_id = ?");
            $stmt_pay->execute([$order_id]);
            
            $pdo->commit();
            echo "OK (failed - order cancelled)";
        } else {
            // ⏳ Payment PENDING (e.g., "Payment Pending")
            $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'pending' WHERE order_number = ?");
            $stmt->execute([$order_number]);
            
            $stmt_pay = $pdo->prepare("UPDATE payments SET payment_status = 'pending' WHERE order_id = ?");
            $stmt_pay->execute([$order_id]);
            
            $pdo->commit();
            echo "OK (pending)";
        }
        
    } elseif ($status_id == "2") {
        // Explicit failed → AUTO CANCEL ORDER
        $stmt = $pdo->prepare("
            UPDATE orders 
            SET payment_status = 'failed', 
                order_status = 'cancelled' 
            WHERE order_number = ?
        ");
        $stmt->execute([$order_number]);
        
        $stmt_pay = $pdo->prepare("UPDATE payments SET payment_status = 'failed' WHERE order_id = ?");
        $stmt_pay->execute([$order_id]);
        
        $pdo->commit();
        echo "OK (failed - order cancelled)";
        
    } else {
        // Payment failed for any other status_id → AUTO CANCEL ORDER
        $stmt = $pdo->prepare("
            UPDATE orders 
            SET payment_status = 'failed', 
                order_status = 'cancelled' 
            WHERE order_number = ?
        ");
        $stmt->execute([$order_number]);
        
        $stmt_pay = $pdo->prepare("UPDATE payments SET payment_status = 'failed' WHERE order_id = ?");
        $stmt_pay->execute([$order_id]);
        
        $pdo->commit();
        echo "OK";
    }
    
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("ToyyibPay Callback Error: " . $e->getMessage());
    http_response_code(500);
    echo "Error processing callback";
}
exit;
?>