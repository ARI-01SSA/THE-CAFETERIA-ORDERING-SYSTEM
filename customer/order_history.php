<?php
session_start();
require_once '../config/databasecafeteria.php';
include 'navbarcustomer.php';

$_SESSION['username'] = $_SESSION['username'] ?? 'Customer';

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .order-card {
            transition: transform 0.2s;
            cursor: pointer;
        }
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .filter-btn {
            margin-right: 5px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <h3 class="mb-4"> <?= $_SESSION['username'] ?>'s Order History</h3>
    
    <!-- Filter Tabs -->
    <div class="mb-3">
        <button class="btn btn-outline-primary filter-btn active-filter" data-filter="all">All</button>
        <button class="btn btn-outline-warning filter-btn" data-filter="pending">Pending</button>
        <button class="btn btn-outline-info filter-btn" data-filter="preparing">Preparing</button>
        <button class="btn btn-outline-primary filter-btn" data-filter="ready">Ready</button>
        <button class="btn btn-outline-success filter-btn" data-filter="completed">Completed</button>
        <button class="btn btn-outline-danger filter-btn" data-filter="cancelled">Canceled</button>
    </div>

    <!-- Order List -->
    <div id="historyList">
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
</div>

<script>
let allOrders = [];

// Badge colors berdasarkan status
function getStatusBadge(status) {
    const badges = {
        'pending': 'bg-warning',
        'preparing': 'bg-info',
        'ready': 'bg-primary',
        'completed': 'bg-success',
        'cancelled': 'bg-danger'
    };
    return badges[status] || 'bg-secondary';
}

function getPaymentBadge(status) {
    const badges = {
        'paid': 'bg-success',
        'pending': 'bg-warning',
        'failed': 'bg-danger',
        'refunded': 'bg-secondary'
    };
    return badges[status] || 'bg-secondary';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-MY', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function displayOrders(filter = 'all') {
    const container = document.getElementById('historyList');
    
    // Filter orders
    let filteredOrders = allOrders;
    if (filter !== 'all') {
        filteredOrders = allOrders.filter(order => order.order_status === filter);
    }
    
    if (filteredOrders.length === 0) {
        container.innerHTML = `
            <div class="alert alert-info text-center">
                No ${filter === 'all' ? '' : filter} orders found.
            </div>
        `;
        return;
    }
    
    let html = '';
    filteredOrders.forEach(order => {
        html += `
            <div class="card mb-3 order-card" onclick="viewOrder(${order.order_id})">
                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-md-3">
                            <strong>${order.order_number}</strong><br>
                            <small class="text-muted">${formatDate(order.created_at)}</small>
                        </div>

                        <div class="col-md-2">
                            <span class="badge ${getStatusBadge(order.order_status)}">
                                ${order.order_status}
                            </span>
                        </div>

                        <div class="col-md-2">
                            <span class="badge ${getPaymentBadge(order.payment_status)}">
                                ${order.payment_status}
                            </span>
                        </div>

                        <div class="col-md-2">
                            <strong>RM ${parseFloat(order.total_amount).toFixed(2)}</strong>
                        </div>

                        <div class="col-md-3 text-end">

                            <button class="btn btn-sm btn-outline-primary" onclick="event.stopPropagation(); viewOrder(${order.order_id})">
                                View Details
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function viewOrder(orderId) {
    window.location.href = `view_order.php?order_id=${orderId}`;
}

// Load orders dari API
function loadHistory() {
    fetch("../API/history_api.php?t=" + Date.now())
        .then(res => res.json())
        .then(data => {
            allOrders = data;
            
            // Get active filter
            const activeFilter = document.querySelector('.active-filter')?.dataset.filter || 'all';
            displayOrders(activeFilter);
        })
        .catch(err => {
            console.error('Error loading orders:', err);
            document.getElementById('historyList').innerHTML = `
                <div class="alert alert-danger text-center">
                    Failed to load order history. Please try again.
                </div>
            `;
        });
}

// Filter buttons
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Update active class
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active-filter'));
        this.classList.add('active-filter');
        
        // Display filtered orders
        const filter = this.dataset.filter;
        displayOrders(filter);
    });
});

// Auto refresh every 10 seconds (lebih lama dari 5s untuk kurangkan load)
setInterval(loadHistory, 10000);
loadHistory(); // Load immediately
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>