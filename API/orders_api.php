<?php
require_once '../config/databasecafeteria.php';

$stmt = $pdo->query("
    SELECT 
        o.order_id,
        o.order_number,
        u.username AS customer_name,
        o.total_amount,
        o.order_status,
        o.payment_status,
        o.payment_method,
        o.order_type,
        o.created_at
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    ORDER BY o.created_at DESC
");

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($orders);
exit;
?>
