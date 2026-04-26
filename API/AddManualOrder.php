<?php
/**
 * API/AddManualOrder.php
 * Free-form order request. User lives in master, order row in active city.
 */
require_once __DIR__ . '/../connection.php';
require_once __DIR__ . '/SmsHelper.php';

header('Content-Type: application/json');
if (!$conn || !$master) { echo json_encode(['status'=>'error','message'=>'No active city.']); exit; }

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) $data = $_POST;
if (!isset($data['name'],$data['phone'],$data['address'],$data['product'])) {
    echo json_encode(['status'=>'error','message'=>'Invalid input.']); exit;
}
$payment = $data['payment'] ?? 'Cash on Delivery';

$sms = new SmsHelper();
date_default_timezone_set('Asia/Dhaka');

// 1) master.citycare_users
$userid = (int)($_SESSION['user_id'] ?? 0);
if (!$userid) {
    $p = $master->real_escape_string($data['phone']);
    $r = $master->query("SELECT id FROM citycare_users WHERE phone='$p' LIMIT 1");
    if ($r && $u = $r->fetch_assoc()) { $userid = (int)$u['id']; }
    else {
        $rand = rand(1000,9999);
        $hash = password_hash((string)$rand, PASSWORD_DEFAULT);
        $city_id = (int)($_SESSION['city_id'] ?? 0);
        $stmt = $master->prepare(
            "INSERT INTO citycare_users (full_name, phone, address, password, is_user_active, home_city_id)
             VALUES (?,?,?,?,1,?)"
        );
        $stmt->bind_param('ssssi', $data['name'], $data['phone'], $data['address'], $hash, $city_id);
        if ($stmt->execute()) $userid = $stmt->insert_id;
    }
}

// 2) city.city_order_master (Manual)
$order_date = date('Y-m-d H:i:s');
$stmt = $conn->prepare(
    "INSERT INTO city_order_master
     (userid, order_type, customer_name, customer_phone_no, Delivery_Address,
      order_date, payment_status, delivery_status, Total_Price)
     VALUES (?, 'Manual', ?, ?, ?, ?, ?, 'Pending', 0)"
);
$stmt->bind_param('isssss', $userid, $data['name'], $data['phone'], $data['address'], $order_date, $payment);
if (!$stmt->execute()) { echo json_encode(['status'=>'error','message'=>'Insert failed.']); exit; }
$order_id = $stmt->insert_id;

$det = $conn->real_escape_string($data['product']);
$conn->query("INSERT INTO city_order_details (order_id, product_id, product_details, Quantity, Price, Total_Price)
              VALUES ($order_id, NULL, '$det', 0, 0, 0)");

// 3) SMS delivery
$nums = [];
if ($r = $conn->query("SELECT mobile_no FROM city_staff WHERE type='Delivery' AND is_active=1")) {
    while ($row = $r->fetch_assoc()) $nums[] = $row['mobile_no'];
}
if ($nums) $sms->sms_send(implode(',', $nums),
    "Manual Order #$order_id - {$data['name']} - {$data['phone']}");

echo json_encode(['status'=>'success','order_id'=>$order_id]);
