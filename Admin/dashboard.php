<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_admin('dashboard');
$db = admin_db();

function count_of($db, $table, $where = '1=1') {
    if (!$db) return 0;
    $r = $db->query("SELECT COUNT(*) c FROM `$table` WHERE $where");
    if ($r && $row = $r->fetch_assoc()) return (int)$row['c'];
    return 0;
}

$stats = [
    ['Products',        count_of($db, 'city_products', 'is_active=1'),     'fa-solid fa-boxes-stacked', 'linear-gradient(135deg,#4f46e5,#7c3aed)'],
    ['Categories',      count_of($db, 'cty_category',  'is_active=1'),     'fa-solid fa-shapes',        'linear-gradient(135deg,#0ea5e9,#06b6d4)'],
    ['Shops',           count_of($db, 'City_Info',     'is_active=1'),     'fa-solid fa-store',         'linear-gradient(135deg,#f59e0b,#f97316)'],
    ['Orders',          count_of($db, 'city_order_master'),                'fa-solid fa-receipt',       'linear-gradient(135deg,#ef4444,#f87171)'],
    ['Pending Orders',  count_of($db, 'city_order_master', "delivery_status='Pending'"), 'fa-solid fa-clock', 'linear-gradient(135deg,#eab308,#fbbf24)'],
    ['Ride Requests',   count_of($db, 'city_ride_request'),                'fa-solid fa-motorcycle',    'linear-gradient(135deg,#10b981,#34d399)'],
    ['Posts',           count_of($db, 'posts','is_active=1'),              'fa-solid fa-comments',      'linear-gradient(135deg,#ec4899,#f472b6)'],
    ['Staff',           count_of($db, 'city_staff', 'is_active=1'),        'fa-solid fa-people-carry-box','linear-gradient(135deg,#6366f1,#a855f7)'],
];

// Recent orders
$recent = [];
if ($db) {
    $r = $db->query("SELECT id, customer_name, customer_phone_no, delivery_status, Total_Price, order_date FROM city_order_master ORDER BY id DESC LIMIT 8");
    if ($r) while ($row = $r->fetch_assoc()) $recent[] = $row;
}

$page_slug  = 'dashboard';
$page_title = 'Dashboard';
include __DIR__ . '/includes/layout_header.php';
?>
<div class="page-title">
  <div>
    <h2>Welcome, <?= e($_SESSION['admin_name']) ?></h2>
    <div class="sub">Here is what is happening in <?= e($_SESSION['admin_city_name']) ?> today.</div>
  </div>
</div>

<div class="stats-grid">
  <?php foreach ($stats as [$lbl,$val,$icon,$bg]): ?>
    <div class="stat-card">
      <div class="icon" style="background:<?= e($bg) ?>"><i class="<?= e($icon) ?>"></i></div>
      <div>
        <div class="val"><?= number_format($val) ?></div>
        <div class="lbl"><?= e($lbl) ?></div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="card">
  <h3><i class="fa-solid fa-receipt"></i> Recent Orders</h3>
  <?php if (!$recent): ?>
    <div class="empty-state"><i class="fa-solid fa-receipt"></i><div>No orders yet.</div></div>
  <?php else: ?>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>#</th><th>Customer</th><th>Phone</th><th>Status</th><th>Total</th><th>When</th></tr></thead>
      <tbody>
        <?php foreach ($recent as $o): ?>
          <tr>
            <td><b>#<?= (int)$o['id'] ?></b></td>
            <td><?= e($o['customer_name']) ?></td>
            <td><?= e($o['customer_phone_no']) ?></td>
            <td><span class="badge <?= $o['delivery_status']==='Delivered'?'on':($o['delivery_status']==='Cancelled'?'off':'warn') ?>"><?= e($o['delivery_status']) ?></span></td>
            <td>৳<?= number_format((float)$o['Total_Price'],2) ?></td>
            <td><?= e(time_ago($o['order_date'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/layout_footer.php'; ?>
