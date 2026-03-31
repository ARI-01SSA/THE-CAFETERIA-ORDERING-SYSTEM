<?php
session_start();
require_once '../config/databasecafeteria.php';

$user_id = $_SESSION['user_id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT 
        order_id, order_number, total_amount, order_status, payment_status, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);

$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($history);
exit;
?>
