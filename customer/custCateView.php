<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/databasecafeteria.php';
include 'navbarcustomer.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: custCate.php");
    exit;
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = (int)$_POST['item_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    if ($quantity < 1) $quantity = 1;

    $_SESSION['cart'][$item_id] = ($_SESSION['cart'][$item_id] ?? 0) + $quantity;

    // Redirect balik ke category view, bukan homepage
    header("Location: custCateView.php?id=" . $id);
    exit;
}

// Ambil nama kategori
$stmt = $pdo->prepare("SELECT name FROM categories WHERE category_id = ?");
$stmt->execute([$id]);
$categoryName = $stmt->fetchColumn();

// Ambil menu dalam kategori
$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE category_id = ? AND status = 'available'");
$stmt->execute([$id]);
$menus = $stmt->fetchAll();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../customer/homepagecust.css">
</head>
<body>
<div class="container mt-4">
  <button class="btn btn-secondary mb-3" onclick="window.location.href='custCate.php'">Back</button>
  
  <h3>Category: <?= htmlspecialchars($categoryName) ?></h3>

  <div class="row row-cols-1 row-cols-md-4 g-3">
    <?php foreach ($menus as $menu): ?>
      <div class="col">
        <div class="card h-100 shadow-sm">
          <a href="view_menu.php?id=<?= $menu['item_id'] ?>" class="text-decoration-none text-dark">
            <img src="../uploads/<?= htmlspecialchars($menu['image']) ?>" 
                 class="card-img-top" style="height:160px; object-fit:cover;">
            <div class="card-body d-flex flex-column">
              <h5><?= htmlspecialchars($menu['name']) ?></h5>
              <p class="mb-3">RM <?= number_format($menu['price'],2) ?></p>
            </div>
          </a>
          <div class="card-body">
            <form method="post" class="mt-auto">
              <input type="hidden" name="item_id" value="<?= $menu['item_id'] ?>">
              <input type="hidden" name="quantity" value="1">
              <button type="submit" class="btn btn-primary w-100">Add</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Cart Sidebar -->
<div id="cartSidebar" class="bg-light border-start">
  <div id="cartContent">
    <?php include 'cart_2.php'; ?>
  </div>
</div>



<!-- Cart Toggle Button -->
<button id="cartBtn" class="btn btn-warning shadow" onclick="toggleCart()">
  <img src="../assets/cart.png" width="24" height="24">
  Cart
</button>

</body>

<?php include '../includes/footer.php'; ?>

<script>
function toggleCart() {
  const sidebar = document.getElementById('cartSidebar');
  sidebar.classList.toggle('open');
}
// update qty - + (AJAX)
function updateCartQty(itemId, action) {
  fetch("update_cart.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `item_id=${itemId}&action=${action}`
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      loadCartSidebar();
    }
  });
}

// refresh cart sidebar content
function loadCartSidebar() {
  fetch("cart_2.php")
    .then(res => res.text())
    .then(html => {
      document.getElementById("cartContent").innerHTML = html;
    });
}

function loadMenu() {
  fetch("../API/menu_api.php")
    .then(res => res.json())
    .then(data => {
      let html = "";
      data.forEach(item => {
        html += `<div class="menu-item">
                   <h5>${item.name}</h5>
                   <p>RM ${item.price}</p>
                   <span>${item.status}</span>
                 </div>`;
      });
      document.getElementById("menuList").innerHTML = html;
    });
}
setInterval(loadMenu, 5000); // refresh setiap 5s
loadMenu();
</script>