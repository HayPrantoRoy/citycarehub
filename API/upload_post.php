<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/connection.php';

if (!$conn) { http_response_code(400); echo 'No city.'; exit; }
if (empty($_SESSION['user_id'])) { http_response_code(401); echo 'Login required.'; exit; }

$user_id = (int)$_SESSION['user_id'];
$name    = $_SESSION['user_name'] ?? 'User';
$pic     = $_SESSION['user_image'] ?: 'img/blank_user.png';
$text    = trim($_POST['text'] ?? '');

$img_path = '';
if (!empty($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
        $dir = __DIR__ . '/../uploads/posts';
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $fname = time() . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $dir . '/' . $fname)) {
            $img_path = 'uploads/posts/' . $fname;
        }
    }
}

if ($text === '' && $img_path === '') { http_response_code(400); echo 'Empty post.'; exit; }

$stmt = $conn->prepare("INSERT INTO posts (user_id, user_name, profile_pic, post_text, post_image, post_date, reactions, is_active) VALUES (?,?,?,?,?, NOW(), 0, 1)");
$stmt->bind_param('issss', $user_id, $name, $pic, $text, $img_path);
if ($stmt->execute()) echo 'ok';
else { http_response_code(500); echo 'Error: ' . $stmt->error; }
