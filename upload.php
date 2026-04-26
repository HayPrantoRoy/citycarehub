<?php
/**
 * Community post creator (used by post.php AJAX).
 * Posts live in the active city DB.
 */
require_once __DIR__ . '/connection.php';
date_default_timezone_set('Asia/Dhaka');

if (empty($_SESSION['user_id'])) { http_response_code(401); echo 'Login required.'; exit; }
if (!$conn)                      { http_response_code(400); echo 'No active city.'; exit; }

$user_id     = (int)$_SESSION['user_id'];
$user_name   = $_SESSION['user_name']  ?? 'User';
$profile_pic = $_SESSION['user_image'] ?: 'img/blank_user.png';
$post_text   = trim($_POST['text'] ?? '');
$post_image  = '';

if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? 1) === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg','image/png','image/gif','image/webp'];
    if (!in_array($_FILES['image']['type'], $allowedTypes)) {
        http_response_code(400); echo 'Only JPG, PNG, GIF, WebP allowed.'; exit;
    }
    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        http_response_code(400); echo 'Image too large (max 5MB).'; exit;
    }
    $dir = __DIR__ . '/uploads/posts';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $fname = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $dir . '/' . $fname)) {
        $post_image = 'uploads/posts/' . $fname;
    } else {
        http_response_code(500); echo 'Upload failed.'; exit;
    }
}

if ($post_text === '' && $post_image === '') {
    http_response_code(400); echo 'Empty post.'; exit;
}

$post_date = date('Y-m-d H:i:s');
$stmt = $conn->prepare(
    "INSERT INTO posts (user_id, user_name, post_date, profile_pic, post_text, post_image, reactions, is_active)
     VALUES (?,?,?,?,?,?,0,1)"
);
$stmt->bind_param('isssss', $user_id, $user_name, $post_date, $profile_pic, $post_text, $post_image);
if ($stmt->execute()) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo 'Post created successfully';
    } else {
        header('Location: ' . city_url('post.php')); exit;
    }
} else {
    http_response_code(500); echo 'DB error: ' . $stmt->error;
}
