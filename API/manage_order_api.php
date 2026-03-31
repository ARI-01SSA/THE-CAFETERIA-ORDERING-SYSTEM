<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load database configuration
require_once '../config/databasecafeteria.php';

// Set header JSON
header("Content-Type: application/json");

// 1. SEMAK HAK AKSES - HANYA ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401); // Unauthorized
    echo json_encode([
        'success' => false,
        'error' => 'Unauthorized access. Admin privileges required.'
    ]);
    exit;
}

// 2. AMBIL DATA PESANAN DENGAN PENGENDALIAN RALAT
try {
    // Query dengan kolom yang spesifik (pilih yang perlu sahaja)
    // Elakkan guna SELECT * untuk prestasi lebih baik
    $sql = "
        SELECT 
            o.order_id,
            o.order_number,
            o.total_amount,
            o.order_type,
            o.payment_method,
            o.payment_status,
            o.order_status,
            o.created_at,
            u.user_id,
            u.username,
            u.phone,
            u.email
        FROM orders o
        INNER JOIN users u ON o.user_id = u.user_id
        ORDER BY o.created_at DESC
        LIMIT 500
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 3. FORMAT DATA UNTUK RESPONSE
    // Tambah formatted fields untuk memudahkan frontend
    foreach ($orders as &$order) {

    try{
        // Ambil item dalam pesanan
        $stmtItems = $pdo->prepare("SELECT item_name, quantity, total_price FROM order_items WHERE order_id = ?");
        $stmtItems->execute([$order['order_id']]);
        $order['items'] = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching order items for order_id " . $order['order_id'] . ": " . $e->getMessage());
        $order['items'] = []; // Set kosong jika ada ralat
    }


        // Format tarikh
        $order['formatted_date'] = date('d/m/Y H:i', strtotime($order['created_at']));
        
        // Format amount dengan simbol RM
        $order['formatted_amount'] = 'RM ' . number_format($order['total_amount'], 2);
        
        // Tambah badge class untuk Bootstrap
        $order['status_badge'] = match($order['order_status']) {
            'pending' => 'bg-warning',
            'preparing' => 'bg-info',
            'ready' => 'bg-primary',
            'completed' => 'bg-success',
            'canceled' => 'bg-danger',
            default => 'bg-secondary'
        };
        
        $order['payment_badge'] = match($order['payment_status']) {
            'pending' => 'bg-warning',
            'paid' => 'bg-success',
            'failed' => 'bg-danger',
            'refunded' => 'bg-secondary',
            default => 'bg-secondary'
        };
    }
    
    // 4. HANTAR RESPONSE BERJAYA
    echo json_encode([
        'success' => true,
        'data' => $orders,
        'count' => count($orders),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
} catch (PDOException $e) {

// 5. PENGENDALIAN RALAT DATABASE
    // Log error untuk debugging (tidak dipaparkan kepada user)
    error_log("Manage Order API Error: " . $e->getMessage());
    error_log("SQL State: " . $e->getCode());
    
    // Response error yang selamat (tanpa detail SQL)
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error occurred. Please try again later.'
    ]);
    
} catch (Exception $e) {
    // 6. PENGENDALIAN RALAT UMUM
    error_log("Manage Order API General Error: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'An unexpected error occurred.'
    ]);
}
unset($order);
?>