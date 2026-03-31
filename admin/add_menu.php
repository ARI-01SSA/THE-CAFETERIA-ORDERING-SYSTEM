<?php
session_start();
include '../config/databasecafeteria.php';
include 'navbaradmin.php';


    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category_id = $_POST['category_id'] ?? null;
    $description = $_POST['description'] ?? '';
    $type = $_POST['type'] ?? 'a_la_carte';
    $status = $_POST['status'] ?? 'available';

    // Handle image upload
    $image = null;
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_FILES['image']['name'])) {
        $targetDir = "../uploads/";
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $image);
        }
        
        $stmt = $pdo->prepare("INSERT INTO menu_items 
        (name, price, category_id, description, image, type, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $category_id, $description, $image, $type, $status]);
        
        header("Location: manage_menu.php");
        exit;
        
    }
?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../admin/admindashboard.css">

</head>

<div class="container mt-4">
    <h3 class="mb-3 text-center">Add New Menu</h3>

    <div class="custom-card">
            

            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Price (RM)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($price) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control">
                        <?php
                        $cats = $pdo->query("SELECT category_id, name FROM categories")->fetchAll();
                        foreach ($cats as $cat) {
                            $selected = $cat['category_id'] == $category_id ? 'selected' : '';
                            echo "<option value='{$cat['category_id']}' $selected>{$cat['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control"><?= htmlspecialchars($description) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Menu Type</label>
                    <select name="type" class="form-select">
                        <option value="a_la_carte" <?= $type === 'a_la_carte' ? 'selected' : '' ?>>A La Carte</option>
                        <option value="add_on" <?= $type === 'add_on' ? 'selected' : '' ?>>Add On</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="available" <?= $status === 'available' ? 'selected' : '' ?>>Available</option>
                        <option value="unavailable" <?= $status === 'unavailable' ? 'selected' : '' ?>>Unavailable</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <!-- Button row -->
                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn btn-success me-5">Submit</button>
                    <a href="manage_menu.php" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
