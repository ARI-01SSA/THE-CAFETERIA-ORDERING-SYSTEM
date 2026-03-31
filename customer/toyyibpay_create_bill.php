<?php
session_start();
require_once '../config/databasecafeteria.php';
require_once '../authentication/auth_check.php';

$order_id = (int)($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    die("Invalid order id.");
}

// 1) Get order info + user info
$stmt = $pdo->prepare("
    SELECT 
        o.order_id,
        o.order_number,
        o.total_amount,
        o.payment_method,
        u.username,
        u.email,
        u.phone
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    WHERE o.order_id = ?
    LIMIT 1
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found.");
}

if ($order['payment_method'] !== 'online') {
    die("This order is not online payment.");
}

// 2) Prepare data for ToyyibPay
$billName = "UPTM Order #" . $order['order_number'];
$billDescription = "Order #" . $order['order_number'];
$amount = (float)$order['total_amount'] * 100; // ToyyibPay needs in cents

// IMPORTANT: localhost cannot be accessed by ToyyibPay
// For testing use NGROK link - PASTIKAN BASE_URL ADA NGROK LINK
$returnURL   = BASE_URL . 'customer/toyyibpay_status.php';
$callbackURL = BASE_URL . 'customer/toyyibpay_callback.php';



// 3) Prepare ToyyibPay request
$data = [
    'userSecretKey'           => TOYYIBPAY_USER_SECRET_KEY,
    'categoryCode'            => TOYYIBPAY_CATEGORY_CODE,
    'billName'                => substr($billName, 0, 30),
    'billDescription'         => substr($billDescription, 0, 30),
    'billPriceSetting'        => 1,
    'billPayorInfo'           => 1,
    'billAmount'              => $amount,
    'billReturnUrl'           => $returnURL,
    'billCallbackUrl'         => $callbackURL,
    'billExternalReferenceNo' => $order['order_number'],
    'billTo'                  => substr($order['username'], 0, 30),
    'billEmail'               => $order['email'],
    'billPhone'               => $order['phone'] ?? '',
];

// 4) Send request to ToyyibPay
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, TOYYIBPAY_CREATE_BILL_URL);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));

curl_setopt($curl, CURLOPT_HTTPHEADER, [
    'ngrok-skip-browser-warning: true' // untuk bypass warning ngrok saat testing
]);

// just for development, disable SSL verification (not recommended for production)
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_TIMEOUT, 30);

$result = curl_exec($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$curlError = curl_error($curl);
curl_close($curl);

if ($curlError) {
    die("CURL Error: " . $curlError);
}

// 5) Parse response
$obj = json_decode($result, true);

if (isset($obj[0]['BillCode'])) {
    // Save bill code to database
    $billCode = $obj[0]['BillCode'];
    
    $stmt = $pdo->prepare("UPDATE payments SET bill_code = ? WHERE order_id = ?");
    $stmt->execute([$billCode, $order_id]);
    
    // Redirect to ToyyibPay payment page
    header("Location: https://dev.toyyibpay.com/" . $billCode);
    exit;
} else {
    // Log error for debugging
    error_log("ToyyibPay Error for Order {$order_id}: " . print_r($obj, true));
    
    echo "<h3>Error Creating Bill</h3>";
    echo "<p>Please try again or contact support.</p>";
    echo "<pre>";
    print_r($obj);
    echo "</pre>";
    echo "<a href='checkout.php' class='btn btn-primary'>Back to Checkout</a>";
    exit;
}
?>