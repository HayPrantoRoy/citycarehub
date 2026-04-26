<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('staff');
$db = admin_db();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    $image = admin_upload_image('image','staff') ?: ($_POST['image_old'] ?? '');
    $name   = $_POST['name'] ?? '';
    $phone  = $_POST['mobile_no'] ?? '';
    $addr   = $_POST['address'] ?? '';
    $type   = $_POST['type']   ?? 'Delivery';
    $shift  = $_POST['prefered_shift'] ?? 'Day';
    $active = isset($_POST['is_active']) ? 1 : 0;
    $avail  = isset($_POST['is_available']) ? 1 : 0;
    $pass   = trim($_POST['password'] ?? '');
    if ($op==='create' && can('staff','add')) {
        $hash = password_hash($pass ?: '1234', PASSWORD_DEFAULT);
        $stmt=$db->prepare("INSERT INTO city_staff (name,mobile_no,password,address,type,prefered_shift,image,is_available,is_active) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssssii',$name,$phone,$hash,$addr,$type,$shift,$image,$avail,$active);
        if ($stmt->execute()) flash_set('success','Staff created.'); else flash_set('danger','Error: '.$db->error);
    } elseif ($op==='update' && can('staff','edit')) {
        $rid=(int)$_POST['id'];
        if ($pass !== '') {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt=$db->prepare("UPDATE city_staff SET name=?,mobile_no=?,password=?,address=?,type=?,prefered_shift=?,image=?,is_available=?,is_active=? WHERE id=?");
            $stmt->bind_param('sssssssiii',$name,$phone,$hash,$addr,$type,$shift,$image,$avail,$active,$rid);
        } else {
            $stmt=$db->prepare("UPDATE city_staff SET name=?,mobile_no=?,address=?,type=?,prefered_shift=?,image=?,is_available=?,is_active=? WHERE id=?");
            $stmt->bind_param('ssssssiii',$name,$phone,$addr,$type,$shift,$image,$avail,$active,$rid);
        }
        $stmt->execute(); flash_set('success','Staff updated.');
    }
    header('Location: staff.php'); exit;
}
if ($action==='delete' && $id && can('staff','delete')) {
    $db->query("DELETE FROM city_staff WHERE id=$id"); flash_set('success','Deleted.'); header('Location: staff.php'); exit;
}

$edit = null;
if ($action==='edit' && $id) { $r=$db->query("SELECT * FROM city_staff WHERE id=$id LIMIT 1"); if ($r) $edit=$r->fetch_assoc(); }

$rows=[]; $r=$db->query("SELECT * FROM city_staff ORDER BY id DESC");
if ($r) while ($row=$r->fetch_assoc()) $rows[]=$row;

$page_slug='staff'; $page_title='Staff Management';
include __DIR__.'/includes/layout_header.php';
?>
<?php if ($action==='new' || $edit): ?>
  <div class="card">
    <h3><i class="fa-solid fa-user-tie"></i> <?= $edit?'Edit':'New' ?> Staff</h3>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="op" value="<?= $edit?'update':'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="field"><label>Name</label><input name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
        <div class="field"><label>Mobile (login)</label><input name="mobile_no" required value="<?= e($edit['mobile_no'] ?? '') ?>"></div>
        <div class="field"><label>Password <?= $edit?'(leave empty to keep)':'' ?></label><input name="password" type="text" <?= $edit?'':'required' ?>></div>
        <div class="field"><label>Type</label>
          <select name="type">
            <option <?= isset($edit['type'])&&$edit['type']==='Delivery'?'selected':'' ?>>Delivery</option>
            <option <?= isset($edit['type'])&&$edit['type']==='Rider'?'selected':'' ?>>Rider</option>
          </select></div>
        <div class="field"><label>Preferred Shift</label>
          <select name="prefered_shift">
            <?php foreach (['Day','Night','Both'] as $s): ?>
              <option <?= isset($edit['prefered_shift'])&&$edit['prefered_shift']===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select></div>
        <div class="field full"><label>Address</label><input name="address" value="<?= e($edit['address'] ?? '') ?>"></div>
        <div class="field"><label>Image</label>
          <?php if (!empty($edit['image'])): ?><img src="<?= e(admin_img_src($edit['image'])) ?>" style="width:50px;height:50px;border-radius:50%;object-fit:cover;"><?php endif; ?>
          <input name="image" type="file" accept="image/*">
          <input type="hidden" name="image_old" value="<?= e($edit['image'] ?? '') ?>"></div>
        <div class="field"><label>Flags</label>
          <label><input type="checkbox" name="is_active" <?= !isset($edit['is_active'])||$edit['is_active']?'checked':'' ?>> Active</label>
          <label><input type="checkbox" name="is_available" <?= !isset($edit['is_available'])||$edit['is_available']?'checked':'' ?>> Available</label></div>
      </div>
      <div class="mt-3"><button class="btn"><i class="fa-solid fa-save"></i> Save</button>
        <a href="staff.php" class="btn secondary">Cancel</a></div>
    </form>
  </div>
<?php else: ?>
  <div class="search-row"><?php if (can('staff','add')): ?><a href="staff.php?action=new" class="btn"><i class="fa-solid fa-plus"></i> Add Staff</a><?php endif; ?></div>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>#</th><th></th><th>Name</th><th>Phone</th><th>Type</th><th>Shift</th><th>Status</th><th>Available</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><?php if ($row['image']): ?><img src="<?= e(admin_img_src($row['image'])) ?>" style="width:36px;height:36px;border-radius:50%;object-fit:cover;"><?php endif; ?></td>
          <td><b><?= e($row['name']) ?></b></td>
          <td><?= e($row['mobile_no']) ?></td>
          <td><span class="badge <?= $row['type']==='Rider'?'info':'warn' ?>"><?= e($row['type']) ?></span></td>
          <td><?= e($row['prefered_shift']) ?></td>
          <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Inactive' ?></span></td>
          <td><span class="badge <?= $row['is_available']?'on':'off' ?>"><?= $row['is_available']?'Yes':'No' ?></span></td>
          <td class="row-actions">
            <?php if (can('staff','edit')): ?><a href="staff.php?action=edit&id=<?= (int)$row['id'] ?>" class="btn sm secondary"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
            <?php if (can('staff','delete')): ?><a href="staff.php?action=delete&id=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="9" class="empty-state"><i class="fa-solid fa-people-carry-box"></i><div>No staff yet.</div></td></tr><?php endif; ?>
    </tbody></table></div>
<?php endif; ?>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
