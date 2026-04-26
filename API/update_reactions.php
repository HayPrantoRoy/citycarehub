<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/connection.php';

header('Content-Type: application/json');

if (!$conn) { echo json_encode(['success'=>false,'message'=>'No active city.']); exit; }
if (empty($_SESSION['user_id'])) { echo json_encode(['success'=>false,'showLoginModal'=>true]); exit; }

$post_id = (int)($_POST['post_id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];
if (!$post_id) { echo json_encode(['success'=>false,'message'=>'Bad input.']); exit; }

$r = $conn->query("SELECT id FROM reactions WHERE user_id=$user_id AND post_id=$post_id LIMIT 1");
if ($r && $r->num_rows) {
    $conn->query("DELETE FROM reactions WHERE user_id=$user_id AND post_id=$post_id");
    $conn->query("UPDATE posts SET reactions = GREATEST(reactions - 1, 0) WHERE id=$post_id");
    echo json_encode(['success'=>true,'status'=>'unreacted']);
} else {
    $conn->query("INSERT INTO reactions (user_id, post_id, reactions, created_at) VALUES ($user_id, $post_id, 1, NOW())");
    $conn->query("UPDATE posts SET reactions = reactions + 1 WHERE id=$post_id");
    echo json_encode(['success'=>true,'status'=>'reacted']);
}
