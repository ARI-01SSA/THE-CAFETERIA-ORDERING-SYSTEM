<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/databasecafeteria.php';

// CHECK: user still active?
$stmt = $pdo->prepare("SELECT user_id FROM users WHERE user_id = ? AND deleted = 0");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    // User dah didelete, logoutkan segera
    session_destroy();
    header("Location: login.php?msg=account_deleted");
    exit;
}
?>