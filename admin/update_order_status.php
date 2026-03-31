<?php
session_start();
require_once '../config/databasecafeteria.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authentication/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    // Update order status in database
    $stmt = $pdo->prepare("UPDATE orders SET order_status=? WHERE order_id=?");
    $stmt->execute([$order_status, $order_id]);

    header("Location: manageorder.php");
    exit;
}
