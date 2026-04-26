<?php
/**
 * Add comment to a post. Comments live in the active city DB;
 * user_id references master.citycare_users.id.
 */
require_once __DIR__ . '/connection.php';
if (!$conn) { http_response_code(400); echo 'No active city.'; exit; }

if (empty($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success'=>false,'showLoginModal'=>true]); exit;
}

$user_id      = (int)$_SESSION['user_id'];
$post_id      = (int)($_POST['post_id'] ?? 0);
$comment_text = trim($_POST['comment_text'] ?? '');

if (!$post_id || $comment_text === '') { echo 'Missing required data.'; exit; }

$stmt = $conn->prepare("INSERT INTO comments (user_id, post_id, comment_text, created_at) VALUES (?,?,?,NOW())");
$stmt->bind_param('iis', $user_id, $post_id, $comment_text);
echo $stmt->execute() ? 'success' : ('DB error: ' . $stmt->error);
