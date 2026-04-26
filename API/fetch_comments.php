<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/connection.php';

if (!$conn || !$master) exit;

$post_id = (int)($_GET['post_id'] ?? 0);
if (!$post_id) exit;

// Comments live in city DB, users live in master DB
$r = $conn->query("SELECT user_id, comment_text, created_at FROM comments WHERE post_id=$post_id ORDER BY id DESC");
if (!$r) exit;

while ($row = $r->fetch_assoc()) {
    $uid = (int)$row['user_id'];
    $u = null;
    $ur = $master->query("SELECT full_name, image FROM citycare_users WHERE id=$uid LIMIT 1");
    if ($ur && $urow = $ur->fetch_assoc()) $u = $urow;
    $name = $u['full_name'] ?? 'User';
    $pic  = $u['image'] ?: 'img/blank_user.png';
    echo '<div class="comment"><img src="'.htmlspecialchars($pic).'" alt=""><div class="bubble"><b>'.htmlspecialchars($name).'</b>'.htmlspecialchars($row['comment_text']).'</div></div>';
}
