<?php
session_start();
require_once '../config/databasecafeteria.php';
require_once '../authentication/auth_check.php'; 
include 'navbarcustomer.php';

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'] ?? null;

if (!$order_id) {
    header("Location: homepage.php");
    exit;
}


$stmt = $pdo->prepare("
    SELECT o.*, u.username
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    WHERE o.order_id = ? AND o.user_id = ?
");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: homepage.php");
    exit;
}

// Ambil items dalam order
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

$status = $order['order_status'];
$payment = $order['payment_status'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Track Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .track-card {
            max-width: 900px;
            margin: 40px auto;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .progress-step {
            height: 8px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .active-step {
            background-color: #28a745;
            box-shadow: 0 0 10px rgba(40,167,69,0.5);
        }
        .inactive-step {
            background-color: #ddd;
        }
        .step-label {
            font-size: 12px;
            margin-top: 5px;
            color: #666;
        }
        .step-active-label {
            color: #28a745;
            font-weight: bold;
        }
        .order-details {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        .cash-notice {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .status-update {
            font-size: 14px;
            color: #666;
            margin-top: 10px;
            text-align: center;
        }
        .refresh-indicator {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: white;
            padding: 5px 15px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            font-size: 12px;
            z-index: 1000;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="track-card bg-white">
        <!-- Back Button -->
        <div class="mb-3">
            <a href="order_history.php" class="btn btn-outline-secondary">Back</a>
        </div>
        
        <!-- Header -->
        <div class="text-center mb-4">
            <h2>Track Order</h2>
            <p class="text-muted">Order #<?= htmlspecialchars($order['order_number']) ?></p>
        </div>

        <!-- Progress Bar with Labels -->
        <div class="mb-4">
            <div class="d-flex justify-content-between mb-2">
                <?php
                // Define steps
                $steps = [
                    'pending' => 'Order Placed',
                    'paid' => 'Payment Confirmed',
                    'preparing' => 'Preparing',
                    'ready' => 'Ready for Pickup',
                    'completed' => 'Completed'
                ];
                
                // Current step index (untuk progress bar)
                $currentStep = match($status) {
                    'pending' => $payment === 'paid' ? 1 : 0,
                    'preparing' => 2,
                    'ready' => 3,
                    'completed' => 4,
                    'cancelled' => -1,
                    default => 0
                };
                
                // Special case: cash pending
                if ($payment === 'pending' && $order['payment_method'] === 'cash') {
                    $currentStep = 0;
                }
                ?>
                
                <?php foreach ($steps as $key => $label): ?>
                    <?php
                    $stepIndex = array_search($key, array_keys($steps));
                    $isActive = $stepIndex <= $currentStep && $currentStep >= 0 && $status !== 'cancelled';
                    $isCurrent = $stepIndex == $currentStep;
                    ?>
                    <div class="text-center" style="flex:1">
                        <div class="progress-step <?= $isActive ? 'active-step' : 'inactive-step' ?>" style="width:100%"></div>
                        <div class="step-label <?= $isCurrent ? 'step-active-label' : '' ?>">
                            <?= $label ?>
                            <?php if ($isCurrent): ?>
                                <span class="badge bg-success ms-1">✓</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Status Message -->
        <div class="status-update mb-3" id="statusMessage">
            <?php
            if ($status === 'cancelled') {
                echo '<div class="alert alert-danger">This order has been canceled.</div>';
            } elseif ($payment === 'pending' && $order['payment_method'] === 'cash') {
                echo '<div class="alert alert-warning">Waiting for cash payment confirmation at counter.</div>';
            } elseif ($status === 'pending' && $payment === 'paid') {
                echo '<div class="alert alert-info">Payment confirmed! Your order will be prepared soon.</div>';
            } elseif ($status === 'preparing') {
                echo '<div class="alert alert-primary">Your order is being prepared.</div>';
            } elseif ($status === 'ready') {
                echo '<div class="alert alert-success">Your order is ready for pickup!</div>';
            } elseif ($status === 'completed') {
                echo '<div class="alert alert-success text-center py-4">
                <span style="font-size: 3rem;">✓</span>
                <h4 class="mt-2">Order Completed</h4>
                <p class="mb-0">Thank you for ordering with us!</p>
                <p class="mb-0">We hope you enjoy your meal. Please come again!</p>
                </div>';   
            }
            ?>
        </div>

        <!-- Cash Notice (for payment = cash)) -->
        <?php if ($order['payment_method'] == 'cash' && $payment == 'pending'): ?>
            <div class="cash-notice">
                <h5 class="text-warning">The Cash Payment Is Pending!!!</h5>
                <p class="mb-0">Please proceed to the counter and show this order number to make payment. 
                   Your order will be processed once payment is confirmed.</p>
            </div>
        <?php endif; ?>

        <!-- Order table -->
        <div class="order-details">
            <h5 class="mb-3">Your Order</h5>

            <table class="table table-sm table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th class="text-end">Price</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['item_name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td class="text-end">RM <?= number_format($item['total_price'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end">Total:</th>
                        <th class="text-end">RM <?= number_format($order['total_amount'], 2) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Order Details Summary -->
        <div class="row mt-3">
            <div class="col-md-6">
                <small class="text-muted">Order Type:</small><br>
                <span class="badge bg-info"><?= ucfirst(str_replace('_', ' ', $order['order_type'])) ?></span>
            </div>
            <div class="col-md-6">
                <small class="text-muted">Payment Method:</small><br>
                <span class="badge bg-secondary"><?= ucfirst($order['payment_method']) ?></span>
            </div>
        </div>

        <!-- Cancellation Button -->
        <?php if ($status === 'pending' || $status === 'preparing'): ?>
            <div class="text-center mt-4">
                <form method="POST" action="request_cancel.php" 
                      onsubmit="return confirm('Are you sure you want to request cancellation?');">
                    <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                    <button class="btn btn-outline-danger">Request Cancellation</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Auto Refresh Indicator -->
<div class="refresh-indicator" id="refreshIndicator">
    <span>🔄 Auto-refreshing every 5s</span>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
let lastStatus = '<?= $status ?>';
let lastPayment = '<?= $payment ?>';

function updateTracking() {
    const orderId = '<?= $order_id ?>';
    
    fetch(`../API/order_status_api.php?order_id=${orderId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Check if status changed to 'completed' – update UI tanpa toast
                if (data.order_status === 'completed' && lastStatus !== 'completed') {
                    // Update UI secara manual tanpa reload
                    updateUIToCompleted();
                    
                    // Simpan status terkini
                    lastStatus = data.order_status;
                    lastPayment = data.payment_status;
                }
                // For other status changes, reload page after showing notification
                else if (data.order_status !== lastStatus || data.payment_status !== lastPayment) {
                    lastStatus = data.order_status;
                    lastPayment = data.payment_status;
                    
                    // Show notification
                    showNotification('Order status updated!');
                    
                    // Reload page to show new status
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                }
                
                // Update indicator
                document.getElementById('refreshIndicator').innerHTML = 
                    `<span>Last updated: ${new Date().toLocaleTimeString()}</span>`;
            }
        })
        .catch(err => {
            console.error('Error tracking order:', err);
        });
}

// Function untuk update UI ke completed tanpa reload
function updateUIToCompleted() {
    // Update status message
    const statusDiv = document.getElementById('statusMessage');
    if (statusDiv) {
        statusDiv.innerHTML = `
            <div class="alert alert-success text-center py-4">
                <span style="font-size: 3rem;">✓</span>
                <h4 class="mt-2">Order Completed</h4>
                <p class="mb-0">Thank you for ordering with us!</p>
                <p class="mb-0">We hope you enjoy your meal. Please come again!</p>
            </div>
        `;
    }
    
    // Update progress bar ke step completed (index 4)
    const steps = document.querySelectorAll('.progress-step');
    const labels = document.querySelectorAll('.step-label');
    
    // Reset semua step: buang kedua-dua class active dan inactive
    steps.forEach(step => {
        step.classList.remove('active-step', 'inactive-step');
    });
    labels.forEach(label => label.classList.remove('step-active-label'));
    
    // Aktifkan semua step sehingga completed (0-4)
    for (let i = 0; i <= 4; i++) {
        if (steps[i]) steps[i].classList.add('active-step');
    }
    
    // Tandakan label completed sebagai active
    if (labels[4]) {
        labels[4].classList.add('step-active-label');
        // Tambah badge jika belum ada
        if (!labels[4].querySelector('.badge')) {
            labels[4].innerHTML += ' <span class="badge bg-success ms-1">✓</span>';
        }
    }
    
    // Sembunyikan butang cancel jika ada
    const cancelForm = document.querySelector('form[action="request_cancel.php"]');
    if (cancelForm) cancelForm.style.display = 'none';
}

function showNotification(message) {
    // Create temporary notification
    const notif = document.createElement('div');
    notif.className = 'alert alert-info position-fixed top-0 start-50 translate-middle-x mt-3';
    notif.style.zIndex = '9999';
    notif.textContent = message;
    document.body.appendChild(notif);
    
    setTimeout(() => {
        notif.remove();
    }, 3000);
}

// Auto refresh 5 saat
setInterval(updateTracking, 5000);

// Initial load untuk set indicator
updateTracking();
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>