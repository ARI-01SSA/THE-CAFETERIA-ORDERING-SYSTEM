<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/databasecafeteria.php';
include 'navbarcustomer.php';

// Ambil semua kategori
$stmt = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
.category-btn {
    transition: all 0.3s ease;
    background-color: transparent;
    color: #212529;
    border: 2px solid #49494a;
    font-weight: 500;
}
.category-btn:hover {
    background-color: #000000 !important;  /* Hitam pekat */
    color: #ffffff !important;             /* Putih */
    border-color: #000000;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
</style>

<div class="container mt-4">
    <h3 class="mb-4">Category</h3>
    <div class="row g-4">
        <?php foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="custCateView.php?id=<?= $cat['category_id'] ?>" 
                   class="btn w-100 py-4 fs-5 category-btn">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
</html>

