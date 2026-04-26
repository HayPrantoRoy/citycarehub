<?php
/**
 * CityCareHub - Dynamic Database Connections
 * - $master : connection to citycare_master (always available if DB exists)
 * - $conn   : connection to the currently selected city DB (if any)
 *
 * Selection priority for the city DB:
 *   1. $_SESSION['city_db']            (set after admin/staff login OR city selection)
 *   2. $_GET['city_id']                (explicit param)
 *   3. $_COOKIE['userLocationId']      (from homepage city picker)
 */
require_once __DIR__ . '/config.php';

function db_connect($dbname = null) {
    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, $dbname ?: '');
    if ($conn->connect_error) {
        return null;
    }
    $conn->set_charset(DB_CHARSET);
    return $conn;
}

// Master connection (may be null if DB not yet installed)
$master = db_connect(MASTER_DB);

/**
 * Resolve the active city's database name by id.
 */
function resolve_city_db($city_id) {
    global $master;
    if (!$master || !$city_id) return null;
    $city_id = (int)$city_id;
    $res = $master->query("SELECT id, city_name, city_slug, db_name FROM cities WHERE id = $city_id AND is_active = 1 LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        return $row;
    }
    return null;
}

function resolve_city_db_by_slug($slug) {
    global $master;
    if (!$master || !$slug) return null;
    $slug = $master->real_escape_string($slug);
    $res = $master->query("SELECT id, city_name, city_slug, db_name FROM cities WHERE city_slug = '$slug' AND is_active = 1 LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        return $row;
    }
    return null;
}

// Determine active city.
//
// Resolution order (most specific first):
//   1. ?city=<slug>        - explicit URL override, ALWAYS wins. Lets a user
//                            jump between cities just by changing the query.
//   2. ?city_id=<n>        - numeric override (legacy / admin).
//   3. $_SESSION['city_id']- current session memory.
//   4. $_COOKIE['city_slug']       - cookie set by the city switcher.
//   5. $_COOKIE['userLocationId']  - legacy BCC cookie from the homepage picker.
$active_city = null;
if (!empty($_GET['city'])) {
    $active_city = resolve_city_db_by_slug($_GET['city']);
} elseif (!empty($_GET['city_id'])) {
    $active_city = resolve_city_db($_GET['city_id']);
} elseif (!empty($_SESSION['city_id'])) {
    $active_city = resolve_city_db($_SESSION['city_id']);
} elseif (!empty($_COOKIE['city_slug'])) {
    $active_city = resolve_city_db_by_slug($_COOKIE['city_slug']);
} elseif (!empty($_COOKIE['userLocationId'])) {
    $active_city = resolve_city_db((int)$_COOKIE['userLocationId']);
}

// City DB connection (lazy - only if we have an active city)
$conn = null;
if ($active_city) {
    $conn = db_connect($active_city['db_name']);
    if ($conn) {
        $_SESSION['city_id']   = (int)$active_city['id'];
        $_SESSION['city_name'] = $active_city['city_name'];
        $_SESSION['city_slug'] = $active_city['city_slug'];
        $_SESSION['city_db']   = $active_city['db_name'];

        // Run idempotent schema upgrades once per PHP session. This keeps
        // older per-city DBs aligned with new columns without any manual
        // migration step.
        $migKey = 'city_migrated_' . $active_city['db_name'];
        if (empty($_SESSION[$migKey])) {
            require_once __DIR__ . '/city_bootstrap.php';
            migrate_city_db($conn);
            $_SESSION[$migKey] = 1;
        }
    }
}

/**
 * Helper to (re)connect to a city DB by name - used by Admin login.
 */
function connect_city_db($db_name) {
    return db_connect($db_name);
}
