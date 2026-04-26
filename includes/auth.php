<?php
/**
 * CityCareHub - Authentication helpers (for citizens / site users).
 *
 * Citizens ("citycare_users") live in each city's OWN database, exactly like
 * the original BCC system. A session is scoped to a specific city_slug so
 * switching cities logs the user out of that city's scope automatically.
 *
 * Admin/staff auth lives in Admin/includes/admin_auth.php.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/connection.php';

function user_is_logged_in() {
    // Only count as logged in if the session's city matches the active city.
    if (empty($_SESSION['user_id'])) return false;
    $sessCity = $_SESSION['user_city_slug'] ?? '';
    $nowCity  = $_SESSION['city_slug']      ?? '';
    if ($sessCity && $nowCity && $sessCity !== $nowCity) return false;
    return true;
}

function require_user($redirect_to = null) {
    if (!user_is_logged_in()) {
        $redirect_to = $redirect_to ?: 'login.php';
        header('Location: ' . $redirect_to);
        exit;
    }
}

/**
 * Restore session from long-lived cookie if session is empty.
 * Users are stored in the CURRENT city's DB ($conn). If cookie belongs to a
 * different city, we don't restore (user will see "login" in this city).
 */
function restore_user_from_cookie() {
    if (!empty($_SESSION['user_id'])) return;
    if (empty($_COOKIE['user_id']) || empty($_COOKIE['user_phone'])) return;
    global $conn;
    if (!$conn) return;

    // If cookie carried a city_slug, it must match the active city.
    $cookieCity = $_COOKIE['user_city_slug'] ?? '';
    $nowCity    = $_SESSION['city_slug']     ?? '';
    if ($cookieCity && $nowCity && $cookieCity !== $nowCity) return;

    $id    = (int)$_COOKIE['user_id'];
    $phone = $conn->real_escape_string($_COOKIE['user_phone']);
    $res = $conn->query("SELECT * FROM citycare_users WHERE id = $id AND phone = '$phone' LIMIT 1");
    if ($res && $u = $res->fetch_assoc()) {
        set_user_session($u);
    }
}

function set_user_session(array $u) {
    $_SESSION['user_id']         = (int)$u['id'];
    $_SESSION['user_name']       = $u['full_name'] ?? '';
    $_SESSION['user_phone']      = $u['phone']     ?? '';
    $_SESSION['user_email']      = $u['email']     ?? '';
    $_SESSION['user_address']    = $u['address']   ?? '';
    $_SESSION['user_image']      = !empty($u['image']) ? $u['image'] : 'img/blank_user.png';
    $_SESSION['is_user_active']  = (int)($u['is_user_active'] ?? 1);
    $_SESSION['user_city_slug']  = $_SESSION['city_slug'] ?? '';

    $exp = time() + 60 * 60 * 24 * 365 * 2; // 2 years
    foreach (['user_id','user_name','user_phone','user_email','user_address','user_image','is_user_active','user_city_slug'] as $k) {
        setcookie($k, (string)($_SESSION[$k] ?? ''), $exp, '/');
    }
}

function clear_user_session() {
    foreach (['user_id','user_name','user_phone','user_email','user_address','user_image','is_user_active','user_city_slug'] as $k) {
        setcookie($k, '', time() - 3600, '/');
        unset($_SESSION[$k]);
    }
}

// Auto-restore on every include
restore_user_from_cookie();
