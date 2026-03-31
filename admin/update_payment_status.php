<?php
session_start();
require_once '../config/databasecafeteria.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['role'] === 'admin') {
    $order_id = $_POST['order_id'];
    
    // Update payment to paid and auto-move status to preparing
    $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'paid', order_status = 'preparing' WHERE order_id = ?");
    $stmt->execute([$order_id]);
    
    header("Location: manageorder.php");
    exit;
}
?>
