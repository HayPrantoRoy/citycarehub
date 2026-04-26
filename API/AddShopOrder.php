<?php
/**
 * API/AddShopOrder.php
 * Accepts a cart checkout. Users live in the master DB; orders live in the
 * active city DB. Notifies Delivery staff via SMS.
 */
require_once __DIR__ . '/../connection.php';
require_once __DIR__ . '/SmsHelper.php';

header('Content-Type: application/json');

if (!$conn || !$master) { echo json_encode(['status'=>'error','message'=>'No active city.']); exit; }

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data) || !isset($data['name'],$data['phone'],$data['address'],$data['payment_method'],$data['cart_items'])) {
    echo json_encode(['status'=>'error','message'=>'Invalid input.']); exit;
}

$sms = new SmsHelper();
date_default_timezone_set('Asia/Dhaka');

$name    = $conn->real_escape_string($data['name']);
$phone   = $conn->real_escape_string($data['phone']);
$address = $conn->real_escape_string($data['address']);
$payment = $conn->real_escape_string($data['payment_method']);
$cart    = $data['cart_items'];
$total   = 0.0;
foreach ($cart as $it) $total += ((float)$it['price']) * ((int)$it['quantity']);

// 1) Ensure user exists in MASTER DB
$userid = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if ($userid === 0) {
    $p = $master->real_escape_string($data['phone']);
    $r = $master->query("SELECT id FROM citycare_users WHERE phone='$p' LIMIT 1");
    if ($r && $row = $r->fetch_assoc()) {
        $userid = (int)$row['id'];
    } else {
        $rand = rand(1000, 9999);
        $hash = password_hash((string)$rand, PASSWORD_DEFAULT);
        $city_id = (int)($_SESSION['city_id'] ?? 0);
        $stmt = $master->prepare(
            "INSERT INTO citycare_users (full_name, phone, address, password, is_user_active, home_city_id)
             VALUES (?,?,?,?,1,?)"
        );
        $stmt->bind_param('ssssi', $data['name'], $data['phone'], $data['address'], $hash, $city_id);
        if ($stmt->execute()) {
            $userid = $stmt->insert_id;
            $sms->SendSMS($data['phone'], "Welcome to " . APP_NAME . ". Username: {$data['phone']} Password: $rand");
        } else {
            echo json_encode(['status'=>'error','message'=>'User creation failed.']); exit;
        }
    }
    $_SESSION['user_id']       = $userid;
    $_SESSION['user_name']     = $data['name'];
    $_SESSION['user_phone']    = $data['phone'];
    $_SESSION['user_address']  = $data['address'];
    $_SESSION['user_image']    = 'img/blank_user.png';
    $_SESSION['is_user_active']= 1;
}

// 2) Insert master order row in CITY DB
$order_date = date('Y-m-d H:i:s');
$stmt = $conn->prepare(
    "INSERT INTO city_order_master
     (userid, order_type, customer_name, customer_phone_no, Delivery_Address,
      order_date, payment_status, delivery_status, Total_Price)
     VALUES (?, 'Shop', ?, ?, ?, ?, ?, 'Pending', ?)"
);
$stmt->bind_param('isssssd', $userid, $data['name'], $data['phone'], $data['address'], $order_date, $data['payment_method'], $total);
if (!$stmt->execute()) { echo json_encode(['status'=>'error','message'=>'Order insert failed: '.$conn->error]); exit; }
$order_id = $stmt->insert_id;

// 3) Insert each cart line + decrement stock
$stmtD = $conn->prepare(
    "INSERT INTO city_order_details (order_id, product_id, product_details, Quantity, Price, Total_Price)
     VALUES (?,?,?,?,?,?)"
);
$stmtS = $conn->prepare("UPDATE city_products SET stock = GREATEST(stock - ?, 0) WHERE id = ?");
foreach ($cart as $it) {
    $pid   = (int)$it['id'];
    $nm    = $it['name'];
    $qty   = (int)$it['quantity'];
    $price = (float)$it['price'];
    $line  = $price * $qty;
    $stmtD->bind_param('iisidd', $order_id, $pid, $nm, $qty, $price, $line);
    $stmtD->execute();
    if ($pid > 0) { $stmtS->bind_param('ii', $qty, $pid); $stmtS->execute(); }
}

// 4) SMS delivery staff
$nums = [];
if ($r = $conn->query("SELECT mobile_no FROM city_staff WHERE type='Delivery' AND is_active=1")) {
    while ($row = $r->fetch_assoc()) $nums[] = $row['mobile_no'];
}
if ($nums) {
    $sms->sms_send(implode(',', $nums),
        "New Shop Order #$order_id - {$data['name']} - {$data['phone']} - {$data['address']}");
}

echo json_encode(['status'=>'success','message'=>'Order placed successfully.','order_id'=>$order_id]);
