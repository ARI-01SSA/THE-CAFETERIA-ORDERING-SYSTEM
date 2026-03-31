<?php
require_once '../config/databasecafeteria.php';

$stmt = $pdo->query("SELECT status FROM cafeteria_status LIMIT 1");
$status = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($status);
?>