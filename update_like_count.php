<?php
require_once __DIR__ . '/connection.php';
if (!$conn) exit;

$infoId = (int)($_POST['infoId'] ?? 0);
$count  = (int)($_POST['count']  ?? 0);
if ($infoId && $count >= 0) {
    $conn->query("UPDATE City_Info SET like_count = $count WHERE id = $infoId");
}
