<?php
session_start();
require_once '../config/databasecafeteria.php';
require_once '../authentication/auth_check.php'; // Pastikan fail ini wujud

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    $user_id = $_SESSION['user_id'];

    // 1. Semak sama ada order ini milik user dan statusnya boleh dibatalkan
    $stmt = $pdo->prepare("
        SELECT order_status, payment_status 
        FROM orders 
        WHERE order_id = ? AND user_id = ?
    ");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();

    if (!$order) {
        // Order tidak wujud atau bukan milik user
        header("Location: homepage.php");
        exit;
    }

    $current_status = $order['order_status'];
    $payment_status = $order['payment_status'];

    // 2. Tentukan sama ada boleh dibatalkan
    $allowed_statuses = ['pending', 'preparing']; // Hanya status ini boleh dibatalkan
    if (!in_array($current_status, $allowed_statuses)) {
        // Status tidak boleh dibatalkan – redirect dengan mesej error (optional)
        header("Location: track_order.php?order_id=" . $order_id . "&error=cannot_cancel");
        exit;
    }

    // 3. Jika payment sudah 'paid', kita perlu refund (tandakan sebagai refunded)
    if ($payment_status === 'paid') {
        // Update orders: status jadi 'canceled', payment_status jadi 'refunded'
        $update = $pdo->prepare("
            UPDATE orders 
            SET order_status = 'cancelled', payment_status = 'refunded' 
            WHERE order_id = ?
        ");
        $update->execute([$order_id]);

        // Update juga jadual payments (optional, untuk rekod)
        $updatePay = $pdo->prepare("
            UPDATE payments 
            SET payment_status = 'refunded' 
            WHERE order_id = ?
        ");
        $updatePay->execute([$order_id]);
    } else {
        // Belum bayar – teruskan cancel, payment_status kekal 'pending' atau 'failed'
        $update = $pdo->prepare("
            UPDATE orders 
            SET order_status = 'cancelled' 
            WHERE order_id = ?
        ");
        $update->execute([$order_id]);
    }

    // 4. Redirect kembali ke halaman track order
    header("Location: track_order.php?order_id=" . $order_id);
    exit;

} else {
    // Bukan POST request atau tiada order_id
    header("Location: homepage.php");
    exit;
}
?>