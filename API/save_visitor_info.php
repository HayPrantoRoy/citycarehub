<?php
/**
 * API/save_visitor_info.php
 * Lightweight visitor logger - writes to per-city `visitors` table.
 */
require_once __DIR__ . '/../connection.php';
if (!$conn) exit;

$lat = isset($_POST['latitude'])  ? substr((string)$_POST['latitude'],  0, 30) : '';
$lng = isset($_POST['longitude']) ? substr((string)$_POST['longitude'], 0, 30) : '';
$ip  = $_SERVER['REMOTE_ADDR']      ?? '';
$ua  = $_SERVER['HTTP_USER_AGENT']  ?? '';

$stmt = $conn->prepare("INSERT INTO visitors (latitude, longitude, ip, user_agent) VALUES (?,?,?,?)");
$stmt->bind_param('ssss', $lat, $lng, $ip, $ua);
$stmt->execute();

// Return total visitor count for the city (optional, some pages use it)
$r = $conn->query("SELECT COUNT(*) c FROM visitors");
if ($r && $row = $r->fetch_assoc()) echo (int)$row['c'];
