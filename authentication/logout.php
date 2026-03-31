<?php
session_start();
require_once "../config/databasecafeteria.php";

// ensure ada role dalam session
$role = $_SESSION['role'] ?? null;

if ($role === 'admin') {
    // Check status cafeteria
    $stmt = $pdo->query("SELECT cafestatus FROM cafeteria_status WHERE status_id = 1");
    $status = $stmt->fetchColumn();

    if ($status === 'OPEN') {
        // if still OPEN → cannot logout
        echo "<script>
                alert('⚠️ Please CLOSE the operation before logout.');
                window.location.href='../admin/dashboard.php';
              </script>";
        exit;
    }

    // CLOSED > can logout
    session_destroy();
    header("Location: login.php");
    exit;

} elseif ($role === 'customer') {
    // Customer > logout directly, no status check needed
    session_destroy();
    header("Location: login.php");
    exit;

} else {
    // if no valid role, just destroy session and redirect to login
    session_destroy();
    header("Location: login.php");
    exit;
}
?>