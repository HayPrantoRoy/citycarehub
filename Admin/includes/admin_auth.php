<?php
/**
 * CityCareHub - Admin Auth
 * Handles login for two actor types:
 *   - city_admin : row in master.cities
 *   - staff      : row in {city_db}.city_staff (delivery or rider)
 *
 * Session keys:
 *   $_SESSION['admin_type']    'city_admin' | 'staff_delivery' | 'staff_rider'
 *   $_SESSION['admin_id']      id in the respective table
 *   $_SESSION['admin_name']
 *   $_SESSION['admin_phone']
 *   $_SESSION['admin_city_id']
 *   $_SESSION['admin_city_db']
 *   $_SESSION['admin_city_name']
 *   $_SESSION['admin_city_slug']
 *   $_SESSION['admin_role_id'] 1=city_admin, 2=staff_delivery, 3=staff_rider
 *   $_SESSION['admin_perms']   array of menu_key => row
 */
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/connection.php';

function admin_is_logged_in() {
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_city_db']);
}

/**
 * Obtain a mysqli connection to the logged-in admin's city DB.
 */
function admin_db() {
    static $conn = null;
    if ($conn) return $conn;
    if (empty($_SESSION['admin_city_db'])) return null;
    $conn = db_connect($_SESSION['admin_city_db']);
    return $conn;
}

/**
 * Fetch permissions for the role and cache in session.
 */
function load_admin_perms() {
    global $master;
    if (!$master || empty($_SESSION['admin_role_id'])) { $_SESSION['admin_perms'] = []; return; }
    $rid = (int)$_SESSION['admin_role_id'];
    $r = $master->query("SELECT menu_key, can_view, can_add, can_edit, can_delete FROM role_permissions WHERE role_id = $rid");
    $perms = [];
    if ($r) while ($row = $r->fetch_assoc()) $perms[$row['menu_key']] = $row;
    $_SESSION['admin_perms'] = $perms;
}

function can($menu_key, $action = 'view') {
    $perms = $_SESSION['admin_perms'] ?? [];
    if (empty($perms[$menu_key])) return false;
    return (int)($perms[$menu_key]['can_' . $action] ?? 0) === 1;
}

function require_admin($menu_key = 'dashboard') {
    if (!admin_is_logged_in()) { header('Location: index.php'); exit; }
    if (!can($menu_key, 'view')) {
        flash_set('danger', 'You do not have permission to view this page.');
        header('Location: dashboard.php'); exit;
    }
}

function admin_logout() {
    foreach ($_SESSION as $k => $_) if (strpos($k, 'admin_') === 0) unset($_SESSION[$k]);
    session_regenerate_id(true);
}

/**
 * Attempt login across city_admin (master.cities) and staff (per-city city_staff).
 * Returns true on success.
 */
function try_admin_login($phone, $password) {
    global $master;
    if (!$master) return 'Master DB not available.';

    $p = $master->real_escape_string($phone);

    // 1) City admin in master.cities
    $r = $master->query("SELECT * FROM cities WHERE owner_phone = '$p' AND is_active = 1 LIMIT 1");
    if ($r && $c = $r->fetch_assoc()) {
        $ok = password_verify($password, $c['owner_password']) || $c['owner_password'] === $password;
        if (!$ok) return 'Wrong password.';
        $_SESSION['admin_type']      = 'city_admin';
        $_SESSION['admin_id']        = (int)$c['id'];
        $_SESSION['admin_name']      = $c['owner_name'];
        $_SESSION['admin_phone']     = $c['owner_phone'];
        $_SESSION['admin_city_id']   = (int)$c['id'];
        $_SESSION['admin_city_db']   = $c['db_name'];
        $_SESSION['admin_city_name'] = $c['city_name'];
        $_SESSION['admin_city_slug'] = $c['city_slug'];
        $_SESSION['admin_role_id']   = 1;
        load_admin_perms();
        $master->query("INSERT INTO admin_login_log (city_id, actor_type, actor_id, phone, ip) VALUES ({$_SESSION['admin_city_id']}, 'city_admin', {$_SESSION['admin_id']}, '$p', '" . $master->real_escape_string($_SERVER['REMOTE_ADDR'] ?? '') . "')");
        return true;
    }

    // 2) Staff in each city's city_staff
    $list = $master->query("SELECT id, city_name, city_slug, db_name FROM cities WHERE is_active = 1");
    if ($list) while ($city = $list->fetch_assoc()) {
        $cdb = db_connect($city['db_name']);
        if (!$cdb) continue;
        $s = $cdb->real_escape_string($phone);
        $sr = $cdb->query("SELECT * FROM city_staff WHERE mobile_no = '$s' AND is_active = 1 LIMIT 1");
        if ($sr && $st = $sr->fetch_assoc()) {
            $ok = password_verify($password, $st['password']) || $st['password'] === $password;
            if (!$ok) { $cdb->close(); return 'Wrong password.'; }
            $type = $st['type'] === 'Rider' ? 'staff_rider' : 'staff_delivery';
            $rid  = $st['type'] === 'Rider' ? 3 : 2;
            $_SESSION['admin_type']      = $type;
            $_SESSION['admin_id']        = (int)$st['id'];
            $_SESSION['admin_name']      = $st['name'];
            $_SESSION['admin_phone']     = $st['mobile_no'];
            $_SESSION['admin_city_id']   = (int)$city['id'];
            $_SESSION['admin_city_db']   = $city['db_name'];
            $_SESSION['admin_city_name'] = $city['city_name'];
            $_SESSION['admin_city_slug'] = $city['city_slug'];
            $_SESSION['admin_role_id']   = $rid;
            load_admin_perms();
            $master->query("INSERT INTO admin_login_log (city_id, actor_type, actor_id, phone, ip) VALUES ({$_SESSION['admin_city_id']}, '$type', {$_SESSION['admin_id']}, '$p', '" . $master->real_escape_string($_SERVER['REMOTE_ADDR'] ?? '') . "')");
            $cdb->close();
            return true;
        }
        $cdb->close();
    }

    return 'Account not found.';
}

// List of all menus with icons + allowed roles
function admin_menus() {
    return [
        'dashboard'          => ['Dashboard',          'fa-solid fa-chart-line',       'dashboard.php'],
        'basic_info'         => ['City Info',          'fa-solid fa-city',             'basic_info.php'],
        'categories'         => ['Service Categories', 'fa-solid fa-shapes',           'categories.php'],
        'shops'              => ['Shops / Businesses', 'fa-solid fa-store',            'shops.php'],
        'product_categories' => ['Product Categories', 'fa-solid fa-tags',             'product_categories.php'],
        'products'           => ['Products',           'fa-solid fa-boxes-stacked',    'products.php'],
        'news'               => ['News',               'fa-solid fa-bullhorn',         'news.php'],
        'ad_slides'          => ['Home Slider',        'fa-solid fa-images',           'ad_slides.php'],
        'orders'             => ['Orders',             'fa-solid fa-receipt',          'orders.php'],
        'manual_orders'      => ['Manual Orders',      'fa-solid fa-pen-to-square',    'manual_orders.php'],
        'posts'              => ['Community Posts',    'fa-solid fa-comments',         'posts.php'],
        'staff'              => ['Staff',              'fa-solid fa-people-carry-box', 'staff.php'],
        'users'              => ['Users',              'fa-solid fa-users',            'users.php'],
        'rides'              => ['Ride Requests',      'fa-solid fa-motorcycle',       'rides.php'],
        'available_rides'    => ['Available Rides',    'fa-solid fa-calendar-days',    'available_rides.php'],
        'distance_pricing'   => ['Ride Pricing',       'fa-solid fa-route',            'distance_pricing.php'],
        'reports'            => ['Reports',            'fa-solid fa-chart-pie',        'reports.php'],
    ];
}
