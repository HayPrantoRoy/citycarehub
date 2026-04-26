<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('rides');
$db = admin_db();

if ($_SERVER['REQUEST_METHOD']==='POST' && can('rides','edit')) {
    $id = (int)$_POST['id'];
    $s  = $_POST['status'] ?? 'Pending';
    $staff = (int)($_POST['staff_id'] ?? 0) ?: null;
    $stmt = $db->prepare("UPDATE city_ride_request SET status=?, staff_id=? WHERE id=?");
    $stmt->bind_param('sii',$s,$staff,$id); $stmt->execute();
    flash_set('success','Ride updated.');
    header('Location: rides.php'); exit;
}

$filter = $_GET['status'] ?? '';
$where = '1=1';
if ($filter) $where .= " AND status='" . $db->real_escape_string($filter) . "'";

// Staff rider only sees their assigned
if ($_SESSION['admin_type'] === 'staff_rider') {
    $sid = (int)$_SESSION['admin_id'];
    $where .= " AND (status='Pending' OR staff_id=$sid)";
}

$rows=[];
$r = $db->query("SELECT cr.*, d.location_en FROM city_ride_request cr
                 LEFT JOIN distance_based_pricing d ON d.id=cr.locationid
                 WHERE $where ORDER BY cr.id DESC LIMIT 500");
if ($r) while ($row=$r->fetch_assoc()) $rows[]=$row;

$staff=[];
$r=$db->query("SELECT id,name FROM city_staff WHERE type='Rider' AND is_active=1");
if ($r) while ($row=$r->fetch_assoc()) $staff[]=$row;

$page_slug='rides'; $page_title='Ride Requests';
include __DIR__.'/includes/layout_header.php';
?>
<form class="search-row" method="get">
  <select name="status" onchange="this.form.submit()">
    <option value="">All Status</option>
    <?php foreach (['Pending','Accepted','Completed','Cancelled'] as $s): ?>
      <option <?= $filter===$s?'selected':'' ?>><?= $s ?></option>
    <?php endforeach; ?>
  </select>
</form>

<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>#</th><th>User</th><th>Phone</th><th>Destination</th><th>Type</th><th>Price</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($rows as $row): ?>
      <tr>
        <td>#<?= (int)$row['id'] ?></td>
        <td><b><?= e($row['userName']) ?></b></td>
        <td><?= e($row['userPhone']) ?></td>
        <td><?= e($row['location_en']) ?></td>
        <td><?= e($row['ride_type']) ?></td>
        <td>৳<?= number_format((float)$row['price'],2) ?></td>
        <td><?= e($row['ride_date_time']) ?></td>
        <td><span class="badge <?= $row['status']==='Completed'?'on':($row['status']==='Cancelled'?'off':'warn') ?>"><?= e($row['status']) ?></span></td>
        <td class="row-actions">
          <?php if (can('rides','edit')): ?>
          <form method="post" style="display:flex;gap:4px;">
            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
            <select name="status" style="padding:4px;">
              <?php foreach (['Pending','Accepted','Completed','Cancelled'] as $s): ?>
                <option <?= $row['status']===$s?'selected':'' ?>><?= $s ?></option>
              <?php endforeach; ?>
            </select>
            <select name="staff_id" style="padding:4px;max-width:120px;">
              <option value="0">Unassigned</option>
              <?php foreach ($staff as $s): ?>
                <option value="<?= (int)$s['id'] ?>" <?= $row['staff_id']==$s['id']?'selected':'' ?>><?= e($s['name']) ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn sm"><i class="fa-solid fa-save"></i></button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="9" class="empty-state"><i class="fa-solid fa-motorcycle"></i><div>No ride requests.</div></td></tr><?php endif; ?>
  </tbody></table></div>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
