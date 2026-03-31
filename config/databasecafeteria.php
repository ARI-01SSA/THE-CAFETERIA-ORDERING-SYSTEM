<?php
$host = "localhost";
$dbname = "cafeteria3_database";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );
    // Betulkan typo: ATTR_ERRMODE, ATTR_DEFAULT_FETCH_MODE
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// NGROK URL (untuk akses dari luar semasa pembangunan)
define('BASE_URL', 'https://phytosociologic-lanita-derangedly.ngrok-free.dev/cafeteriaordering_system2/');

// alredy defined for payment gateway integration
define('TOYYIBPAY_USER_SECRET_KEY', 'adskqkwa-a4m0-ctcl-bg2c-g8dvs5bvjtp5');
define('TOYYIBPAY_CATEGORY_CODE', 'rrwxf5z1');
define('TOYYIBPAY_CREATE_BILL_URL', 'https://dev.toyyibpay.com/index.php/api/createBill');
?>