<?php
/**
 * Common HTML head + topbar for citizen-facing pages.
 * Include variables you may define before including this file:
 *  - $page_title  (string)
 *  - $active_page (slug for bottom nav highlight: home, posts, order, about)
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth.php';

$page_title  = $page_title  ?? APP_NAME;
$active_page = $active_page ?? 'home';

// Look up theme color for active city
$theme_color = BRAND_PRIMARY;
if ($conn) {
    $r = $conn->query("SELECT theme_color FROM basic_info LIMIT 1");
    if ($r && $row = $r->fetch_assoc()) {
        $theme_color = $row['theme_color'] ?: BRAND_PRIMARY;
    }
}
$city_name = $_SESSION['city_name'] ?? null;
$city_slug = $_SESSION['city_slug'] ?? null;
$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?> - <?= APP_NAME ?></title>
  <link rel="icon" type="image/png" href="img/logo.png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="assets/css/app.css">
  <style>:root { --brand: <?= e($theme_color) ?>; }</style>
</head>
<body>
<header class="topbar">
  <a href="city.php<?= $city_slug ? '?city='.e($city_slug) : '' ?>" class="logo">
    <i class="fa-solid fa-city"></i> <?= APP_NAME ?>
  </a>
  <?php if ($city_name): ?>
    <span class="city-pill"><i class="fa-solid fa-location-dot"></i> <?= e($city_name) ?></span>
  <?php endif; ?>
  <div class="spacer"></div>
  <?php if (user_is_logged_in()): ?>
    <a href="profile.php<?= $city_slug ? '?city='.e($city_slug) : '' ?>">
      <img src="<?= e($_SESSION['user_image'] ?? 'img/blank_user.png') ?>" class="avatar" alt="Me">
    </a>
  <?php else: ?>
    <a href="login.php<?= $city_slug ? '?city='.e($city_slug) : '' ?>" class="btn-ghost" style="padding:6px 12px;font-size:13px;">
      <i class="fa-solid fa-right-to-bracket"></i> Login
    </a>
  <?php endif; ?>
</header>

<?php foreach ($flash as $f): ?>
  <div class="flash <?= e($f['type']) ?>"><?= $f['message'] ?></div>
<?php endforeach; ?>
