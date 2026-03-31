<?php
session_start();
include '../config/databasecafeteria.php';
include '../admin/navbaradmin.php';
include '../admin/admin_check.php';


// from database to array
$stmt = $pdo->query("
    SELECT 
        menu_items.item_id, 
        menu_items.name, 
        menu_items.price, 
        menu_items.image, 
        menu_items.type, 
        menu_items.status, 
        categories.name AS category_name
    FROM menu_items 
    LEFT JOIN categories 
        ON menu_items.category_id = categories.category_id
");

// get all data as array
$menus = $stmt->fetchAll();

?>





<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div class="container mt-4">
    
    <a href="menupage.php" class="btn btn-outline-secondary mb-3">
        ← Back
    </a>

    <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-3">Menu Management</h3>

    <a href="add_menu.php" class="btn btn-primary mb-3">+ Add Menu</a>
    </div>


    <!-- table -->
    <table class="table table-bordered table-striped">

        <!-- table head -->
        <thead class="table-dark">


            <!-- table row 1 -->
            <tr>

                <th>Image</th>
                <th>Name</th>
                <th>Price (RM)</th>
                <th>Category</th>
                <th>Type</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>

        </thead>


        <!-- table body -->
        <tbody>
        <?php if (!empty($menus)): ?>

            <!-- the think that make it auto  -->
            <?php foreach ($menus as $menu): ?>


                <!-- table row next -->
                <tr>

                    <!-- table column 1 -->
                    <td>
                        <?php if (!empty($menu['image'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($menu['image']) ?>" width="60" alt="Menu Image">
                        <?php endif; ?>
                    </td>

                    <!-- table column 2 -->
                    <td>
                        <?= htmlspecialchars($menu['name']) ?>
                    </td>

                    <!-- table column 3 -->
                    <td>
                        <?= number_format($menu['price'], 2) ?>
                    </td>
                    
                    <!-- table column 4 -->
                    <td>
                        <?= $menu['category_name'] ?? 'Uncategorized' ?>
                    </td>
                    
                    <!-- table column 5 -->
                    <td>
                        <?= htmlspecialchars($menu['type']) ?>
                    </td>

                    <!-- table column 6 -->
                    <td>
                        <span class="badge <?= $menu['status'] === 'available' ? 'bg-success' : 'bg-danger' ?>">
                            <?= htmlspecialchars($menu['status']) ?>
                        </span>
                    </td>

                    <!-- table column 7 -->
                    <td>
                        <a href="edit_menu.php?id=<?= $menu['item_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete_menu.php?id=<?= $menu['item_id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this menu?')">
                           Delete
                        </a>
                    </td>

                </tr><!-- end table row-->


                <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            No menu items found
                        </td>
                    </tr>

        <?php endif; ?>

        </tbody>

    </table><!-- end table  -->


</div>
<?php include '../includes/footer.php'; ?>




<script>
    function loadMenu() {
  fetch("../api/menu.php")
    .then(res => res.json())
    .then(data => {
      let html = "";
      data.forEach(item => {
        html += `<div>${item.name} - RM ${item.price} (${item.status})</div>`;
      });
      document.getElementById("menuList").innerHTML = html;
    });
}
setInterval(loadMenu, 5000);
loadMenu();

</script>
