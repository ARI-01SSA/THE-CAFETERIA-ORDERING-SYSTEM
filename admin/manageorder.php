<?php
session_start();
require_once '../config/databasecafeteria.php';
include '../admin/navbaradmin.php';
include '../admin/admin_check.php'; 

// Ambil filter dari URL
$filter = $_GET['filter'] ?? 'all';

// Query utama untuk orders
$sql = "SELECT o.*, u.username, u.phone FROM orders o 
        JOIN users u ON o.user_id = u.user_id";

if ($filter !== 'all') {
    $sql .= " WHERE o.order_status = :filter";
}
$sql .= " ORDER BY o.created_at DESC LIMIT 500";

$stmt = $pdo->prepare($sql);
if ($filter !== 'all') {
    $stmt->execute(['filter' => $filter]);
} else {
    $stmt->execute();
}
$orders = $stmt->fetchAll();

// Untuk setiap order, ambil items
foreach ($orders as &$order) {
    $stmt = $pdo->prepare("
        SELECT item_name, quantity, total_price 
        FROM order_items 
        WHERE order_id = ?
    ");
    $stmt->execute([$order['order_id']]);
    $order['items'] = $stmt->fetchAll();
}
unset($order); // break reference
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    .order-items-list {
        font-size: 0.85rem;
        max-width: 300px;
    }
    .order-items-list ul {
        margin-bottom: 0;
        padding-left: 1rem;
    }
    .cash-approval {
        background-color: #fff3cd;
        border-left: 4px solid #ffc107;
    }
    .badge-cash-pending {
        background-color: #ffc107;
        color: #000;
    }
</style>

</head>

<div class="container mt-4">
    <h3 class="mb-4">Manage Orders</h3>

    <!-- The nav Filter tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link <?= $filter == 'all' ? 'active' : '' ?>" href="?filter=all">All Orders</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $filter == 'pending' ? 'active' : '' ?>" href="?filter=pending">Pending</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $filter == 'preparing' ? 'active' : '' ?>" href="?filter=preparing">Preparing</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $filter == 'ready' ? 'active' : '' ?>" href="?filter=ready">Ready</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $filter == 'completed' ? 'active' : '' ?>" href="?filter=completed">Completed</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $filter == 'cancelled' ? 'active' : '' ?>" href="?filter=cancelled">Canceled</a>
        </li>
    </ul>


    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <!-- this is to show order number, 
                 customer name, order type, payment method & status, items ordered, total amount, 
                 order status, created date and action buttons -->
                <th>Order No</th>
                <th>Customer</th>
                <th>User ID</th>
                <th>Phone</th>
                <th>Order Type</th>
                <th>Payment</th>
                <th>Items Ordered</th>
                <th>Total</th>
                <th>Status</th>
                <th>Created</th>
                <th width="320">Action</th>
            </tr>
        </thead>

        <tbody id="order-table-body">
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="9" class="text-center">No orders found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <?php
                    // tag badge untuk payment status dan order status
                    $paymentBadge = match($order['payment_status']) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        'refunded' => 'secondary',
                        default => 'light'
                    };

                    $statusBadge = match($order['order_status']) {
                        'pending' => 'warning',
                        'preparing' => 'info',
                        'ready' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'light'
                    };
                    
                    // Order type badge
                    $orderTypeBadge = match($order['order_type']) {
                        'dine_in' => 'success',
                        'take_away' => 'info',
                        default => 'secondary'
                    };
                    
                    $orderTypeText = match($order['order_type']) {
                        'dine_in' => 'Dine In',
                        'take_away' => 'Take Away',
                        default => $order['order_type']
                    };
                    
                    $canEdit = !in_array($order['order_status'], ['completed', 'cancelled']);
                    
                    // Check if cash payment needs approval
                    $needsCashApproval = ($order['payment_method'] == 'cash' && $order['payment_status'] == 'pending');
                    ?>

                    <tr class="<?= $needsCashApproval ? 'cash-approval' : '' ?>">
                        <!-- ORDER NUMBER -->
                        <td><?= $order['order_id'] ?> - <?= htmlspecialchars($order['order_number']) ?></td>

                        <!-- CUSTOMER NAME -->
                        <td><?= htmlspecialchars($order['username']) ?></td>

                        <!-- USER ID -->
                        <td><?= $order['user_id'] ?></td>
                        
                        <!-- CUSTOMER PHONE -->
                         <td>
                            <?php
                            $phone = $order['phone'] ?? '';
                            if (!empty($phone)) {
                                
                                $clean = preg_replace('/[^0-9]/', '', $phone);
                                if (substr($clean, 0, 1) ==='0'){
                                    $clean = '6' . $clean;
                                }

                                echo '<a href="https://wa.me/' . $clean . '" target="_blank" class="text-decoration-none">';
                                echo htmlspecialchars($phone);
                                echo '</a>';
                            } else {
                                echo '<span class="text-muted">No phone</span>';
                            }
                            ?>
                         </td>

                        
                        <!-- ORDER TYPE -->
                        <td>
                            <span class="badge bg-<?= $orderTypeBadge ?>">
                                <?= $orderTypeText ?>
                            </span>
                        </td>
                        
                        <!-- PAYMENT METHOD & STATUS -->
                        <td>
                            <div>
                                <span class="badge bg-secondary"><?= ucfirst($order['payment_method']) ?></span>
                                <span class="badge bg-<?= $paymentBadge ?>">
                                    <?= ucfirst($order['payment_status']) ?>
                                </span>
                            </div>
                            <?php if ($needsCashApproval): ?>
                                <small class="text-warning fw-bold">Awaiting cash confirmation....</small>
                            <?php endif; ?>
                        </td>
                        
                        <!-- ORDER ITEMS COLUMN -->
                        <td>
                            <div class="order-items-list">
                                <?php if (empty($order['items'])): ?>
                                    <span class="text-muted">No items</span>
                                <?php else: ?>
                                    <strong><?= count($order['items']) ?> item(s):</strong>
                                    <ul>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <li>
                                                <?= htmlspecialchars($item['item_name']) ?> 
                                                x<?= $item['quantity'] ?> 
                                                - RM <?= number_format($item['total_price'], 2) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </td>
                        
                        <td>RM <?= number_format($order['total_amount'], 2) ?></td>

                        <td>
                            <span class="badge bg-<?= $statusBadge ?> status-badge">
                                <?= ucfirst($order['order_status']) ?>
                            </span>
                        </td>
                        
                        <!-- this is to know when the order was created -->
                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>

                        <td>
                            <div class="d-flex flex-column gap-1">
                                <!-- SPECIAL: CASH APPROVAL BUTTON (if pending cash) -->
                                <?php if ($needsCashApproval): ?>
                                    <form action="approve_cash_payment.php" method="POST" class="mb-1">
                                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                        <button class="btn btn-sm btn-warning w-100" 
                                                onclick="return confirm('Confirm cash payment received? Order will be moved to Preparing.')">
                                            Confirming For Cash Payment
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <!-- UPDATE STATUS -->
                                <?php if ($canEdit && !$needsCashApproval): ?>
                                    <form action="update_order_status.php" method="POST" class="mb-0">
                                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">

                                        <!-- Status options with pre-selected -->
                                        <div class="input-group input-group-sm">
                                            <select name="order_status" class="form-select">
                                                <option value="pending" <?= $order['order_status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                <option value="preparing" <?= $order['order_status'] == 'preparing' ? 'selected' : '' ?>>Preparing</option>
                                                <option value="ready" <?= $order['order_status'] == 'ready' ? 'selected' : '' ?>>Ready</option>
                                                <option value="completed" <?= $order['order_status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                            </select>
                                            <button class="btn btn-success" type="submit">Update</button>
                                        </div>
                                    </form>

                                    <!-- Show note if cash payment is pending approval -->
                                <?php elseif ($canEdit && $needsCashApproval): ?>
                                    <div class="text-muted small text-center mb-1">
                                        Need to Approve cash payment first
                                    </div>
                                <?php else: ?>
                                    <!-- For completed or cancelled orders, just show final status -->
                                    <div class="text-muted small text-center mb-1">Status final: <?= ucfirst($order['order_status']) ?></div>
                                <?php endif; ?>

                                <!-- CANCEL BUTTON (hanya untuk order yang belum cancel/completed) -->
                                <?php if (!in_array($order['order_status'], ['completed', 'cancelled'])): ?>
                                    <form action="cancel_order.php" method="POST"
                                          onsubmit="return confirm('Are you sure you want to CANCEL this order?');">
                                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                        <button class="btn btn-sm btn-danger w-100">Cancel Order</button>
                                    </form>
                                <?php endif; ?>

                                <!-- DELETE BUTTON (hanya untuk orders yang cancelled/completed) -->
                                 <?php if (in_array($order['order_status'], ['cancelled', 'completed'])): ?>
                                    <form action="delete_order.php" method="POST"
                                    onsubmit="return confirm('Delete this order permanently?');">
                                    
                                    <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                    
                                    <button class="btn btn-sm btn-dark w-100">Delete Order</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>


<script>
let previousOrderCount = 0;

function checkNewOrders() {
    fetch('../API/manage_order_api.php?t=' + Date.now())
        .then(response => response.json())
        .then(result => {
            if (result.success && result.data) {
                // Sentiasa refresh senarai order, supaya perubahan status kelihatan
                refreshOrdersList(result.data);
                
                // Optional: notifikasi jika ada order baru
                const currentCount = result.count;
                if (currentCount > previousOrderCount && previousOrderCount !== 0) {
                    const newOrders = currentCount - previousOrderCount;
                    showNotification(`${newOrders} pesanan baru!`);
                }
                previousOrderCount = currentCount;
            }
        })
        .catch(error => console.error('Error checking orders:', error));
}

function refreshOrdersList(orders) {
    const tbody = document.getElementById('order-table-body');
    if (!tbody) {
        console.error('Tbody not found');
        return;
    }

    // Dapatkan filter aktif
    const activeFilter = document.querySelector('.nav-link.active')?.getAttribute('href')?.split('=')[1] || 'all';

    // Filter orders
    let filteredOrders = orders;
    if (activeFilter !== 'all') {
        filteredOrders = orders.filter(order => order.order_status === activeFilter);
    }

    tbody.innerHTML = '';

    if (filteredOrders.length === 0) {
        tbody.innerHTML = '<tr><td colspan="11" class="text-center">No orders found</td></tr>';
        return;
    }

    filteredOrders.forEach(order => {
        // Normalisasi status ke huruf kecil untuk badge
        const paymentStatus = (order.payment_status || 'pending').toLowerCase();
        const orderStatus = (order.order_status || 'pending').toLowerCase();
        const paymentMethod = (order.payment_method || 'unknown').toLowerCase();
        const orderType = (order.order_type || 'dine_in').toLowerCase();

        const username = order.username || 'Unknown';
        const orderNumber = order.order_number || '-';
        const totalAmount = parseFloat(order.total_amount || 0).toFixed(2);
        const createdAt = order.formatted_date || (order.created_at ? new Date(order.created_at).toLocaleString() : '-');
        const phone = order.phone || '-';
        const userId = order.user_id || '-';

        // Badge classes
        const paymentBadge = getPaymentBadge(paymentStatus);
        const statusBadge = getStatusBadge(orderStatus);
        const orderTypeBadge = getOrderTypeBadge(orderType);
        const orderTypeText = getOrderTypeText(orderType);

        const needsCashApproval = (paymentMethod === 'cash' && paymentStatus === 'pending');
        const canEdit = !['completed', 'cancelled'].includes(orderStatus);

        // Generate items HTML
        let itemsHtml = '';
        if (order.items && Array.isArray(order.items) && order.items.length > 0) {
            itemsHtml = '<div class="order-items-list"><strong>' + order.items.length + ' item(s):</strong><ul>';
            order.items.forEach(item => {
                itemsHtml += `<li>${escapeHtml(item.item_name)} x${item.quantity} - RM ${parseFloat(item.total_price).toFixed(2)}</li>`;
            });
            itemsHtml += '</ul></div>';
        } else {
            itemsHtml = '<span class="text-muted">No items</span>';
        }

        // Format phone number as clickable link to WhatsApp
        const phoneHtml = formatPhoneLink(phone);

        // Build row
        const row = document.createElement('tr');
        if (needsCashApproval) row.classList.add('cash-approval');

        row.innerHTML = `
            <td>${order.order_id} - ${escapeHtml(orderNumber)}</td>
            <td>${escapeHtml(username)}</td>
            <td>${userId}</td>
            <td>${phoneHtml}</td>
            <td><span class="badge bg-${orderTypeBadge}">${orderTypeText}</span></td>
            <td>
                <div>
                    <span class="badge bg-secondary">${capitalize(paymentMethod)}</span>
                    <span class="badge bg-${paymentBadge}">${capitalize(paymentStatus)}</span>
                </div>
                ${needsCashApproval ? '<small class="text-warning fw-bold">Awaiting cash confirmation...</small>' : ''}
            </td>
            <td>${itemsHtml}</td>
            <td>RM ${totalAmount}</td>
            <td><span class="badge bg-${statusBadge}">${capitalize(orderStatus)}</span></td>
            <td>${createdAt}</td>
            <td>
                <div class="d-flex flex-column gap-1">
                    ${renderActionButtons(order, needsCashApproval, canEdit)}
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}


function formatPhoneLink(phone) {
    if (!phone || phone === '-') {
        return '<span class="text-muted">No phone</span>';
    }

    // clean number for WhatsApp format
    let clean = phone.replace(/[^0-9]/g, '');
    if (clean.startsWith('0')) {
        clean = '6' + clean; // change 0123456789 to 60123456789
    }

    return `<a href="https://wa.me/${clean}" target="_blank" class="text-decoration-none">${escapeHtml(phone)}</a>`;
}

// Helper functions
function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function getOrderTypeBadge(type) {
    const badges = { dine_in: 'success', take_away: 'info' };
    return badges[type] || 'secondary';
}

function getOrderTypeText(type) {
    const texts = { dine_in: 'Dine In', take_away: 'Take Away' };
    return texts[type] || type;
}

function getStatusBadge(status) {
    const badges = {
        pending: 'warning',
        preparing: 'info',
        ready: 'primary',
        completed: 'success',
        cancelled: 'danger'
    };
    return badges[status] || 'light';
}

function getPaymentBadge(status) {
    const badges = {
        paid: 'success',
        pending: 'warning',
        failed: 'danger',
        refunded: 'secondary'
    };
    return badges[status] || 'light';
}

function renderActionButtons(order, needsCashApproval, canEdit) {
    let buttons = '';

    // Cash approval button
    if (needsCashApproval) {
        buttons += `
            <form action="approve_cash_payment.php" method="POST" class="mb-1">
                <input type="hidden" name="order_id" value="${order.order_id}">
                <button class="btn btn-sm btn-warning w-100" 
                        onclick="return confirm('Confirm cash payment received?')">
                    Confirm Cash Payment
                </button>
            </form>
        `;
    }

    // Update status form
    if (canEdit && !needsCashApproval) {
        buttons += `
            <form action="update_order_status.php" method="POST" class="mb-0">
                <input type="hidden" name="order_id" value="${order.order_id}">
                <div class="input-group input-group-sm">
                    <select name="order_status" class="form-select">
                        <option value="pending" ${order.order_status === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="preparing" ${order.order_status === 'preparing' ? 'selected' : ''}>Preparing</option>
                        <option value="ready" ${order.order_status === 'ready' ? 'selected' : ''}>Ready</option>
                        <option value="completed" ${order.order_status === 'completed' ? 'selected' : ''}>Completed</option>
                    </select>
                    <button class="btn btn-success" type="submit">Update</button>
                </div>
            </form>
        `;
    } else if (canEdit && needsCashApproval) {
        buttons += `<div class="text-muted small text-center mb-1">Approve cash first</div>`;
    } else {
        buttons += `<div class="text-muted small text-center mb-1">Status final: ${capitalize(order.order_status)}</div>`;
    }

    // Cancel button
    if (!['completed', 'cancelled'].includes(order.order_status)) {
        buttons += `
            <form action="cancel_order.php" method="POST" onsubmit="return confirm('Cancel this order?');">
                <input type="hidden" name="order_id" value="${order.order_id}">
                <button class="btn btn-sm btn-danger w-100">Cancel Order</button>
            </form>
        `;
    }

    // Delete button for completed/cancelled
    if (['cancelled', 'completed'].includes(order.order_status)) {
        buttons += `
            <form action="delete_order.php" method="POST" onsubmit="return confirm('Delete permanently?');">
                <input type="hidden" name="order_id" value="${order.order_id}">
                <button class="btn btn-sm btn-dark w-100">Delete Order</button>
            </form>
        `;
    }

    return buttons;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showNotification(message) {
    const alertBox = document.createElement('div');
    alertBox.className = 'alert alert-info alert-dismissible fade show';
    alertBox.role = 'alert';
    alertBox.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.querySelector('.container').prepend(alertBox);
    setTimeout(() => alertBox.remove(), 5000);
}

// Panggil pertama kali untuk set previousOrderCount
checkNewOrders();
// Polling setiap 15 saat
setInterval(checkNewOrders, 15000);
</script>