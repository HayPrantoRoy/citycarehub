<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/connection.php';

header('Content-Type: application/json');
if (!$conn) { echo json_encode(['success'=>false]); exit; }

$info_id = (int)($_POST['info_id'] ?? 0);
$count   = (int)($_POST['count']   ?? 0);
if (!$info_id) { echo json_encode(['success'=>false]); exit; }

$conn->query("UPDATE City_Info SET like_count = GREATEST($count, like_count) WHERE id = $info_id");
echo json_encode(['success'=>true]);
