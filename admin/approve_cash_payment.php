<?php
session_start();
require_once '../config/databasecafeteria.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authentication/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    
    try {
        $pdo->beginTransaction();
        
        // Update payment status to 'paid'
        $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'paid', order_status = 'preparing' WHERE order_id = ? AND payment_method = 'cash' AND payment_status = 'pending'");
        $stmt->execute([$order_id]);
        
        // Update payments table
        $stmt2 = $pdo->prepare("UPDATE payments SET payment_status = 'paid' WHERE order_id = ?");
        $stmt2->execute([$order_id]);
        
        $pdo->commit();
        
        header("Location: manageorder.php?msg=cash_approved");
        exit;
        
    } catch (Exception $e) {
        // Safely attempt to roll back only if a transaction is active
        try {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        } catch (Exception $rollbackError) {
            // Log rollback error but do not halt execution
            error_log("Rollback error after cash approval failure: " . $rollbackError->getMessage());
        }
        
        // Log the original error
        error_log("Cash approval error: " . $e->getMessage());
        
        // Redirect with error message
        header("Location: manageorder.php?error=approval_failed");
        exit;
    }
} else {
    header("Location: manageorder.php");
    exit;
}
?>