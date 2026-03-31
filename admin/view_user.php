<?php
session_start();
include '../config/databasecafeteria.php';
include 'navbaradmin.php';


$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $pdo->prepare("DELETE FROM users WHERE user_id = ?")->execute([$id]);
    header("Location: users.php"); // balik ke senarai user
    exit;
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div class="container mt-4 d-flex justify-content-center">
  <div class="card position-relative">

    <!-- Delete button -->
    <a href="delete_user.php?id=<?= $user['user_id'] ?>"
       onclick="return confirm('Delete this user?')"
       class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2">
       <img src="../assets/trash.png" alt="Delete" width="20" height="20">
    </a>

    <div class="card-body text-left p-4">
      <h5 class="card-title"><?= htmlspecialchars($user['username']) ?></h5>
      <p><strong>User ID:</strong> <?= htmlspecialchars($user['user_id']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
      <p><strong>Password:</strong> <?= htmlspecialchars($user['password']) ?></p>
      <p><strong>Phone Number:</strong> <?= htmlspecialchars($user['phone']) ?></p>
    </div>

    <!-- View button -->
    <div class="card-footer text-center">
      <a href="users.php" class="btn btn-primary">VIEW</a>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
