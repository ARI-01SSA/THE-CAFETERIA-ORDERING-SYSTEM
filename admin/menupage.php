<?php
session_start();
include '../config/databasecafeteria.php';
include '../admin/navbaradmin.php';

// take all menu from DB
$stmt = $pdo->query("
    SELECT item_id, name, price, image, status 
    FROM menu_items
");
$menus = $stmt->fetchAll();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../admin/admindashboard.css">
</head>

<body>
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Menu Management</h3>
    <a href="manage_menu.php" class="btn btn-primary mb-3">MENU LIST</a>
  </div>

  <!-- Search Bar -->
  <div class="row mb-3">
    <div class="col-md-6 offset-md-6">
      <div class="input-group">
        <input type="text" id="searchMenu" class="form-control" placeholder="Search menu...">
        <button class="btn btn-primary" type="button" id="searchBtn">Search</button>
      </div>
    </div>
  </div>

  <div class="row row-cols-1 row-cols-md-4 g-3" id="menuGrid">
    <?php foreach ($menus as $menu): ?>
      <div class="col menu-item">  <!-- class menu-item -->
        <div class="card h-100">
          <?php if (!empty($menu['image'])): ?>
            <img src="../uploads/<?= htmlspecialchars($menu['image']) ?>" 
                 class="card-img-top" 
                 style="height:160px; object-fit:cover;" 
                 alt="Menu Image">
          <?php endif; ?>

          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($menu['name']) ?></h5>
            <p class="card-text mb-3">RM <?= number_format($menu['price'], 2) ?></p>

            <form method="post" action="toggle_status.php" class="mt-auto">
              <input type="hidden" name="id" value="<?= $menu['item_id'] ?>">
              <button type="submit" 
                      class="btn <?= $menu['status'] === 'available' ? 'btn-success' : 'btn-danger' ?> w-100">
                <?= ucfirst($menu['status']) ?>
              </button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>


<script>
// function to filter menu items based on search input
function filterMenu() {
    const searchTerm = document.getElementById('searchMenu').value.toLowerCase();
    const items = document.querySelectorAll('.menu-item');
    items.forEach(item => {
        const name = item.querySelector('.card-title').textContent.toLowerCase();
        if (name.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

// Event listeners -> filter while typing or when search button is clicked
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchMenu');
    const searchBtn = document.getElementById('searchBtn');

    if (searchInput) {
        // Filter while typing
        searchInput.addEventListener('keyup', filterMenu);
        // Filter when Enter is pressed
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterMenu();
            }
        });
    }

    if (searchBtn) {
        // Filter when search button is clicked
        searchBtn.addEventListener('click', filterMenu);
    }
});
</script>

<?php include '../includes/footer.php'; ?>
</body>