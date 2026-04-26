<?php
/**
 * CityCareHub - Master database installer.
 * Run once from the browser: http://localhost/citycarehub/install.php
 */
require_once __DIR__ . '/includes/config.php';

$messages = [];
$ok = true;

// Connect without DB
$server = @new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($server->connect_error) {
    $ok = false;
    $messages[] = ['danger', 'Could not connect to MySQL: ' . $server->connect_error];
} else {
    $server->set_charset(DB_CHARSET);

    // Create master DB
    $db = MASTER_DB;
    if ($server->query("CREATE DATABASE IF NOT EXISTS `$db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
        $messages[] = ['success', "Database <code>$db</code> ready."];
    } else {
        $ok = false;
        $messages[] = ['danger', 'Create DB failed: ' . $server->error];
    }
    $server->select_db($db);

    // Schema
    $schema = [
        // Cities registry
        "CREATE TABLE IF NOT EXISTS `cities` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `city_name` VARCHAR(150) NOT NULL,
            `city_name_bn` VARCHAR(150) DEFAULT NULL,
            `city_slug` VARCHAR(100) NOT NULL UNIQUE,
            `db_name` VARCHAR(100) NOT NULL,
            `owner_name` VARCHAR(150) NOT NULL,
            `owner_phone` VARCHAR(30) NOT NULL,
            `owner_email` VARCHAR(150) DEFAULT NULL,
            `owner_password` VARCHAR(255) NOT NULL,
            `address` VARCHAR(500) DEFAULT NULL,
            `lat` DECIMAL(10,6) DEFAULT NULL,
            `lng` DECIMAL(10,6) DEFAULT NULL,
            `logo` VARCHAR(255) DEFAULT NULL,
            `cover_image` VARCHAR(255) DEFAULT NULL,
            `theme_color` VARCHAR(20) DEFAULT '#e91e63',
            `description` TEXT,
            `role_id` INT DEFAULT 1,
            `is_active` TINYINT(1) DEFAULT 1,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY `uniq_phone` (`owner_phone`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        // Global users (shared across cities; track home city)
        "CREATE TABLE IF NOT EXISTS `citycare_users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `full_name` VARCHAR(255) DEFAULT NULL,
            `address` TEXT,
            `phone` VARCHAR(30) NOT NULL,
            `email` VARCHAR(255) DEFAULT NULL,
            `password` VARCHAR(255) DEFAULT NULL,
            `image` VARCHAR(255) DEFAULT NULL,
            `home_city_id` INT DEFAULT NULL,
            `is_user_active` TINYINT(1) DEFAULT 1,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY `uniq_phone_user` (`phone`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        // Roles
        "CREATE TABLE IF NOT EXISTS `roles` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(50) NOT NULL UNIQUE,
            `description` VARCHAR(255) DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        // Role permissions (which menu_key for which role)
        "CREATE TABLE IF NOT EXISTS `role_permissions` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `role_id` INT NOT NULL,
            `menu_key` VARCHAR(80) NOT NULL,
            `can_view` TINYINT(1) DEFAULT 1,
            `can_add` TINYINT(1) DEFAULT 1,
            `can_edit` TINYINT(1) DEFAULT 1,
            `can_delete` TINYINT(1) DEFAULT 1,
            UNIQUE KEY `uniq_role_menu` (`role_id`,`menu_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        // Admin login sessions / audit (optional; minimal table)
        "CREATE TABLE IF NOT EXISTS `admin_login_log` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `city_id` INT DEFAULT NULL,
            `actor_type` VARCHAR(20) DEFAULT 'city_admin',
            `actor_id` INT DEFAULT NULL,
            `phone` VARCHAR(30) DEFAULT NULL,
            `ip` VARCHAR(60) DEFAULT NULL,
            `logged_at` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    ];

    foreach ($schema as $sql) {
        if (!$server->query($sql)) {
            $ok = false;
            $messages[] = ['danger', 'Schema error: ' . $server->error];
            break;
        }
    }
    if ($ok) $messages[] = ['success', 'Master schema created.'];

    // Seed roles + permissions
    $server->query("INSERT IGNORE INTO roles (id, name, description) VALUES
        (1, 'city_admin', 'Full access for a city'),
        (2, 'staff_delivery', 'Delivery staff - order list only'),
        (3, 'staff_rider',    'Rider staff - ride requests only')");

    // All menus admin has access to
    $admin_menus = ['dashboard','categories','shops','products','product_categories','news','orders','manual_orders','posts','staff','rides','available_rides','distance_pricing','basic_info','reports','ad_slides','users'];
    foreach ($admin_menus as $m) {
        $m_esc = $server->real_escape_string($m);
        $server->query("INSERT IGNORE INTO role_permissions (role_id, menu_key, can_view, can_add, can_edit, can_delete)
                        VALUES (1, '$m_esc', 1,1,1,1)");
    }
    // Staff delivery: dashboard + orders only (view/edit)
    foreach (['dashboard','orders','manual_orders'] as $m) {
        $server->query("INSERT IGNORE INTO role_permissions (role_id, menu_key, can_view, can_add, can_edit, can_delete)
                        VALUES (2, '$m', 1,0,1,0)");
    }
    // Staff rider: dashboard + rides + available_rides
    foreach (['dashboard','rides','available_rides'] as $m) {
        $server->query("INSERT IGNORE INTO role_permissions (role_id, menu_key, can_view, can_add, can_edit, can_delete)
                        VALUES (3, '$m', 1,1,1,0)");
    }
    $messages[] = ['success', 'Roles and permissions seeded.'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Install - CityCareHub</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  body { background: linear-gradient(135deg,#e91e63,#f06292); min-height:100vh; font-family:'Segoe UI',sans-serif; }
  .card { max-width:600px; margin:60px auto; border:none; border-radius:20px; box-shadow:0 10px 40px rgba(0,0,0,.15); }
  .brand { font-weight:800; color:#e91e63; }
</style>
</head>
<body>
<div class="container">
  <div class="card p-4">
    <h1 class="brand text-center mb-1"><i class="fa-solid fa-city"></i> CityCareHub</h1>
    <p class="text-center text-muted">Master Database Installer</p>
    <hr>
    <?php foreach ($messages as [$type,$msg]): ?>
      <div class="alert alert-<?= $type ?>"><?= $msg ?></div>
    <?php endforeach; ?>

    <?php if ($ok): ?>
      <div class="alert alert-success d-flex align-items-center gap-2">
        <i class="fa-solid fa-circle-check fa-xl"></i>
        <div>Installation complete. You can now register your first city.</div>
      </div>
      <div class="d-grid gap-2 mt-3">
        <a href="register.php" class="btn btn-lg text-white" style="background:linear-gradient(135deg,#e91e63,#f06292)">
          <i class="fa-solid fa-plus-circle"></i> Register a City
        </a>
        <a href="index.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-right"></i> Go to Home</a>
      </div>
    <?php else: ?>
      <div class="alert alert-danger">Installation failed. Fix the errors above and refresh.</div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
