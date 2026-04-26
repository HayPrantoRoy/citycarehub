<?php
// Just a type=Manual shortcut to orders.php
require_once __DIR__ . '/includes/admin_auth.php';
require_admin('manual_orders');
$_GET['type'] = 'Manual';
require __DIR__ . '/orders.php';
