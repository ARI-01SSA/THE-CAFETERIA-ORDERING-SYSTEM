<?php
session_start();
require_once '../config/databasecafeteria.php';
require_once '../authentication/auth_check.php';

$user_id = $_SESSION['user_id'] ?? null;
$cart = $_SESSION['cart'] ?? [];

if (!$user_id) {
    header("Location: ../authentication/login.php");
    exit;
}

if (empty($cart)) {
    header("Location: homepage.php");
    exit;
}

// Get all available add‑on items
$addons = $pdo->query("SELECT item_id, name, price, image, status FROM menu_items WHERE type = 'add_on' ORDER BY name")->fetchAll();

// Get cart item details
$items = [];
$total = 0;
foreach ($cart as $item_id => $qty) {
    $stmt = $pdo->prepare("SELECT item_id, name, price FROM menu_items WHERE item_id=?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($item) {
        $item['qty'] = $qty;
        $item['subtotal'] = $item['price'] * $qty;
        $items[] = $item;
        $total += $item['subtotal'];
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <a href="homepage.php" class="btn btn-outline-secondary mb-3">← Back</a>

    <h3>Checkout</h3>

    <div class="row">
        <!-- Left column: Add‑on items -->
<div class="col-md-6">
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Add‑ons</h5>
        </div>
        <div class="card-body">
            <?php if (empty($addons)): ?>
                <p class="text-muted">No add‑ons available.</p>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($addons as $addon): 
                        $isAvailable = ($addon['status'] === 'available');
                    ?>
                        <div class="list-group-item d-flex align-items-center">
                            <!-- Image thumbnail -->
                            <?php if (!empty($addon['image'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($addon['image']) ?>" 
                                     alt="<?= htmlspecialchars($addon['name']) ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; margin-right: 15px;">
                            <?php else: ?>
                                <div style="width: 60px; height: 60px; background: #ddd; border-radius: 5px; margin-right: 15px;"></div>
                            <?php endif; ?>

                            <!-- Details -->
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong><?= htmlspecialchars($addon['name']) ?></strong>
                                    <span class="text-primary fw-bold">RM <?= number_format($addon['price'], 2) ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <!-- Status badge -->
                                    <?php if ($isAvailable): ?>
                                        <span class="badge bg-success">Available</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Unavailable</span>
                                    <?php endif; ?>
                                    
                                    <!-- ADD button (disabled if unavailable) -->
                                    <?php if ($isAvailable): ?>
                                        <a href="add_to_cart.php?item_id=<?= $addon['item_id'] ?>" class="btn btn-sm btn-success">+ ADD</a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-secondary" disabled>Unavailable</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

        <!-- Right column: order details -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Your Order</h5>
                </div>

                <div class="card-body">
                    <?php if (empty($items)): ?>
                        <p class="text-muted">Your cart is empty.</p>
                    <?php else: ?>
                        <ul class="list-group mb-3">
                            <?php foreach ($items as $item): ?>
                                <li class="list-group-item d-flex justify-content-between">
                                    <div>
                                        <?= htmlspecialchars($item['name']) ?> (x<?= (int)$item['qty'] ?>)
                                    </div>
                                    <div>
                                        RM <?= number_format($item['subtotal'], 2) ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total</span>
                            <span>RM <?= number_format($total, 2) ?></span>
                        </div>
                    <?php endif; ?>

                     <!-- Payment & Order Type Form -->
    <form method="POST" action="place_order.php" class="card mt-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="cash">Cash</option>
                        <option value="online">Online</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Order Type</label>
                    <select name="order_type" class="form-select" required>
                        <option value="dine_in">Dine In</option>
                        <option value="take_away">Take Away</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Place Order</button>
        </div>
    </form>

                </div>


            </div>
        </div>
    </div>
</div>

</body>
</html>