<?php
session_start();
include '../config/databasecafeteria.php';
include 'navbaradmin.php';


$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: manage_menu.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE item_id = ?");
$stmt->execute([$id]);
$menu = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $pdo->prepare("DELETE FROM menu_items WHERE item_id = ?")->execute([$id]);
        header("Location: menu2.php");
        exit;
    }

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $status = $_POST['status'];

    // Handle image update
    $image = $menu['image'];
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../uploads/";
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $image);
    }

    $stmt = $pdo->prepare("UPDATE menu_items 
        SET name=?, price=?, category_id=?, description=?, image=?, type=?, status=? 
        WHERE item_id=?");
    $stmt->execute([$name, $price, $category_id, $description, $image, $type, $status, $id]);

    header("Location: manage_menu.php");
    exit;
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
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

<div class="container mt-4">
    <a href="manage_menu.php" class="btn btn-outline-secondary btn-sm">← Back</a>
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Edit Menu</h3>
                </div>
                <div class="card-body">
                  <form method="post" enctype="multipart/form-data">
                    
                  <div class="d-flex justify-content-end mb-3">

                    <!-- Right side: Delete -->
                     <a href="delete_menu.php?id=<?= $id ?>"class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete this menu?')">
                    <img src="../assets/trash.png" alt="Delete" width="18" height="18">
                    </a>
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" 
                    value="<?= htmlspecialchars($menu['name']) ?>" required>
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Price (RM)</label>
                    <input type="number" step="0.01" name="price" class="form-control" 
                    value="<?= $menu['price'] ?>" required>
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                      <?php
                      $cats = $pdo->query("SELECT category_id, name FROM categories")->fetchAll();
                      foreach ($cats as $cat) {
                        $selected = $cat['category_id'] == $menu['category_id'] ? 'selected' : '';
                        echo "<option value='{$cat['category_id']}' $selected>{$cat['name']}</option>";
                        }
                        ?>
                    </select>
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"><?= htmlspecialchars($menu['description']) ?></textarea>
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Menu Type</label>
                    <select name="type" class="form-select">
                      <option value="a_la_carte" <?= ($menu['type'] === 'a_la_carte') ? 'selected' : '' ?>>A La Carte</option>
                      <option value="add_on" <?= ($menu['type'] === 'add_on') ? 'selected' : '' ?>>Add On</option>
                    </select>
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                      <option value="available" <?= $menu['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                      <option value="unavailable" <?= $menu['status'] === 'unavailable' ? 'selected' : '' ?>>Unavailable</option>
                    </select>
                  </div>
                  
                  <div class="mb-3">
                    <label class="form-label">Image</label><br>
                    <?php if (!empty($menu['image'])): ?>
                      <img src="../uploads/<?= htmlspecialchars($menu['image']) ?>" width="100" class="mb-2 rounded border"><br>
                      <?php endif; ?>

                      <input type="file" name="image" class="form-control">
                  </div>
                  
                  <div class="d-flex justify-content-center mt-4">
                    <!-- Left side: Update + Cancel -->
                     <div>
                      <a href="manage_menu.php" class="btn btn-secondary me-5">Cancel</a>
                      <button type="submit" class="btn btn-success">Update</button>
                    </div>
                  </div>
                </form>
                </div> <!-- penutup card-body -->
            </div> <!-- penutup card -->
        </div> <!-- penutup col -->
    </div> <!-- penutup row -->
</div> <!-- penutup container -->

<?php include '../includes/footer.php'; ?>

