<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('reports');
$db = admin_db();

$tab = $_GET['tab'] ?? 'overview';
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to']   ?? date('Y-m-d');
$fe = $db->real_escape_string($from);
$te = $db->real_escape_string($to);

function one($db, $sql) { $r=$db->query($sql); if ($r && $row=$r->fetch_assoc()) return $row; return []; }

$page_slug='reports'; $page_title='Reports';
include __DIR__.'/includes/layout_header.php';
?>
<div class="card">
  <form class="search-row" method="get" style="margin-bottom:0;">
    <input type="hidden" name="tab" value="<?= e($tab) ?>">
    <label>From <input name="from" type="date" value="<?= e($from) ?>"></label>
    <label>To <input name="to" type="date" value="<?= e($to) ?>"></label>
    <button class="btn"><i class="fa-solid fa-filter"></i> Apply</button>
  </form>
</div>

<div class="search-row" style="gap:4px;">
  <?php foreach (['overview'=>'Overview','orders'=>'Orders','products'=>'Top Products','categories'=>'Top Categories','rides'=>'Rides','posts'=>'Posts','users'=>'Users'] as $k=>$v): ?>
    <a href="?tab=<?= $k ?>&from=<?= e($from) ?>&to=<?= e($to) ?>" class="btn sm <?= $tab===$k?'':'secondary' ?>"><?= $v ?></a>
  <?php endforeach; ?>
</div>

<?php if ($tab==='overview'): ?>
  <?php
    $o = one($db, "SELECT COUNT(*) cnt, COALESCE(SUM(Total_Price),0) sum FROM city_order_master WHERE order_date BETWEEN '$fe 00:00:00' AND '$te 23:59:59'");
    $d = one($db, "SELECT COUNT(*) cnt FROM city_order_master WHERE delivery_status='Delivered' AND order_date BETWEEN '$fe 00:00:00' AND '$te 23:59:59'");
    $r = one($db, "SELECT COUNT(*) cnt FROM city_ride_request WHERE created_at BETWEEN '$fe 00:00:00' AND '$te 23:59:59'");
    $p = one($db, "SELECT COUNT(*) cnt FROM posts WHERE post_date BETWEEN '$fe 00:00:00' AND '$te 23:59:59'");
  ?>
  <div class="stats-grid">
    <div class="stat-card"><div class="icon" style="background:linear-gradient(135deg,#ef4444,#f87171)"><i class="fa-solid fa-receipt"></i></div><div><div class="val"><?= (int)$o['cnt'] ?></div><div class="lbl">Total Orders</div></div></div>
    <div class="stat-card"><div class="icon" style="background:linear-gradient(135deg,#10b981,#34d399)"><i class="fa-solid fa-money-bill-trend-up"></i></div><div><div class="val">৳<?= number_format((float)$o['sum'],0) ?></div><div class="lbl">Revenue</div></div></div>
    <div class="stat-card"><div class="icon" style="background:linear-gradient(135deg,#3b82f6,#60a5fa)"><i class="fa-solid fa-truck-fast"></i></div><div><div class="val"><?= (int)$d['cnt'] ?></div><div class="lbl">Delivered</div></div></div>
    <div class="stat-card"><div class="icon" style="background:linear-gradient(135deg,#f59e0b,#fbbf24)"><i class="fa-solid fa-motorcycle"></i></div><div><div class="val"><?= (int)$r['cnt'] ?></div><div class="lbl">Rides</div></div></div>
    <div class="stat-card"><div class="icon" style="background:linear-gradient(135deg,#ec4899,#f472b6)"><i class="fa-solid fa-comments"></i></div><div><div class="val"><?= (int)$p['cnt'] ?></div><div class="lbl">Posts</div></div></div>
  </div>

<?php elseif ($tab==='orders'): ?>
  <div class="card"><h3>Orders by Status</h3>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Status</th><th>Count</th><th>Total</th></tr></thead><tbody>
      <?php
        $r=$db->query("SELECT delivery_status, COUNT(*) cnt, COALESCE(SUM(Total_Price),0) sum FROM city_order_master WHERE order_date BETWEEN '$fe 00:00:00' AND '$te 23:59:59' GROUP BY delivery_status");
        if ($r) while ($row=$r->fetch_assoc()) echo '<tr><td>'.e($row['delivery_status']).'</td><td>'.(int)$row['cnt'].'</td><td>৳'.number_format((float)$row['sum'],2).'</td></tr>';
      ?>
    </tbody></table></div>
  </div>
  <div class="card"><h3>Daily Orders</h3>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Date</th><th>Orders</th><th>Revenue</th></tr></thead><tbody>
      <?php
        $r=$db->query("SELECT DATE(order_date) d, COUNT(*) cnt, COALESCE(SUM(Total_Price),0) sum FROM city_order_master WHERE order_date BETWEEN '$fe 00:00:00' AND '$te 23:59:59' GROUP BY DATE(order_date) ORDER BY d DESC");
        if ($r) while ($row=$r->fetch_assoc()) echo '<tr><td>'.e($row['d']).'</td><td>'.(int)$row['cnt'].'</td><td>৳'.number_format((float)$row['sum'],2).'</td></tr>';
      ?>
    </tbody></table></div>
  </div>

<?php elseif ($tab==='products'): ?>
  <div class="card"><h3>Top Products (by quantity sold)</h3>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Product</th><th>Qty Sold</th><th>Revenue</th></tr></thead><tbody>
      <?php
        $r=$db->query("SELECT od.product_details, SUM(od.Quantity) q, SUM(od.Total_Price) t FROM city_order_details od JOIN city_order_master om ON om.id=od.order_id WHERE om.order_date BETWEEN '$fe 00:00:00' AND '$te 23:59:59' AND od.Quantity>0 GROUP BY od.product_details ORDER BY q DESC LIMIT 30");
        if ($r) while ($row=$r->fetch_assoc()) echo '<tr><td>'.e($row['product_details']).'</td><td>'.(int)$row['q'].'</td><td>৳'.number_format((float)$row['t'],2).'</td></tr>';
      ?>
    </tbody></table></div>
  </div>

<?php elseif ($tab==='categories'): ?>
  <div class="card"><h3>Top Categories (by views)</h3>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Category</th><th>Views</th></tr></thead><tbody>
      <?php
        $r=$db->query("SELECT name, view_count FROM cty_category ORDER BY view_count DESC LIMIT 30");
        if ($r) while ($row=$r->fetch_assoc()) echo '<tr><td>'.e($row['name']).'</td><td>'.(int)$row['view_count'].'</td></tr>';
      ?>
    </tbody></table></div>
  </div>

<?php elseif ($tab==='rides'): ?>
  <div class="card"><h3>Rides by Status</h3>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Status</th><th>Count</th><th>Revenue</th></tr></thead><tbody>
      <?php
        $r=$db->query("SELECT status, COUNT(*) cnt, COALESCE(SUM(price),0) sum FROM city_ride_request WHERE created_at BETWEEN '$fe 00:00:00' AND '$te 23:59:59' GROUP BY status");
        if ($r) while ($row=$r->fetch_assoc()) echo '<tr><td>'.e($row['status']).'</td><td>'.(int)$row['cnt'].'</td><td>৳'.number_format((float)$row['sum'],2).'</td></tr>';
      ?>
    </tbody></table></div>
  </div>
  <div class="card"><h3>Top Destinations</h3>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Destination</th><th>Rides</th></tr></thead><tbody>
      <?php
        $r=$db->query("SELECT d.location_en, COUNT(*) cnt FROM city_ride_request cr JOIN distance_based_pricing d ON d.id=cr.locationid WHERE cr.created_at BETWEEN '$fe 00:00:00' AND '$te 23:59:59' GROUP BY d.location_en ORDER BY cnt DESC LIMIT 20");
        if ($r) while ($row=$r->fetch_assoc()) echo '<tr><td>'.e($row['location_en']).'</td><td>'.(int)$row['cnt'].'</td></tr>';
      ?>
    </tbody></table></div>
  </div>

<?php elseif ($tab==='posts'): ?>
  <div class="card"><h3>Most Engaging Posts</h3>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>#</th><th>User</th><th>Preview</th><th>Reactions</th><th>Comments</th></tr></thead><tbody>
      <?php
        $r=$db->query("SELECT p.id, p.user_name, SUBSTRING(p.post_text,1,60) preview, v.reaction_count, v.comment_count FROM posts p LEFT JOIN reaction_comment_count_vw v ON v.post_id=p.id WHERE p.post_date BETWEEN '$fe 00:00:00' AND '$te 23:59:59' ORDER BY (COALESCE(v.reaction_count,0)+COALESCE(v.comment_count,0)) DESC LIMIT 30");
        if ($r) while ($row=$r->fetch_assoc()) echo '<tr><td>#'.(int)$row['id'].'</td><td>'.e($row['user_name']).'</td><td>'.e($row['preview']).'</td><td>'.(int)$row['reaction_count'].'</td><td>'.(int)$row['comment_count'].'</td></tr>';
      ?>
    </tbody></table></div>
  </div>

<?php elseif ($tab==='users'): ?>
  <?php global $master; $cid=(int)$_SESSION['admin_city_id']; ?>
  <div class="card"><h3>User Growth</h3>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Date</th><th>New Users</th></tr></thead><tbody>
      <?php
        $r=$master->query("SELECT DATE(created_at) d, COUNT(*) cnt FROM citycare_users WHERE home_city_id=$cid AND created_at BETWEEN '$fe 00:00:00' AND '$te 23:59:59' GROUP BY DATE(created_at) ORDER BY d DESC");
        if ($r) while ($row=$r->fetch_assoc()) echo '<tr><td>'.e($row['d']).'</td><td>'.(int)$row['cnt'].'</td></tr>';
      ?>
    </tbody></table></div>
  </div>
<?php endif; ?>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
