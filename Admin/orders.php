<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('orders');
$db = admin_db();

// Status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && can('orders','edit')) {
    $oid = (int)($_POST['id'] ?? 0);
    $s   = $_POST['delivery_status'] ?? 'Pending';
    $staff = (int)($_POST['assigned_to'] ?? 0) ?: null;
    $stmt = $db->prepare("UPDATE city_order_master SET delivery_status=?, assigned_to=? WHERE id=?");
    $stmt->bind_param('sii', $s, $staff, $oid);
    $stmt->execute();
    flash_set('success', 'Order #'.$oid.' updated.');
    header('Location: orders.php'); exit;
}

// Filter
$filter = $_GET['status'] ?? '';
$type   = $_GET['type'] ?? 'Shop';
$q      = trim($_GET['q'] ?? '');
$where = "order_type = '" . $db->real_escape_string($type) . "'";
if ($filter) $where .= " AND delivery_status='" . $db->real_escape_string($filter) . "'";
if ($q !== '') { $qe=$db->real_escape_string($q); $where .= " AND (customer_name LIKE '%$qe%' OR customer_phone_no LIKE '%$qe%' OR id=$qe+0)"; }

$rows = [];
$r = $db->query("SELECT * FROM city_order_master WHERE $where ORDER BY id DESC LIMIT 500");
if ($r) while ($row = $r->fetch_assoc()) $rows[] = $row;

// Staff for assignment
$staff = [];
$r = $db->query("SELECT id, name FROM city_staff WHERE type='Delivery' AND is_active=1");
if ($r) while ($row = $r->fetch_assoc()) $staff[] = $row;

// View detail
$detail = null; $items = [];
if (!empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    $r = $db->query("SELECT * FROM city_order_master WHERE id=$id");
    if ($r) $detail = $r->fetch_assoc();
    $r = $db->query("SELECT * FROM city_order_details WHERE order_id=$id");
    if ($r) while ($row = $r->fetch_assoc()) $items[] = $row;
}

$page_slug='orders'; $page_title=($type==='Manual'?'Manual ':'').'Orders';
include __DIR__.'/includes/layout_header.php';
?>
<?php if ($detail): ?>
  <div class="card">
    <a href="orders.php?type=<?= e($type) ?>" class="btn secondary"><i class="fa-solid fa-arrow-left"></i> Back</a>
    <h3 class="mt-2">Order #<?= (int)$detail['id'] ?></h3>
    <div class="form-grid">
      <div><b>Customer:</b> <?= e($detail['customer_name']) ?></div>
      <div><b>Phone:</b> <?= e($detail['customer_phone_no']) ?></div>
      <div><b>Address:</b> <?= e($detail['Delivery_Address']) ?></div>
      <div><b>Date:</b> <?= e($detail['order_date']) ?></div>
      <div><b>Payment:</b> <?= e($detail['payment_status']) ?></div>
      <div><b>Total:</b> ৳<?= number_format((float)$detail['Total_Price'],2) ?></div>
    </div>
    <h5 class="mt-3">Items</h5>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>#</th><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
      <tbody><?php foreach ($items as $it): ?>
        <tr><td>#<?= (int)$it['id'] ?></td><td><?= e($it['product_details']) ?></td><td><?= (int)$it['Quantity'] ?></td><td>৳<?= number_format((float)$it['Price'],2) ?></td><td>৳<?= number_format((float)$it['Total_Price'],2) ?></td></tr>
      <?php endforeach; ?></tbody>
    </table></div>
    <?php if (can('orders','edit')): ?>
    <form method="post" class="mt-3">
      <input type="hidden" name="id" value="<?= (int)$detail['id'] ?>">
      <div class="form-grid">
        <div class="field"><label>Status</label>
          <select name="delivery_status">
            <?php foreach (['Pending','Processing','Delivered','Cancelled'] as $s): ?>
              <option <?= $detail['delivery_status']===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select></div>
        <div class="field"><label>Assign To</label>
          <select name="assigned_to">
            <option value="0">-- Unassigned --</option>
            <?php foreach ($staff as $s): ?><option value="<?= (int)$s['id'] ?>" <?= $detail['assigned_to']==$s['id']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?>
          </select></div>
      </div>
      <button class="btn mt-3"><i class="fa-solid fa-save"></i> Update</button>
    </form>
    <?php endif; ?>
  </div>
<?php else: ?>
  <form class="search-row" method="get">
    <div class="sb"><i class="fa-solid fa-magnifying-glass"></i><input name="q" value="<?= e($q) ?>" placeholder="Search name/phone/ID..."></div>
    <select name="type" onchange="this.form.submit()">
      <option <?= $type==='Shop'?'selected':'' ?> value="Shop">Shop Orders</option>
      <option <?= $type==='Manual'?'selected':'' ?> value="Manual">Manual Orders</option>
    </select>
    <select name="status" onchange="this.form.submit()">
      <option value="">All Status</option>
      <?php foreach (['Pending','Processing','Delivered','Cancelled'] as $s): ?>
        <option <?= $filter===$s?'selected':'' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn secondary"><i class="fa-solid fa-filter"></i> Filter</button>
  </form>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>#</th><th>Customer</th><th>Phone</th><th>Status</th><th>Total</th><th>Date</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><b><?= e($row['customer_name']) ?></b></td>
          <td><?= e($row['customer_phone_no']) ?></td>
          <td><span class="badge <?= $row['delivery_status']==='Delivered'?'on':($row['delivery_status']==='Cancelled'?'off':'warn') ?>"><?= e($row['delivery_status']) ?></span></td>
          <td>৳<?= number_format((float)$row['Total_Price'],2) ?></td>
          <td><?= e($row['order_date']) ?></td>
          <td><a href="orders.php?id=<?= (int)$row['id'] ?>&type=<?= e($type) ?>" class="btn sm secondary"><i class="fa-solid fa-eye"></i> View</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="7" class="empty-state"><i class="fa-solid fa-receipt"></i><div>No orders found.</div></td></tr><?php endif; ?>
    </tbody></table></div>
<?php endif; ?>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
