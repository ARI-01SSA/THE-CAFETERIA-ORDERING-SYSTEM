<?php
session_start();
require_once '../config/databasecafeteria.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authentication/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT payment_status FROM orders WHERE order_id = ?");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch();

        if (!$order) {
            throw new Exception("Order not found");
        }

        if ($order['payment_status'] === 'paid') {
            // Paid order → cancel and mark as refunded
            $stmt = $pdo->prepare("UPDATE orders SET order_status = 'cancelled', payment_status = 'refunded' WHERE order_id = ?");
            $stmt->execute([$order_id]);

            $stmt2 = $pdo->prepare("UPDATE payments SET payment_status = 'refunded' WHERE order_id = ?");
            $stmt2->execute([$order_id]);
        } else {
            // Unpaid order → just cancel (keep payment_status as is)
            $stmt = $pdo->prepare("UPDATE orders SET order_status = 'cancelled' WHERE order_id = ?");
            $stmt->execute([$order_id]);
        }

        $pdo->commit();
        header("Location: manageorder.php");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Cancel order error: " . $e->getMessage());
        header("Location: manageorder.php?error=cancel_failed");
        exit;
    }
} else {
    header("Location: manageorder.php");
    exit;
}
?>