<?php
/**
 * CityCareHub root connection.php
 *
 * Drop-in replacement for the BCC connection.php. BCC pages do
 * `include 'connection.php';` at the top. This bootstraps the session,
 * auto-detects the active city (from ?city=slug, session, or cookie),
 * and exposes the usual globals that BCC expects:
 *
 *   $master          - mysqli to master DB (users, cities, roles)
 *   $master_conn     - alias of $master (some BCC pages used this name)
 *   $conn            - mysqli to the currently-active city DB
 *   $basic           - associative array from that city's basic_info
 *   $userLoggedIn    - bool, true when a user session is active
 *
 * Pages that must not be reachable without picking a city will be
 * redirected to the city selector (index.php) automatically.
 */
require_once __DIR__ . '/includes/config.php';       // session + consts + helpers
require_once __DIR__ . '/includes/connection.php';   // $master + $conn (dynamic)
require_once __DIR__ . '/includes/auth.php';         // user session helpers
require_once __DIR__ . '/includes/site.php';         // basic_info(), pimg(), city_required()

// BCC alias
$master_conn  = $master;

// Only guard-redirect on pages that need a city. Pages that legitimately run
// without a selected city (register.php city onboarding, logout.php, pure
// API endpoints) bypass this by setting $SKIP_CITY_GUARD = true before the include.
if (empty($SKIP_CITY_GUARD)) city_required();

$basic        = basic_info();
$userLoggedIn = user_is_logged_in();
