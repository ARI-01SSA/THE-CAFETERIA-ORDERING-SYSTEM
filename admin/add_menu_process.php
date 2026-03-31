<?php
session_start();
require_once "../config/databasecafeteria.php"; // Betulkan typo

$name = $_POST['name'];
$desc = $_POST['description'];
$price = $_POST['price'];
$category = $_POST['category_id'];
$type = $_POST['type'];

$imageName = null;
if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $imageName);
}

$stmt = $pdo->prepare("INSERT INTO menu_items (name, description, price, category_id, image, type) VALUES (?, ?, ?, ?, ?, ?)");
// Betulkan: hantar sebagai array, bukan string
$stmt->execute([$name, $desc, $price, $category, $imageName, $type]);

header("Location: manage_menu.php");
exit;
?>