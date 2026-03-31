<?php
include 'check_open.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../authentication/login.php");
    exit;
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="homepage.php">
        👤 <?= $_SESSION['username'] ?? 'customer' ?>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#customerbar">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="customerbar">
        <ul class="navbar-nav ms-auto">

            <li class="nav-item">
                <a class="nav-link" href="homepage.php">Homepage</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="order_history.php">Order History</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="custCate.php">Category</a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-danger" href="../authentication/logout.php">
                    Logout
                </a>
            </li>

        </ul>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
        
    </script>

</nav>
