<?php
require_once '../config/databasecafeteria.php';

$stmt = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($categories);
?>