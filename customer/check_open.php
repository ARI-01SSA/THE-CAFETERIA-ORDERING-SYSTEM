<?php
require_once '../config/databasecafeteria.php';

$stmt = $pdo->prepare("SELECT cafestatus FROM cafeteria_status WHERE status_id = 1");
$stmt->execute();
$status = $stmt->fetch();

if ($status['cafestatus'] === 'CLOSED') {
    echo "<div style='text-align:center; margin-top:50px;'>
            <h2>Cafeteria is currently CLOSED</h2>
            <p>Please come back later.</p>
            <h3>Cafeteria Operation: 8:00AM - 5:00PM </h3>
          </div>";
    exit;
}
?>