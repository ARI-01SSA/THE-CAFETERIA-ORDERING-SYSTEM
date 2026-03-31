<?php
session_start();
require_once "../config/databasecafeteria.php";

$id = $_POST['item_id'];
$name = $_POST['name'];
$desc = $_POST['description'];
$price = $_POST['price'];
$category = $_POST['category_id'];
$type = $_POST['type'];
$status = $_POST['status'];

$imageSql = "";
$params = [$name, $desc, $price, $category, $type, $status];

if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $imageName);
    $imageSql = ", image=?";
    $params[] = $imageName;
}

$params[] = $id;

$sql = "
UPDATE menu_items 
SET name=?, description=?, price=?, category_id=?, type=?, status=?
$imageSql
WHERE item_id=?
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

header("Location: manage_menu.php");
exit;
?>