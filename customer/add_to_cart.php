<?php
session_start();
$item_id = $_GET['item_id'] ?? 0;
if ($item_id) {
    $_SESSION['cart'][$item_id] = ($_SESSION['cart'][$item_id] ?? 0) + 1;
}
header("Location: checkout.php");
exit;
?>