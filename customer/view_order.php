<?php
session_start();
require_once '../config/databasecafeteria.php';
require_once '../authentication/auth_check.php';
include 'navbarcustomer.php';

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'] ?? null;

if (!$order_id) {
    header("Location: order_history.php");
    exit;
}

// Ambil order details (pastikan order milik user ini)
$stmt = $pdo->prepare("
    SELECT o.*, u.username 
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    WHERE o.order_id = ? AND o.user_id = ?
");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: order_history.php");
    exit;
}

// Ambil items
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background-color: #f8f9fa;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #3d536a;
        border-color: #3d536a;
    }
</style>
<body>

<div class="container mt-4">
    <a href="order_history.php" class="btn btn-outline-secondary mb-3">← Back to History</a>
    
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Order Details: <?= htmlspecialchars($order['order_number']) ?></h4>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <p><strong>Order Date:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                    <p><strong>Order Type:</strong> 
                        <span class="badge bg-info"><?= ucfirst(str_replace('_', ' ', $order['order_type'])) ?></span>
                    </p>
                </div>
                <div class="col-md-6">
                    <p><strong>Order Status:</strong> 
                        <span class="badge bg-<?= $order['order_status'] == 'pending' ? 'warning' : ($order['order_status'] == 'completed' ? 'success' : 'primary') ?>">
                            <?= ucfirst($order['order_status']) ?>
                        </span>
                    </p>
                    <p><strong>Payment Status:</strong> 
                        <span class="badge bg-<?= $order['payment_status'] == 'paid' ? 'success' : 'warning' ?>">
                            <?= ucfirst($order['payment_status']) ?>
                        </span>
                    </p>
                </div>
            </div>
            
            <h5>Items Ordered</h5>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                    </tr>

                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['item_name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>RM <?= number_format($item['unit_price'], 2) ?></td>
                        <td>RM <?= number_format($item['total_price'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>


                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="3" class="text-end">Total:</th>
                        <th>RM <?= number_format($order['total_amount'], 2) ?></th>
                    </tr>
                </tfoot>
            </table>
            
            <!-- Track Order Button -->
            <div class="text-center mt-4">
                <a href="track_order.php?order_id=<?= $order['order_id'] ?>" class="btn btn-primary">
                    Track This Order
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>