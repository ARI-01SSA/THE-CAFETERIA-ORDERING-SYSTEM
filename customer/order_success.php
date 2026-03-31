<?php
session_start();
require_once '../config/databasecafeteria.php';
require_once '../authentication/auth_check.php';

$user_id = $_SESSION['user_id'] ?? null;
$order_id = $_GET['order_id'] ?? null;

if (!$user_id || !$order_id) {
    header("Location: homepage.php");
    exit;
}

// Ambil order ikut order_id + user_id untuk pastikan user hanya bisa lihat order dia sendiri
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found.");
}

// Ambil item dalam order
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cash-notice {
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="text-success mb-2">Order Successful! 🎉</h3>
            <p class="mb-1"><strong>Order Number:</strong> <?= htmlspecialchars($order['order_number']) ?></p>
            <p class="mb-1"><strong>Order Status:</strong> 
                <span class="badge bg-<?= $order['order_status'] == 'pending' ? 'warning' : 'info' ?>">
                    <?= ucfirst($order['order_status']) ?>
                </span>
            </p>
            <p class="mb-1"><strong>Payment Status:</strong> 
                <span class="badge bg-<?= $order['payment_status'] == 'paid' ? 'success' : 'warning' ?>">
                    <?= ucfirst($order['payment_status']) ?>
                </span>
            </p>
            
            <!-- NOTICE UNTUK CASH PAYMENT -->
            <?php if ($order['payment_method'] == 'cash' && $order['payment_status'] == 'pending'): ?>
                <div class="cash-notice">
                    <h5 class="text-warning">⚠️ Cash Payment Pending</h5>
                    <p class="mb-0">Please proceed to the counter and make your payment. 
                       Your order will be processed once payment is confirmed by staff.</p>
                </div>
            <?php endif; ?>

            <!-- NOTICE UNTUK ONLINE PAYMENT -->
            <?php if ($order['payment_method'] == 'online' && $order['payment_status'] == 'pending'): ?>
                <div class="alert alert-info">
                    <h5>🔄 Processing Payment</h5>
                    <p class="mb-0">Your online payment is being processed. 
                       You will receive an email confirmation once payment is successful.</p>
                </div>
            <?php endif; ?>

            <hr>

            <h5>Your Order Summary</h5>
            <ul class="list-group mb-3">
                <?php foreach ($items as $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <?= htmlspecialchars($item['item_name']) ?>
                            <small class="text-muted">(x<?= (int)$item['quantity'] ?>)</small>
                        </div>
                        <span>RM <?= number_format($item['total_price'], 2) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="d-flex justify-content-between fw-bold">
                <span>Total:</span>
                <span>RM <?= number_format($order['total_amount'], 2) ?></span>
            </div>

            <hr>

            <p class="mb-1"><strong>Payment Method:</strong> 
                <span class="badge bg-secondary"><?= ucfirst($order['payment_method']) ?></span>
            </p>
            <p class="mb-3"><strong>Order Type:</strong> 
                <span class="badge bg-info"><?= ucfirst(str_replace('_', ' ', $order['order_type'])) ?></span>
            </p>

            <!-- BUTTON TRACK ORDER dan BACK TO MENU -->
            <div class="d-grid gap-2">
                <a href="track_order.php?order_id=<?= $order['order_id'] ?>" class="btn btn-primary">
                    Track Order Status
                </a>
                <a href="homepage.php" class="btn btn-outline-secondary">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include '../includes/footer.php'; ?>

</body>
</html>