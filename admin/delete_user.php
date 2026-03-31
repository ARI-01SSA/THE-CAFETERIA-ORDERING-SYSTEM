<?php
session_start();
include '../config/databasecafeteria.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Just mark as deleted, don't actually delete
    $stmt = $pdo->prepare("UPDATE users SET deleted = 1 WHERE user_id = ?");
    $stmt->execute([$id]);
    
    $_SESSION['success'] = "User deactivated successfully.";
    header("Location: users.php");
    exit;
}
?>