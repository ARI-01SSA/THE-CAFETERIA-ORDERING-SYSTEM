<?php
session_start();
require_once '../config/databasecafeteria.php';

header("Content-Type: application/json");


$user_id = $_SESSION['user_id'] ?? 0;
$order_id = (int)($_GET['order_id'] ?? 0);

if ($user_id <= 0 || $order_id <= 0) {
    echo json_encode(["success" => false, "error" => "Invalid request"]);
    exit;
}

// it is to check the order status and payment status of the order for the user
$stmt = $pdo->prepare("
    SELECT order_status, payment_status 
    FROM orders 
    WHERE order_id = ? AND user_id = ?
");

$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);


// If order not found or does not belong to user, return error
if (!$order) {
    echo json_encode(["success" => false, "error" => "Order not found"]);
    exit;
}

// Return order status and payment status as JSON response
echo json_encode([
    "success" => true,
    "order_status" => $order['order_status'],
    "payment_status" => $order['payment_status']
]);
exit;
?>