<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('distance_pricing');
$db = admin_db();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $op = $_POST['op'] ?? '';
    $en = $_POST['location_en'] ?? '';
    $bn = $_POST['location_bn'] ?? '';
    $km = $_POST['distance_km'] !== '' ? (float)$_POST['distance_km'] : null;
    $a  = (float)$_POST['one_way_single'];
    $b  = (float)$_POST['return_trip_single'];
    $c  = (float)$_POST['one_way_double'];
    $d  = (float)$_POST['return_trip_double'];
    $active = isset($_POST['is_active']) ? 1 : 0;
    if ($op==='create' && can('distance_pricing','add')) {
        $stmt=$db->prepare("INSERT INTO distance_based_pricing (location_en,location_bn,distance_km,one_way_single,return_trip_single,one_way_double,return_trip_double,is_active) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param('ssddddi',$en,$bn,$km,$a,$b,$c,$d,$active);
        $stmt->execute(); flash_set('success','Added.');
    } elseif ($op==='update' && can('distance_pricing','edit')) {
        $rid=(int)$_POST['id'];
        $stmt=$db->prepare("UPDATE distance_based_pricing SET location_en=?,location_bn=?,distance_km=?,one_way_single=?,return_trip_single=?,one_way_double=?,return_trip_double=?,is_active=? WHERE id=?");
        $stmt->bind_param('ssdddddii',$en,$bn,$km,$a,$b,$c,$d,$active,$rid);
        $stmt->execute(); flash_set('success','Updated.');
    }
    header('Location: distance_pricing.php'); exit;
}
if ($action==='delete' && $id && can('distance_pricing','delete')) {
    $db->query("DELETE FROM distance_based_pricing WHERE id=$id"); flash_set('success','Deleted.'); header('Location: distance_pricing.php'); exit;
}

$edit=null;
if ($action==='edit' && $id) { $r=$db->query("SELECT * FROM distance_based_pricing WHERE id=$id LIMIT 1"); if ($r) $edit=$r->fetch_assoc(); }
$rows=[]; $r=$db->query("SELECT * FROM distance_based_pricing ORDER BY location_en");
if ($r) while ($row=$r->fetch_assoc()) $rows[]=$row;

$page_slug='distance_pricing'; $page_title='Ride Pricing';
include __DIR__.'/includes/layout_header.php';
?>
<?php if ($action==='new' || $edit): ?>
  <div class="card">
    <h3><i class="fa-solid fa-route"></i> <?= $edit?'Edit':'New' ?> Pricing</h3>
    <form method="post">
      <input type="hidden" name="op" value="<?= $edit?'update':'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="field"><label>Location (English)</label><input name="location_en" required value="<?= e($edit['location_en'] ?? '') ?>"></div>
        <div class="field"><label>Location (Bangla)</label><input name="location_bn" value="<?= e($edit['location_bn'] ?? '') ?>"></div>
        <div class="field"><label>Distance (km)</label><input name="distance_km" type="number" step="0.01" value="<?= e($edit['distance_km'] ?? '') ?>"></div>
        <div class="field"><label>One Way - Single</label><input name="one_way_single" type="number" step="0.01" value="<?= e($edit['one_way_single'] ?? 0) ?>"></div>
        <div class="field"><label>Return - Single</label><input name="return_trip_single" type="number" step="0.01" value="<?= e($edit['return_trip_single'] ?? 0) ?>"></div>
        <div class="field"><label>One Way - Double</label><input name="one_way_double" type="number" step="0.01" value="<?= e($edit['one_way_double'] ?? 0) ?>"></div>
        <div class="field"><label>Return - Double</label><input name="return_trip_double" type="number" step="0.01" value="<?= e($edit['return_trip_double'] ?? 0) ?>"></div>
        <div class="field"><label>Active</label><label><input type="checkbox" name="is_active" <?= !isset($edit['is_active'])||$edit['is_active']?'checked':'' ?>> Show</label></div>
      </div>
      <div class="mt-3"><button class="btn"><i class="fa-solid fa-save"></i> Save</button>
        <a href="distance_pricing.php" class="btn secondary">Cancel</a></div>
    </form>
  </div>
<?php else: ?>
  <div class="search-row"><?php if (can('distance_pricing','add')): ?><a href="distance_pricing.php?action=new" class="btn"><i class="fa-solid fa-plus"></i> Add Location</a><?php endif; ?></div>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>#</th><th>Location</th><th>KM</th><th>OW Single</th><th>RT Single</th><th>OW Double</th><th>RT Double</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><b><?= e($row['location_en']) ?></b><br><small class="text-muted"><?= e($row['location_bn']) ?></small></td>
          <td><?= $row['distance_km'] ?? '-' ?></td>
          <td>৳<?= number_format((float)$row['one_way_single'],2) ?></td>
          <td>৳<?= number_format((float)$row['return_trip_single'],2) ?></td>
          <td>৳<?= number_format((float)$row['one_way_double'],2) ?></td>
          <td>৳<?= number_format((float)$row['return_trip_double'],2) ?></td>
          <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Off' ?></span></td>
          <td class="row-actions">
            <?php if (can('distance_pricing','edit')): ?><a href="distance_pricing.php?action=edit&id=<?= (int)$row['id'] ?>" class="btn sm secondary"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
            <?php if (can('distance_pricing','delete')): ?><a href="distance_pricing.php?action=delete&id=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="9" class="empty-state"><i class="fa-solid fa-route"></i><div>No pricing rules.</div></td></tr><?php endif; ?>
    </tbody></table></div>
<?php endif; ?>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
