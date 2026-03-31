<?php
session_start();
include '../config/databasecafeteria.php';
include 'navbaradmin.php';


$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: category.php");
    exit;
}

// take category details
$stmt = $pdo->prepare("SELECT * FROM categories WHERE category_id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

// take menu items in the category
$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE category_id = ?");
$stmt->execute([$id]);
$menus = $stmt->fetchAll();

// Delete category → set category_id of menu items to NULL (Uncategorized)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $pdo->prepare("DELETE FROM categories WHERE category_id = ?")->execute([$id]);
    header("Location: category.php");
    exit;
}
?>



<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div class="container mt-4">
    <a href="category.php" class="btn btn-outline-secondary mb-3">← Back</a>

    <!-- Title + Delete button inline -->
     <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">
            Category: 
            <?= htmlspecialchars($category['name']) ?></h3>
            <form method="post" 
            onsubmit="return confirm('Delete this category? All menus will be set to Uncategorized.')">
            <button type="submit" name="delete" class="btn btn-danger btn-sm">
                <img src="../assets/trash.png" alt="Delete" width="18" height="18"> Delete
            </button>
        </form>
    </div>


    <!-- list menu items of category-->
    <div class="row row-cols-1 row-cols-md-4 g-3">
        <?php foreach ($menus as $menu): ?>
            <div class="col">
                <div class="card h-100">
                    <?php if (!empty($menu['image'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($menu['image']) ?>" 
                        class="card-img-top" 
                        style="height:160px; object-fit:cover;" 
                        alt="Menu Image">
                        <?php endif; ?>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($menu['name']) ?></h5>
                            <p class="card-text mb-3">RM <?= number_format($menu['price'],2) ?></p>
                            
                            <!-- Remove button-->
                             <a href="remove_menu_from_category.php?item_id=<?= $menu['item_id'] ?>&category_id=<?= $id ?>" 
                             onclick="return confirm('Remove this menu from category?')" 
                             class="btn btn-outline-danger w-100 mt-auto">
                             <img src="../assets/trash.png" alt="Remove" width="20" height="20"> Remove
                            </a>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>
            </div>
</div>

<?php include '../includes/footer.php'; ?>
