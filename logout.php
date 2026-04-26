<?php
/**
 * Logs the citizen out. Does NOT clear the selected city so they return
 * to the same city home after logging out.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

clear_user_session();

// Extra safety - clear legacy BCC cookies if they still exist.
$past = time() - (2 * 365 * 24 * 60 * 60);
foreach (['user_id','user_name','user_image','user_address','user_phone','user_email','is_user_active'] as $k) {
    setcookie($k, '', $past, '/');
}

$back = 'index.php';
if (!empty($_SESSION['city_slug'])) $back = 'city.php?city=' . rawurlencode($_SESSION['city_slug']);
header('Location: ' . $back);
exit;
