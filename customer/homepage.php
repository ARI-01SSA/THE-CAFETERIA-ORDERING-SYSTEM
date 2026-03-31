<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {  
header("Location: ../authentication/login.php");   
exit;                    
}        

require_once '../config/databasecafeteria.php';
include 'navbarcustomer.php';


// Ambil menu dari DB
$stmt = $pdo->query("SELECT item_id, name, price, image, status FROM menu_items ORDER BY created_at DESC");
$menus = $stmt->fetchAll();

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = (int)$_POST['item_id'];

    // default qty = 1
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    if ($quantity < 1) $quantity = 1;

    $_SESSION['cart'][$item_id] = ($_SESSION['cart'][$item_id] ?? 0) + $quantity;

    header("Location: homepage.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Homepage</title>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Your CSS -->
  <link rel="stylesheet" href="../customer/homepagecust.css">
</head>

<body>

<div class="container mt-4">
  <h3>Menu</h3>

  <!-- search bar -->
  <div class="d-flex justify-content-end mb-3">
    <div class="col-md-6">
      <div class="input-group">
        <input type="text" id="searchMenu" class="form-control me-2" placeholder="Search menu...">
        <button class="btn btn-primary" type="button" id="searchBtn">Search</button>
      </div>
    </div>
  </div>

  <div class="row row-cols-1 row-cols-md-4 g-3" id="menuGrid">
    <?php foreach ($menus as $menu): ?>
      <div class="col menu-item">

        <?php if ($menu['status'] === 'available'): ?>
          <div class="card h-100 shadow-sm">
  <a href="view_menu.php?id=<?= $menu['item_id'] ?>" class="text-decoration-none text-dark">
    <img src="../uploads/<?= htmlspecialchars($menu['image']) ?>" 
         class="card-img-top" style="height:160px; object-fit:cover;">
  </a>
  <div class="card-body d-flex flex-column">
    <h5><?= htmlspecialchars($menu['name']) ?></h5>
    <p class="mb-3">RM <?= number_format($menu['price'],2) ?></p>

    <form method="post" class="mt-auto">
      <input type="hidden" name="item_id" value="<?= $menu['item_id'] ?>">
      <input type="hidden" name="quantity" value="1">
      <button type="submit" class="btn btn-primary w-100">ADD</button>
    </form>
  </div>
</div>


        <?php else: ?>
          <div class="card bg-light text-muted border-secondary h-100">
            <img src="../uploads/<?= htmlspecialchars($menu['image']) ?>" 
            class="card-img-top" 
            style="opacity:0.6; height:160px; object-fit:cover;">
            
            <div class="card-body d-flex flex-column">
              <h5><?= htmlspecialchars($menu['name']) ?></h5>
              <p class="mb-3">RM <?= number_format($menu['price'],2) ?></p>
              <button class="btn btn-secondary w-100 mt-auto" disabled>Unavailable</button>
            </div>
          </div>
        <?php endif; ?>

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

<!-- Footer hanya untuk homepage -->
<footer class="footer mt-5 py-4 bg-dark text-light">
  <link href="../includes/footer.css" rel="stylesheet">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- change the pickup point address -->
      <div class="col-md-4">
        <div class="mb-3">
          <h6 class="fw-bold">Pickup Point</h6>
          <p class="mb-0">Level G, Cafeteria Counter</p>
        </div>
        <div class="mb-3">
          <h6 class="fw-bold">Operating Hours</h6>
          <p class="mb-0">Mon – Fri: 8:00 AM – 5:00 PM</p>
        </div>
      </div>

      <!-- PHONE NUMBER FOR ISSUES -->
      <div class="col-md-4 text-center">
        <h6 class="fw-bold">Facing an issue?</h6>
        <p class="mb-0">
          Call us at <a href="tel:+601234223566" class="text-warning">+601234223566</a>
        </p>
      </div>

      <!-- UNIVERSITY POLY-TECH MALAYSIA -->
      <div class="col-md-4 text-md-end text-center">
        <img src="../assets/UPTM_logo.png" width="300" height="100" class="mb-2">
        <h6 class="fw-bold">UNIVERSITY POLY-TECH MALAYSIA</h6>
      </div>

      <!-- NSK CATERING -->
      <div class="col text-md-end text-center">
        <img src="../assets/NSK_CATERING.jpg" width="100" height="100" class="mb-2">
        <h6 class="fw-bold">NSK CATERING</h6>
      </div>

    </div>

    <hr class="border-light">

    <div class="text-center">
      <small>© 2026 NSK CATERING. Powered by <span class="fw-bold">NUR ARISSA</span>.</small>
    </div>
  </div>
</footer>




<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleCart() {
  const sidebar = document.getElementById('cartSidebar');
  sidebar.classList.toggle('open');

  if (sidebar.classList.contains('open')) {
    document.body.classList.add("cart-open");
  } else {
    document.body.classList.remove("cart-open");
  }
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

// Fungsi untuk memuat semula grid menu dari API
function loadMenuGrid() {
    fetch('../API/menu_api.php')
        .then(response => response.json())
        .then(menuItems => {
            const grid = document.getElementById('menuGrid');
            if (!grid) return;

            let html = '';
            menuItems.forEach(item => {
                const isAvailable = item.status === 'available';
                const cardClass = isAvailable ? 'card h-100 shadow-sm' : 'card bg-light text-muted border-secondary h-100';
                const imgStyle = isAvailable ? 'height:160px; object-fit:cover;' : 'opacity:0.6; height:160px; object-fit:cover;';
                const buttonHtml = isAvailable
                    ? `<form method="post" class="mt-auto">
                         <input type="hidden" name="item_id" value="${item.item_id}">
                         <input type="hidden" name="quantity" value="1">
                         <button type="submit" class="btn btn-primary w-100">ADD</button>
                       </form>`
                    : `<button class="btn btn-secondary w-100 mt-auto" disabled>Unavailable</button>`;

                html += `
                    <div class="col menu-item">
                        <div class="${cardClass}">
                            <a href="view_menu.php?id=${item.item_id}" class="text-decoration-none text-dark">
                                <img src="../uploads/${item.image}" class="card-img-top" style="${imgStyle}">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h5>${escapeHtml(item.name)}</h5>
                                <p class="mb-3">RM ${parseFloat(item.price).toFixed(2)}</p>
                                ${buttonHtml}
                            </div>
                        </div>
                    </div>
                `;
            });
            grid.innerHTML = html;
            // Selepas grid dikemaskini, teruskan filter mengikut carian semasa
            filterMenu();
        })
        .catch(error => console.error('Error loading menu:', error));
}

// Fungsi helper untuk mengelakkan XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Fungsi untuk menapis menu berdasarkan input carian
function filterMenu() {
    const searchTerm = document.getElementById('searchMenu').value.toLowerCase();
    const items = document.querySelectorAll('.menu-item');
    items.forEach(item => {
        const name = item.querySelector('h5').textContent.toLowerCase();
        if (name.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

// Event listeners untuk search bar
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchMenu');
    const searchBtn = document.getElementById('searchBtn');

    if (searchInput) {
        // Filter semasa menaip (optional, boleh dikekalkan)
        searchInput.addEventListener('keyup', filterMenu);

        // Filter bila tekan Enter dalam input
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterMenu();
            }
        });
    }

    if (searchBtn) {
        // Filter bila klik butang
        searchBtn.addEventListener('click', filterMenu);
    }
});

// Panggil sekali pada mula-mula
loadMenuGrid();

// Kemudian panggil setiap 5 saat untuk refresh menu
setInterval(loadMenuGrid, 5000);

</script>


</body>
</html>
