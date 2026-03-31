<?php
session_start();
require_once '../config/databasecafeteria.php';

$status_id = $_GET['status_id'] ?? null;
$billcode  = $_GET['billcode'] ?? null;
$order_number = $_GET['order_id'] ?? null;

// find order_id from the order_number
$order_id = null;
if ($order_number) {
    $stmt = $pdo->prepare("SELECT order_id FROM orders WHERE order_number = ?");
    $stmt->execute([$order_number]);
    $order = $stmt->fetch();
    $order_id = $order['order_id'] ?? null;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .status-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 500px;">
            <div class="card-body text-center p-5">
                
                <?php if ($status_id == "1"): ?>
                    <div class="status-icon text-success">✅</div>
                    <h2 class="text-success mb-3">Payment Successful!</h2>
                    <p class="mb-4">Thank you for your payment. Your order has been confirmed and will be prepared soon.</p>
                    <p class="mb-4"><strong>Reference No:</strong> <?= htmlspecialchars($order_number) ?></p>
                    
                <?php else:?>
                    <div class="status-icon text-danger">❌</div>
                    <h2 class="text-danger mb-3">Payment Failed</h2>
                    <p class="mb-4">Sorry, your transaction was not successful. Please try again or choose another payment method.</p>
                    <p class="mb-4"><strong>Reference No:</strong> <?= htmlspecialchars($order_number) ?></p>
                    
                <?php endif; ?>

                <div class="mt-4">

                    <a href="<?php echo BASE_URL; ?>customer/homepage.php" class="btn btn-outline-secondary">
                        Back to Home
                    </a>  

                    </div>
                                      
            </div>
        </div>
    </div>
</body>
</html>