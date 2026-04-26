<?php
/**
 * Citizen-facing site helpers.
 * Include on every public page AFTER connection.php + auth.php.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth.php';

/**
 * Redirect to the city selector if no city is active for this request.
 */
function city_required() {
    global $conn;
    if (!$conn) { header('Location: index.php'); exit; }
}

/**
 * Fetch the active city's basic_info row as an array (cached per request).
 * Returns an array with safe defaults if no row exists.
 */
function basic_info() {
    global $conn;
    static $cache = null;
    if ($cache !== null) return $cache;
    $cache = [
        'id'                    => 0,
        'city_name'             => $_SESSION['city_name'] ?? 'City Care',
        'city_name_bn'          => '',
        'owner_name'            => '',
        'mobile'                => '',
        'email'                 => '',
        'address'               => '',
        'logo'                  => '',
        'cover_image'           => '',
        'lat'                   => '',
        'lng'                   => '',
        'theme_color'           => '#e91e63',
        'description'           => '',
        'hotline_number'        => '',
        'fire_number'           => '999',
        'police_number'         => '999',
        'ambulance_category_id' => 0,
        'play_store_link'       => '',
    ];
    if (!$conn) return $cache;
    $r = $conn->query("SELECT * FROM basic_info LIMIT 1");
    if ($r && $row = $r->fetch_assoc()) $cache = array_merge($cache, $row);
    return $cache;
}

/**
 * Build a public URL to a stored image that may live in uploads/<subdir>/ or legacy /img/.
 *   $filename  raw value from DB (usually bare filename)
 *   $subdir    where it was uploaded (e.g. "categories", "shops", "products", "posts", "users")
 *   $default   fallback filename in img/ if nothing else works (e.g. "NoImage.jpg")
 */
function pimg($filename, $subdir = '', $default = 'NoImage.jpg') {
    if (!$filename) return 'img/' . $default;
    if (strpos($filename, 'http') === 0) return $filename;
    if (strpos($filename, 'uploads/') === 0) return $filename;
    if (strpos($filename, 'img/') === 0)     return $filename;
    if (strpos($filename, '/') !== false)    return ltrim($filename, '/');

    $root = __DIR__ . '/..';
    if (file_exists($root . '/uploads/' . $filename))  return 'uploads/' . $filename;
    if ($subdir !== '' && file_exists($root . '/uploads/' . trim($subdir, '/') . '/' . $filename))
        return 'uploads/' . trim($subdir, '/') . '/' . $filename;
    if (file_exists($root . '/img/' . $filename))       return 'img/' . $filename;
    return 'uploads/' . $filename;
}

/**
 * Current-city-aware link helper (delegates to city_url). Emits
 *     page.php?city=<slug>[&extra_qs]
 * with NO URL fragment. Kept for backwards compatibility with pages that
 * already call clink().
 */
function clink($page, $extra_qs = '') {
    return city_url($page, $extra_qs);
}

/** Avatar URL for an arbitrary user row / session ($_SESSION['user_image'] may be a path). */
function avatar_url($raw) {
    if (!$raw) return 'img/blank_user.png';
    if (strpos($raw, 'http') === 0) return $raw;
    if (strpos($raw, 'uploads/') === 0 || strpos($raw, 'img/') === 0) return $raw;
    if (strpos($raw, '/') !== false) return ltrim($raw, '/');
    $root = __DIR__ . '/..';
    if (file_exists($root . '/uploads/users/' . $raw))  return 'uploads/users/' . $raw;
    if (file_exists($root . '/img/' . $raw))            return 'img/' . $raw;
    return 'img/blank_user.png';
}
