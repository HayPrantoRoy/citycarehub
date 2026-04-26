<?php
/**
 * CityCareHub - Global Configuration
 */

// Error reporting (development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Dhaka');

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Master database name
define('MASTER_DB', 'citycare_master');

// Per-city database prefix ( citycare_city{id} )
define('CITY_DB_PREFIX', 'citycare_city');

// Site
define('APP_NAME', 'CityCareHub');
define('APP_TAGLINE', 'Smart City Services at Your Fingertips');

// Brand colors (default - can be overridden per city)
define('BRAND_PRIMARY', '#e91e63');
define('BRAND_SECONDARY', '#f06292');

// URL helpers (base URL auto-detected)
function base_url($path = '') {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    // If we're inside Admin/, go up one level
    if (preg_match('#/Admin(/|$)#', $script)) {
        $script = preg_replace('#/Admin.*$#', '', $script);
    }
    $base = rtrim($scheme . '://' . $host . $script, '/');
    return $base . ($path ? '/' . ltrim($path, '/') : '');
}

/**
 * City-aware URL helper. Every internal link should go through this so the
 * active city slug is preserved across navigation.
 *
 * Output shape (NO fragment):
 *     page.php
 *     page.php?city=<slug>
 *     page.php?city=<slug>&extra=1
 *
 * @param string $page       e.g. 'post.php' or 'order.php?category_id=3'
 * @param string $extra_qs   extra query string, with or without leading '?'/'&'
 * @param string|null $city  override slug (defaults to active session/cookie city)
 */
function city_url($page, $extra_qs = '', $city = null) {
    $slug = $city ?? ($_SESSION['city_slug'] ?? ($_COOKIE['city_slug'] ?? ''));
    // Split any existing query on $page
    $hasQ = strpos($page, '?') !== false;
    $qs = [];
    if ($slug) $qs[] = 'city=' . rawurlencode($slug);
    $extra_qs = ltrim((string)$extra_qs, '?&');
    if ($extra_qs !== '') $qs[] = $extra_qs;
    if (!$qs) return $page;
    return $page . ($hasQ ? '&' : '?') . implode('&', $qs);
}

// Escape helper
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// Slug helper
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return $text ?: 'city';
}

// Flash message helpers
function flash_set($type, $message) {
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}
function flash_get() {
    $flash = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $flash;
}

// Time ago helper
function time_ago($datetime) {
    $ts = is_numeric($datetime) ? (int)$datetime : strtotime($datetime);
    $diff = time() - $ts;
    if ($diff < 60) return $diff . 's ago';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 2592000) return floor($diff / 86400) . 'd ago';
    if ($diff < 31536000) return floor($diff / 2592000) . 'mo ago';
    return floor($diff / 31536000) . 'y ago';
}
