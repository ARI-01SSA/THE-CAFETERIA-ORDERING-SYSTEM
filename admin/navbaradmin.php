<?php
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authentication/login.php");
    exit;
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../admin/admindashboard.css" rel="stylesheet">
</head>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand fw-bold" href="dashboard.php">
        👤 <?= $_SESSION['username'] ?? 'Admin' ?>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#adminNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto">

            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">Homepage</a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button"
                   data-bs-toggle="dropdown">
                    Management
                </a>

                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="users.php">User</a></li>
                    <li><a class="dropdown-item" href="menupage.php">Menu</a></li>
                    <li><a class="dropdown-item" href="category.php">Category</a></li>
                    <li><a class="dropdown-item" href="manageorder.php">Order</a></li>
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link text-danger" href="../authentication/logout.php">
                    Logout
                </a>
            </li>

        </ul>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</nav>
