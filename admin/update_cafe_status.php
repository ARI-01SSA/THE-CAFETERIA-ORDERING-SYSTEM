<?php
session_start();
require_once "../config/databasecafeteria.php";
require_once "../admin/admin_check.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {

    $status = $_POST['status'];

    if ($status === 'OPEN' || $status === 'CLOSED') {
        $stmt = $pdo->prepare(
            "UPDATE cafeteria_status SET cafestatus = ? WHERE status_id = 1"
        );
        $stmt->execute([$status]);
    }
}

header("Location: dashboard.php");
exit;
?>

