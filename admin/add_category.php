<?php
session_start();
include '../config/databasecafeteria.php';
include 'navbaradmin.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    if (!empty($name)) {
        // Periksa jika kategori sudah ada
        $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ?");
        $check->execute([$name]);
        if ($check->fetchColumn() > 0) {
            echo "<script>alert('Category already exists!');</script>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            echo "<script>alert('Category added successfully!');</script>";
        }
        header("Location: category.php");
        exit;
    }
}
?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../admin/addcategory.css">
</head>

<div class="container mt-4">
    <h3 class="mb-3 text-center">Add New Category</h3>

    <div class="custom-card">

        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label for="name" class="form-label">Category Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <!-- Button row -->
                <div class="d-flex justify-content-center mt-4">
                    <a href="category.php" class="btn btn-secondary me-5">Cancel</a>
                    <button type="submit" class="btn btn-success">Submit</button>
                    
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
