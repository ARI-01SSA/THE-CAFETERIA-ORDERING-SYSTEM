<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/databasecafeteria.php';
include 'navbarcustomer.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: homepage.php");
    exit;
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = (int)$_POST['item_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    if ($quantity < 1) $quantity = 1;

    $_SESSION['cart'][$item_id] = ($_SESSION['cart'][$item_id] ?? 0) + $quantity;

    // Redirect balik ke view_menu.php (menu detail)
    header("Location: view_menu.php?id=" . $id);
    exit;
}

// Ambil menu detail
$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE item_id = ?");
$stmt->execute([$id]);
$menu = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f8f9fa;
    }
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #3d536a;
        border-color: #3d536a;
    }
</style>
</head>

<body>
<div class="container mt-4">
    <button class="btn btn-secondary mb-3" onclick="window.history.back();">&larr; Back</button>

  <div class="card shadow mx-auto" style="max-width: 600px;">
    <?php if (!empty($menu['image'])): ?>
      <img src="../uploads/<?= htmlspecialchars($menu['image']) ?>" 
           class="card-img-top" style="height:250px; object-fit:cover;">
    <?php endif; ?>

    <div class="card-body">
      <h3 class="card-title"><?= htmlspecialchars($menu['name']) ?></h3>
      <p class="card-text">RM <?= number_format($menu['price'],2) ?></p>
      <p class="card-text"><strong>Description:</strong> <?= htmlspecialchars($menu['description']) ?></p>
      <p><strong>Status:</strong> <?= ucfirst($menu['status']) ?></p>
      <p><strong>Type:</strong> <?= ucfirst(str_replace('_',' ', $menu['type'])) ?></p>

      <?php if ($menu['status'] === 'available'): ?>
        <form method="post">
          <input type="hidden" name="item_id" value="<?= $menu['item_id'] ?>">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="btn btn-primary w-100 content-center">Add to Cart</button>
        </form>
        
      <?php else: ?>
        <button class="btn btn-secondary" disabled>Unavailable</button>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>