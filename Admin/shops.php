<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('shops');
$db = admin_db();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    $image = admin_upload_image('image','shops') ?: ($_POST['image_old'] ?? '');
    $cid   = (int)($_POST['category_id'] ?? 0);
    $name  = $_POST['shop_name']  ?? '';
    $owner = $_POST['owner_name'] ?? '';
    $phone = $_POST['mobile_no']  ?? '';
    $addr  = $_POST['address']    ?? '';
    $desc  = $_POST['description']?? '';
    $active= isset($_POST['is_active']) ? 1 : 0;
    $isShop= isset($_POST['is_shop']) ? 1 : 0;
    if ($op === 'create' && can('shops','add')) {
        $stmt = $db->prepare("INSERT INTO City_Info (category_id, shop_name, owner_name, mobile_no, address, description, image, is_active, is_shop) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('issssssii',$cid,$name,$owner,$phone,$addr,$desc,$image,$active,$isShop);
        $stmt->execute();
        flash_set('success','Shop created.');
    } elseif ($op === 'update' && can('shops','edit')) {
        $rid = (int)$_POST['id'];
        $stmt = $db->prepare("UPDATE City_Info SET category_id=?,shop_name=?,owner_name=?,mobile_no=?,address=?,description=?,image=?,is_active=?,is_shop=? WHERE id=?");
        $stmt->bind_param('issssssiii',$cid,$name,$owner,$phone,$addr,$desc,$image,$active,$isShop,$rid);
        $stmt->execute();
        flash_set('success','Shop updated.');
    }
    header('Location: shops.php'); exit;
}

if ($action === 'delete' && $id && can('shops','delete')) {
    $db->query("DELETE FROM City_Info WHERE id=$id");
    flash_set('success','Shop deleted.');
    header('Location: shops.php'); exit;
}

$cats = [];
$r = $db->query("SELECT id,name FROM cty_category WHERE is_active=1 ORDER BY name");
if ($r) while ($row = $r->fetch_assoc()) $cats[] = $row;

$edit = null;
if ($action==='edit' && $id) { $r = $db->query("SELECT * FROM City_Info WHERE id=$id LIMIT 1"); if ($r) $edit = $r->fetch_assoc(); }

$rows = [];
$r = $db->query("SELECT ci.*, c.name cat_name FROM City_Info ci LEFT JOIN cty_category c ON c.id=ci.category_id ORDER BY ci.id DESC LIMIT 500");
if ($r) while ($row = $r->fetch_assoc()) $rows[] = $row;

$page_slug='shops'; $page_title='Shops / Businesses';
include __DIR__ . '/includes/layout_header.php';
?>
<?php if ($action==='new' || $edit): ?>
  <div class="card">
    <h3><i class="fa-solid fa-store"></i> <?= $edit?'Edit':'New' ?> Shop</h3>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="op" value="<?= $edit?'update':'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="field"><label>Category</label>
          <select name="category_id" required>
            <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= isset($edit['category_id'])&&$edit['category_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
          </select></div>
        <div class="field"><label>Shop Name</label>
          <input name="shop_name" required value="<?= e($edit['shop_name'] ?? '') ?>"></div>
        <div class="field"><label>Owner Name</label>
          <input name="owner_name" value="<?= e($edit['owner_name'] ?? '') ?>"></div>
        <div class="field"><label>Phone</label>
          <input name="mobile_no" value="<?= e($edit['mobile_no'] ?? '') ?>"></div>
        <div class="field full"><label>Address</label>
          <input name="address" value="<?= e($edit['address'] ?? '') ?>"></div>
        <div class="field full"><label>Description</label>
          <textarea name="description" rows="3"><?= e($edit['description'] ?? '') ?></textarea></div>
        <div class="field"><label>Image</label>
          <?php if (!empty($edit['image'])): ?><img src="<?= e(admin_img_url($edit['image'], 'shops')) ?>" style="width:80px;height:60px;border-radius:8px;object-fit:cover;"><?php endif; ?>
          <input name="image" type="file" accept="image/*">
          <input type="hidden" name="image_old" value="<?= e($edit['image'] ?? '') ?>"></div>
        <div class="field"><label>Flags</label>
          <label><input type="checkbox" name="is_active" <?= !isset($edit['is_active'])||$edit['is_active']?'checked':'' ?>> Active</label>
          <label><input type="checkbox" name="is_shop" <?= !empty($edit['is_shop'])?'checked':'' ?>> Featured</label></div>
      </div>
      <div class="mt-3"><button class="btn"><i class="fa-solid fa-save"></i> Save</button>
        <a href="shops.php" class="btn secondary">Cancel</a></div>
    </form>
  </div>
<?php else: ?>
  <div class="search-row">
    <div class="sb"><i class="fa-solid fa-magnifying-glass"></i><input id="q" placeholder="Search..."></div>
    <?php if (can('shops','add')): ?><a href="shops.php?action=new" class="btn"><i class="fa-solid fa-plus"></i> Add Shop</a><?php endif; ?>
  </div>
  <div class="tbl-wrap"><table class="tbl" id="tbl">
    <thead><tr><th>#</th><th>Image</th><th>Shop</th><th>Category</th><th>Phone</th><th>Likes</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$rows): ?><tr><td colspan="8" class="empty-state"><i class="fa-solid fa-store"></i><div>No shops yet.</div></td></tr>
      <?php else: foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><?php if ($row['image']): ?><img src="<?= e(admin_img_url($row['image'], 'shops')) ?>" class="thumb"><?php endif; ?></td>
          <td><b><?= e($row['shop_name']) ?></b><br><small class="text-muted"><?= e($row['owner_name']) ?></small></td>
          <td><?= e($row['cat_name'] ?? '') ?></td>
          <td><?= e($row['mobile_no']) ?></td>
          <td><?= (int)$row['like_count'] ?></td>
          <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Off' ?></span></td>
          <td class="row-actions">
            <?php if (can('shops','edit')): ?><a href="shops.php?action=edit&id=<?= (int)$row['id'] ?>" class="btn sm secondary"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
            <?php if (can('shops','delete')): ?><a href="shops.php?action=delete&id=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody></table></div>
  <script>document.getElementById('q').addEventListener('input',e=>{const q=e.target.value.toLowerCase();document.querySelectorAll('#tbl tbody tr').forEach(tr=>tr.style.display=tr.textContent.toLowerCase().includes(q)?'':'none');});</script>
<?php endif; ?>
<?php include __DIR__ . '/includes/layout_footer.php'; ?>
