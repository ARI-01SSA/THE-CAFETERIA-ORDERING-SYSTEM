<?php
session_start();
include '../config/databasecafeteria.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // First delete related cart items
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE item_id = ?");
        $stmt->execute([$id]);
        
        // Then delete the menu item
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE item_id = ?");
        $stmt->execute([$id]);
        
        // Commit transaction
        $pdo->commit();
        
    } catch (PDOException $e) {
        // Rollback if something went wrong
        $pdo->rollBack();
        // Handle error appropriately
        $_SESSION['error'] = "Cannot delete menu item. It may be referenced in orders.";
    }
}
header("Location: manage_menu.php");
exit;
?>