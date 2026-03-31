<?php
session_start();
include '../config/databasecafeteria.php';
include '../admin/navbaradmin.php';
include '../admin/admin_check.php';


$keyword = $_GET['search'] ?? '';
// Search by user_id or username, only show non-deleted users
$stmt = $pdo->prepare("
    SELECT user_id, username, email, password, phone 
    FROM users 
    WHERE (user_id LIKE ? OR username LIKE ?) AND deleted = 0
");
$stmt->execute(["%$keyword%", "%$keyword%"]);
$users = $stmt->fetchAll();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- User Management di kiri -->
        <h3 class="mb-0">User Management</h3>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="../admin/admindashboard.css">

        <!-- Search bar di kanan -->
        <form method="get" class="d-flex">
            <input type="text" name="search" 
            class="form-control me-2" 
            placeholder="Search by ID or Username" 
            value="<?= htmlspecialchars($keyword) ?>" 
            style="width:250px;">
            <button class="btn btn-primary">Search</button>
        </form>
        
    </div>



    <table class="table table-bordered table-striped">


        <!-- table head -->
        <thead class="table-dark">

            <!-- table row 1 -->
            <tr>

                <th>No.</th>
                <th>User ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
                <th>Phone</th>
                <th>View</th>
            </tr>

        </thead>


        <tbody>
        <?php foreach ($users as $i => $user): ?>

            <!-- table row 2 -->
            <tr>

                <!-- table column 1 -->
                <td>
                    <?= $i + 1 ?>
                </td>

                <!-- table column 2 -->
                <td>
                    <?= htmlspecialchars($user['user_id']) ?>
                </td>

                <!-- table column 3 -->
                <td>
                    <?= htmlspecialchars($user['username']) ?>
                </td>

                <!-- table column 4 -->
                <td>
                    <?= htmlspecialchars($user['email']) ?>
                </td>

                <!-- table column 5 -->
                <td>
                    <?= htmlspecialchars($user['password']) ?>
                </td>

                <!-- table column 6 -->
                <!-- CUSTOMER PHONE -->
                         <td>
                            <?php
                            $phone = $user['phone'] ?? '';
                            if (!empty($phone)) {
                                // remove non-digit characters and add country code if needed   
                                $clean = preg_replace('/[^0-9]/', '', $phone);
                                // if number starts with 0, replace with country code (e.g. +6 for Malaysia)
                                if (substr($clean, 0, 1) ==='0'){
                                    $clean = '6' . $clean;
                                }

                                echo '<a href="https://wa.me/' . $clean . '" target="_blank" class="text-decoration-none">';
                                echo htmlspecialchars($phone);
                                echo '</a>';
                            } else {
                                echo '<span class="text-muted">No phone</span>';
                            }
                            ?>
                         </td>

                <!-- table column 7 -->
                <td>
                    <!-- View icon -->
                     <a href="view_user.php?id=<?= $user['user_id'] ?>" class="btn btn-primary btn-sm">
                        <img src="../assets/view.png" alt="View" width="20" height="20">
                    </a>
                </td>

            </tr>

        <?php endforeach; ?>
        </tbody>

    </table><!-- end table -->

</div>
<?php include '../includes/footer.php'; ?>


<script>
    function loadUsers() {
  fetch("../API/users_api.php")
    .then(res => res.json())
    .then(data => {
      let html = "";
      data.forEach(user => {
        html += `<tr>
                   <td>${user.user_id}</td>
                   <td>${user.email}</td>
                   <td>${user.phone}</td>
                   <td>${user.username}</td>
                   <td>${user.role}</td>
                   <td>${user.created_at}</td>
                 </tr>`;
      });
      document.getElementById("usersTable").innerHTML = html;
    });
}
setInterval(loadUsers, 5000);
loadUsers();
</script>