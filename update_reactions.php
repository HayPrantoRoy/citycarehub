<?php
require_once __DIR__ . '/connection.php';
header('Content-Type: application/json');
if (!$conn) { echo json_encode(['success'=>false]); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;

$postId = (int)($_POST['post_id'] ?? 0);
$userId = (int)($_SESSION['user_id'] ?? 0);
if (!$postId || !$userId) { echo json_encode(['success'=>false,'showLoginModal'=>true]); exit; }

$check = $conn->prepare("SELECT id FROM reactions WHERE user_id=? AND post_id=?");
$check->bind_param('ii', $userId, $postId);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $del = $conn->prepare("DELETE FROM reactions WHERE user_id=? AND post_id=?");
    $del->bind_param('ii', $userId, $postId); $del->execute();
    $conn->query("UPDATE posts SET reactions = GREATEST(reactions - 1, 0) WHERE id = $postId");
    echo json_encode(['success'=>true,'status'=>'unreacted','image'=>'img/heart.png']);
} else {
    $ins = $conn->prepare("INSERT INTO reactions (user_id, post_id, reactions, created_at) VALUES (?,?,1,NOW())");
    $ins->bind_param('ii', $userId, $postId); $ins->execute();
    $conn->query("UPDATE posts SET reactions = reactions + 1 WHERE id = $postId");
    echo json_encode(['success'=>true,'status'=>'reacted','image'=>'img/love2.png']);
}
