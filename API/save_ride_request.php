<?php
/**
 * API/save_ride_request.php
 * User in master, ride request in the active city.
 */
require_once __DIR__ . '/../connection.php';
require_once __DIR__ . '/SmsHelper.php';

if (!$conn || !$master) { http_response_code(400); echo 'no_city'; exit; }

$loc    = (int)($_POST['location_id']    ?? 0);
$type   = trim($_POST['ride_type']       ?? '');
$uname  = trim($_POST['user_name']       ?? '');
$uphone = trim($_POST['user_phone']      ?? '');
$uaddr  = trim($_POST['user_address']    ?? '');
$price  = (float)($_POST['price']        ?? 0);
$dt     = trim($_POST['schedule_time']   ?? date('Y-m-d H:i:s'));

if (!$loc || !$type || $uname === '' || $uphone === '') {
    http_response_code(400); echo 'invalid_input'; exit;
}

// Ensure user in master
$userid = (int)($_SESSION['user_id'] ?? 0);
if (!$userid) {
    $p = $master->real_escape_string($uphone);
    $r = $master->query("SELECT id FROM citycare_users WHERE phone='$p' LIMIT 1");
    if ($r && $u = $r->fetch_assoc()) $userid = (int)$u['id'];
    else {
        $rand = rand(1000,9999);
        $hash = password_hash((string)$rand, PASSWORD_DEFAULT);
        $city_id = (int)($_SESSION['city_id'] ?? 0);
        $stmt = $master->prepare("INSERT INTO citycare_users (full_name, phone, address, password, is_user_active, home_city_id) VALUES (?,?,?,?,1,?)");
        $stmt->bind_param('ssssi', $uname, $uphone, $uaddr, $hash, $city_id);
        if ($stmt->execute()) $userid = $stmt->insert_id;
    }
}

$stmt = $conn->prepare(
    "INSERT INTO city_ride_request
     (userid, locationid, ride_type, price, ride_date_time, userName, userPhone, userAddress, status)
     VALUES (?,?,?,?,?,?,?,?,'Pending')"
);
$stmt->bind_param('iisdssss', $userid, $loc, $type, $price, $dt, $uname, $uphone, $uaddr);
if (!$stmt->execute()) { http_response_code(500); echo 'db_error: '.$conn->error; exit; }

// SMS riders
$nums = [];
if ($r = $conn->query("SELECT mobile_no FROM city_staff WHERE type='Rider' AND is_active=1")) {
    while ($row = $r->fetch_assoc()) $nums[] = $row['mobile_no'];
}
if ($nums) {
    $dest = '';
    $r = $conn->query("SELECT location_en FROM distance_based_pricing WHERE id=$loc LIMIT 1");
    if ($r && $row = $r->fetch_assoc()) $dest = $row['location_en'];
    (new SmsHelper())->sms_send(implode(',', $nums),
        "New Ride: $uname / $uphone / $uaddr -> $dest / " . date('d/m/Y h:i A', strtotime($dt)));
}
echo 'success';
