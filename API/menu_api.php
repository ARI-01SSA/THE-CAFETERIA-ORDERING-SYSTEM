<?php
require_once '../config/databasecafeteria.php';

$stmt = $pdo->query("SELECT item_id, name, price, image, status 
                     FROM menu_items ORDER BY created_at DESC");
$menu = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($menu);
?>