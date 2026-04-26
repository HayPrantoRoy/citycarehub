<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/connection.php';

header('Content-Type: application/json');
if (!$conn) { echo json_encode(['success'=>false]); exit; }
if (empty($_SESSION['user_id'])) { echo json_encode(['success'=>false,'showLoginModal'=>true]); exit; }

$uid  = (int)$_SESSION['user_id'];
$pid  = (int)($_POST['post_id'] ?? 0);
$text = trim($_POST['comment_text'] ?? '');
if (!$pid || $text === '') { echo json_encode(['success'=>false,'message'=>'Bad input.']); exit; }

$stmt = $conn->prepare("INSERT INTO comments (user_id, post_id, comment_text, created_at) VALUES (?,?,?, NOW())");
$stmt->bind_param('iis', $uid, $pid, $text);
$ok = $stmt->execute();
echo json_encode(['success'=>$ok]);
