<?php
/**
 * API/AddCategoryInfo.php
 * Lets a citizen add a new business card into the active city's City_Info.
 * Image is uploaded into the flat /uploads/ folder.
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../connection.php';

if (!$conn) { echo json_encode(['status'=>'error','message'=>'No active city.']); exit; }

$imageName = '';
if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? 1) === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
        $dir = __DIR__ . '/../uploads';
        if (!is_dir($dir)) @mkdir($dir, 0777, true);
        $imageName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!@move_uploaded_file($_FILES['image']['tmp_name'], $dir . '/' . $imageName)) {
            echo json_encode(['status'=>'error','message'=>'Image upload failed.']); exit;
        }
    }
}

$category_id = (int)($_POST['category_id'] ?? 0);
$shop_name   = trim($_POST['shop_name']   ?? '');
$owner_name  = trim($_POST['owner_name']  ?? '');
$mobile_no   = trim($_POST['mobile_no']   ?? '');
$address     = trim($_POST['address']     ?? '');
$description = trim($_POST['description'] ?? '');

if (!$shop_name || !$owner_name || !$mobile_no || !$address || !$description || !$category_id) {
    echo json_encode(['status'=>'error','message'=>'Missing required fields.']); exit;
}

$stmt = $conn->prepare(
    "INSERT INTO City_Info (shop_name, owner_name, mobile_no, address, description, image, category_id, like_count, is_active)
     VALUES (?,?,?,?,?,?,?,0,1)"
);
$stmt->bind_param('ssssssi', $shop_name, $owner_name, $mobile_no, $address, $description, $imageName, $category_id);
if ($stmt->execute()) echo json_encode(['status'=>'success']);
else echo json_encode(['status'=>'error','message'=>'Database error: '.$stmt->error]);
