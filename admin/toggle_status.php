<?php
include '../config/databasecafeteria.php';

$id = $_POST['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("UPDATE menu_items SET status = 
        CASE WHEN status='available' THEN 'unavailable' ELSE 'available' END 
        WHERE item_id = ?");
    $stmt->execute([$id]);
}
header("Location: menupage.php");
exit;
?>