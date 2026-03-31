<?php
session_start();

require_once "../config/databasecafeteria.php";
include 'admin_check.php';
include '../authentication/auth_check.php'; 
include 'navbaradmin.php';



$stmt = $pdo->query("SELECT cafestatus FROM cafeteria_status WHERE status_id = 1");
$status = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="../admin/dashboardadmin.css"> 

</head>
<body class="auth-page">


  <div class="auth-container">
    <div class="auth-card text-center p-5 mx-60">
      <h3 class="mb-4 ">Cafeteria Status</h3>

      <div class="alert <?= $status === 'OPEN' ? 'alert-success' : 'alert-danger' ?> w-auto mx-auto">
        Cafeteria is currently <strong id="cafeteriaStatus"><?= $status ?></strong>
      </div>


      <form method="POST" action="update_cafe_status.php">
        <?php if ($status === 'OPEN'): ?>
          <button type="submit" name="status" value="CLOSED" class="btn btn-danger mt-3">CLOSED</button>
        <?php else: ?>
          <button type="submit" name="status" value="OPEN" class="btn btn-success mt-3">OPEN</button>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

<script>

function loadStatus() {
  fetch("../API/status_api.php")
    .then(res => res.json())
    .then(data => {
      document.getElementById("cafeteriaStatus").innerText = data.status;
    });
}
setInterval(loadStatus, 5000);
loadStatus();
</script>


</body>


</html>
