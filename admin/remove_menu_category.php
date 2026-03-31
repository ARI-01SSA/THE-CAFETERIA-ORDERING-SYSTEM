<?php
session_start();
include '../config/databasecafeteria.php';

$item_id = $_GET['item_id'] ?? null;
$category_id = $_GET['category_id'] ?? null;

if ($item_id && $category_id) {
    // Set category_id ke NULL → remove dari kategori
    $stmt = $pdo->prepare("UPDATE menu_items SET category_id = NULL WHERE item_id = ?");
    $stmt->execute([$item_id]);
}

// Balik semula ke view_category
header("Location: view_category.php?id=" . $category_id);
exit;
?>