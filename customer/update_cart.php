<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json");

$item_id = (int)($_POST['item_id'] ?? 0);
$action  = $_POST['action'] ?? '';

if ($item_id <= 0 || $action === '') {
    echo json_encode(["success" => false]);
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!isset($_SESSION['cart'][$item_id])) {
    $_SESSION['cart'][$item_id] = 0;
}

if ($action === 'plus') {
    $_SESSION['cart'][$item_id]++;
}

if ($action === 'minus') {
    $_SESSION['cart'][$item_id]--;
    if ($_SESSION['cart'][$item_id] <= 0) {
        unset($_SESSION['cart'][$item_id]);
    }
}

echo json_encode(["success" => true]);
exit;
