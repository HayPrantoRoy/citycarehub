<?php
/**
 * Render a post's comments. Comments live in city DB, users in master DB.
 * Two-step fetch keeps the schemas clean.
 */
require_once __DIR__ . '/connection.php';
if (!$conn || !$master) exit;

$postId = (int)($_GET['post_id'] ?? 0);
if (!$postId) exit;

$r = $conn->query("SELECT user_id, comment_text FROM comments WHERE post_id = $postId ORDER BY id DESC");
if (!$r) exit;

// Collect user IDs, one master query.
$rows = [];
$ids  = [];
while ($row = $r->fetch_assoc()) { $rows[] = $row; $ids[] = (int)$row['user_id']; }

$users = [];
if ($ids) {
    $in = implode(',', array_map('intval', array_unique($ids)));
    $ur = $master->query("SELECT id, full_name, image FROM citycare_users WHERE id IN ($in)");
    if ($ur) while ($u = $ur->fetch_assoc()) $users[(int)$u['id']] = $u;
}

foreach ($rows as $row) {
    $u    = $users[(int)$row['user_id']] ?? null;
    $pic  = $u['image'] ?? '';
    if (!$pic) $pic = 'img/blank_user.png';
    if (strpos($pic, 'http') !== 0 && strpos($pic, 'uploads/') !== 0 && strpos($pic, 'img/') !== 0) {
        // relative filename only
        $pic = 'uploads/' . $pic;
    }
    $name    = $u['full_name']      ?? 'User';
    $comment = $row['comment_text'];
    echo '<div class="single-comment">'
       . '<img src="' . htmlspecialchars($pic) . '" alt="User" class="comment-user-pic">'
       . '<div class="comment-bubble">'
       .   '<div class="comment-user-name">' . htmlspecialchars($name) . '</div>'
       .   '<div class="comment-text">' . htmlspecialchars($comment) . '</div>'
       . '</div></div>';
}
