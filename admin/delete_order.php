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
        
        // Delete order_items first (foreign key constraint)
        $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->execute([$order_id]);
        
        // Delete payments record
        $stmt = $pdo->prepare("DELETE FROM payments WHERE order_id = ?");
        $stmt->execute([$order_id]);
        
        // Delete order
        $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
        $stmt->execute([$order_id]);
        
        // $pdo->commit() is to finalize the transaction, 
        // ensuring all deletions are applied together. 
        // If any step fails, we can roll back to maintain data integrity.
        $pdo->commit();
        
        // Redirect back to manage orders page with success message
        header("Location: manageorder.php?msg=deleted");
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        
        error_log("Delete order error: " . $e->getMessage());
        header("Location: manageorder.php?error=delete_failed");
        exit;
    }
} else {
    header("Location: manageorder.php");
    exit;
}
?>