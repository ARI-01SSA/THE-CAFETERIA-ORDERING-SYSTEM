<?php
session_start();
include '../config/databasecafeteria.php';
include '../admin/navbaradmin.php';
include '../admin/admin_check.php';

$stmt = $pdo->query("SELECT category_id, name FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../admin/category.css">
</head>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Menu Category</h3>
        <a href="add_category.php" class="btn btn-primary">+ Add Category</a>
    </div>

    <div class="row g-4">
        <?php foreach ($categories as $cat): ?>
            <div class="col-md-4 col-lg-3 mb-3">
                <a href="view_category.php?id=<?= $cat['category_id'] ?>" class="text-decoration-none">
                    <div class="card h-100 text-center shadow-sm category-card">
                        <div class="card-body py-5">
                            <h4 class="card-title mb-0"><?= htmlspecialchars($cat['name']) ?></h4>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>


<?php include '../includes/footer.php'; ?>