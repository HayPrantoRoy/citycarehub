<?php
/**
 * Legacy card submit (BCC's info.php form). Delegates to the new API.
 */
require_once __DIR__ . '/connection.php';
if (!$conn) { http_response_code(400); echo 'No active city.'; exit; }

$shop_name   = trim($_POST['shop_name']   ?? '');
$owner_name  = trim($_POST['owner_name']  ?? '');
$mobile_no   = trim($_POST['mobile_no']   ?? '');
$address     = trim($_POST['address']     ?? '');
$description = trim($_POST['description'] ?? '');
$category_id = (int)($_POST['category_id'] ?? 0);

$imageName = '';
if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? 1) === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
        $dir = __DIR__ . '/uploads';
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $imageName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $dir . '/' . $imageName);
    }
}

if (!$shop_name || !$owner_name || !$mobile_no || !$address || !$category_id) {
    echo 'Missing required fields'; exit;
}

$stmt = $conn->prepare(
    "INSERT INTO City_Info (shop_name, owner_name, mobile_no, address, description, image, category_id, like_count, is_active)
     VALUES (?,?,?,?,?,?,?,0,1)"
);
$stmt->bind_param('ssssssi', $shop_name, $owner_name, $mobile_no, $address, $description, $imageName, $category_id);
if ($stmt->execute()) header("Location: info.php?category=$category_id&success=1");
else echo 'Error: ' . $stmt->error;
