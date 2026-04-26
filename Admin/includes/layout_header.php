<?php
/**
 * Admin layout header - sidebar + topbar.
 * Before including, define $page_slug and $page_title.
 */
require_once __DIR__ . '/admin_auth.php';

$page_slug  = $page_slug  ?? 'dashboard';
$page_title = $page_title ?? 'Dashboard';

// Reload perms if switched role
if (empty($_SESSION['admin_perms'])) load_admin_perms();

$menus  = admin_menus();
$perms  = $_SESSION['admin_perms'] ?? [];
$flash  = flash_get();
$initial = strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> - Admin - <?= APP_NAME ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <i class="fa-solid fa-city"></i>
      <div><?= APP_NAME ?><br><small style="color:#9ca3af;font-weight:400;font-size:11px;">Admin</small></div>
    </div>
    <div class="city-tag"><i class="fa-solid fa-location-dot"></i> <?= e($_SESSION['admin_city_name'] ?? '') ?></div>
    <nav>
      <?php foreach ($menus as $key => [$label, $icon, $file]):
        if (empty($perms[$key])) continue;
      ?>
        <a href="<?= e($file) ?>" class="<?= $page_slug === $key ? 'active' : '' ?>">
          <i class="<?= e($icon) ?>"></i> <span><?= e($label) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="foot">
      <div><?= e($_SESSION['admin_name'] ?? '') ?></div>
      <div style="color:#9ca3af;font-size:11px;">
        <?= str_replace('_',' ', e($_SESSION['admin_type'] ?? 'staff')) ?>
      </div>
    </div>
  </aside>

  <div class="content">
    <header class="topbar">
      <button class="toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
        <i class="fa-solid fa-bars"></i>
      </button>
      <h1><?= e($page_title) ?></h1>
      <div class="spacer"></div>
      <span class="userchip">
        <span class="avatar"><?= e($initial) ?></span>
        <span><?= e($_SESSION['admin_name'] ?? '') ?></span>
      </span>
      <a href="logout.php" class="logout" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
    </header>
    <main class="main">
      <?php foreach ($flash as $f): ?>
        <div class="flash <?= e($f['type']) ?>"><?= $f['message'] ?></div>
      <?php endforeach; ?>
