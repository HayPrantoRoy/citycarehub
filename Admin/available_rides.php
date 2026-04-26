<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('available_rides');
$db = admin_db();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);
$is_rider = $_SESSION['admin_type'] === 'staff_rider';
$rider_id = $is_rider ? (int)$_SESSION['admin_id'] : 0;

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $op = $_POST['op'] ?? '';
    $staff_id = $is_rider ? $rider_id : (int)($_POST['staff_id'] ?? 0);
    $from = $_POST['from_location'] ?? '';
    $to   = $_POST['to_location']   ?? '';
    $type = $_POST['ride_type']     ?? 'Bike';
    $price= (float)($_POST['price'] ?? 0);
    $dt   = $_POST['ride_date_time'] ?? date('Y-m-d H:i:s');
    $seats= (int)($_POST['seats_available'] ?? 1);
    $notes= $_POST['notes'] ?? '';
    $active= isset($_POST['is_active']) ? 1 : 0;
    if ($op==='create' && can('available_rides','add')) {
        $stmt=$db->prepare("INSERT INTO city_available_rides (staff_id,from_location,to_location,ride_type,price,ride_date_time,seats_available,notes,is_active) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('isssdsisi',$staff_id,$from,$to,$type,$price,$dt,$seats,$notes,$active);
        $stmt->execute(); flash_set('success','Ride added.');
    } elseif ($op==='update' && can('available_rides','edit')) {
        $rid=(int)$_POST['id'];
        $stmt=$db->prepare("UPDATE city_available_rides SET staff_id=?,from_location=?,to_location=?,ride_type=?,price=?,ride_date_time=?,seats_available=?,notes=?,is_active=? WHERE id=?");
        $stmt->bind_param('isssdsisii',$staff_id,$from,$to,$type,$price,$dt,$seats,$notes,$active,$rid);
        $stmt->execute(); flash_set('success','Ride updated.');
    }
    header('Location: available_rides.php'); exit;
}
if ($action==='delete' && $id && can('available_rides','delete')) {
    if ($is_rider) $db->query("DELETE FROM city_available_rides WHERE id=$id AND staff_id=$rider_id");
    else           $db->query("DELETE FROM city_available_rides WHERE id=$id");
    flash_set('success','Deleted.'); header('Location: available_rides.php'); exit;
}

$edit=null;
if ($action==='edit' && $id) {
    $where = "id=$id" . ($is_rider ? " AND staff_id=$rider_id" : '');
    $r=$db->query("SELECT * FROM city_available_rides WHERE $where LIMIT 1"); if ($r) $edit=$r->fetch_assoc();
}

$staff=[];
$r=$db->query("SELECT id,name FROM city_staff WHERE type='Rider' AND is_active=1");
if ($r) while ($row=$r->fetch_assoc()) $staff[]=$row;

$where = '1=1';
if ($is_rider) $where .= " AND ar.staff_id=$rider_id";
$rows=[]; $r=$db->query("SELECT ar.*, s.name rider_name FROM city_available_rides ar LEFT JOIN city_staff s ON s.id=ar.staff_id WHERE $where ORDER BY ar.ride_date_time ASC LIMIT 500");
if ($r) while ($row=$r->fetch_assoc()) $rows[]=$row;

$page_slug='available_rides'; $page_title='Available Rides';
include __DIR__.'/includes/layout_header.php';
?>
<?php if ($action==='new' || $edit): ?>
  <div class="card">
    <h3><i class="fa-solid fa-calendar-plus"></i> <?= $edit?'Edit':'New' ?> Available Ride</h3>
    <form method="post">
      <input type="hidden" name="op" value="<?= $edit?'update':'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <?php if (!$is_rider): ?>
          <div class="field"><label>Rider</label>
            <select name="staff_id" required>
              <?php foreach ($staff as $s): ?><option value="<?= (int)$s['id'] ?>" <?= isset($edit['staff_id'])&&$edit['staff_id']==$s['id']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?>
            </select></div>
        <?php endif; ?>
        <div class="field"><label>From</label><input name="from_location" value="<?= e($edit['from_location'] ?? 'City Center') ?>"></div>
        <div class="field"><label>To</label><input name="to_location" required value="<?= e($edit['to_location'] ?? '') ?>"></div>
        <div class="field"><label>Type</label>
          <select name="ride_type">
            <?php foreach (['Bike','Car','Auto'] as $t): ?><option <?= isset($edit['ride_type'])&&$edit['ride_type']===$t?'selected':'' ?>><?= $t ?></option><?php endforeach; ?>
          </select></div>
        <div class="field"><label>Price</label><input name="price" type="number" step="0.01" value="<?= e($edit['price'] ?? 0) ?>"></div>
        <div class="field"><label>Date & Time</label><input name="ride_date_time" type="datetime-local" required value="<?= e(isset($edit['ride_date_time']) ? date('Y-m-d\TH:i', strtotime($edit['ride_date_time'])) : date('Y-m-d\TH:i')) ?>"></div>
        <div class="field"><label>Seats</label><input name="seats_available" type="number" value="<?= (int)($edit['seats_available'] ?? 1) ?>"></div>
        <div class="field full"><label>Notes</label><input name="notes" value="<?= e($edit['notes'] ?? '') ?>"></div>
        <div class="field"><label>Active</label><label><input type="checkbox" name="is_active" <?= !isset($edit['is_active'])||$edit['is_active']?'checked':'' ?>> Active</label></div>
      </div>
      <div class="mt-3"><button class="btn"><i class="fa-solid fa-save"></i> Save</button>
        <a href="available_rides.php" class="btn secondary">Cancel</a></div>
    </form>
  </div>
<?php else: ?>
  <div class="search-row"><?php if (can('available_rides','add')): ?><a href="available_rides.php?action=new" class="btn"><i class="fa-solid fa-plus"></i> Add Ride</a><?php endif; ?></div>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>#</th><th>Rider</th><th>From</th><th>To</th><th>Type</th><th>Price</th><th>When</th><th>Seats</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><?= e($row['rider_name']) ?></td>
          <td><?= e($row['from_location']) ?></td>
          <td><?= e($row['to_location']) ?></td>
          <td><?= e($row['ride_type']) ?></td>
          <td>৳<?= number_format((float)$row['price'],2) ?></td>
          <td><?= e($row['ride_date_time']) ?></td>
          <td><?= (int)$row['seats_available'] ?></td>
          <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Off' ?></span></td>
          <td class="row-actions">
            <?php if (can('available_rides','edit')): ?><a href="available_rides.php?action=edit&id=<?= (int)$row['id'] ?>" class="btn sm secondary"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
            <?php if (can('available_rides','delete')): ?><a href="available_rides.php?action=delete&id=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="10" class="empty-state"><i class="fa-solid fa-calendar-days"></i><div>No available rides.</div></td></tr><?php endif; ?>
    </tbody></table></div>
<?php endif; ?>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
