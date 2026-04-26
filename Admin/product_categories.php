<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('product_categories');
$db = admin_db();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    $image = admin_upload_image('image','pcats') ?: ($_POST['image_old'] ?? '');
    $name  = $_POST['name'] ?? '';
    $icon  = $_POST['icon'] ?? '';
    $serial= (int)($_POST['serial_no'] ?? 0);
    $active= isset($_POST['is_active']) ? 1 : 0;
    if ($op==='create' && can('product_categories','add')) {
        $stmt=$db->prepare("INSERT INTO city_product_categories (name,icon,image,serial_no,is_active) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssii',$name,$icon,$image,$serial,$active);
        $stmt->execute(); flash_set('success','Category created.');
    } elseif ($op==='update' && can('product_categories','edit')) {
        $rid=(int)$_POST['id'];
        $stmt=$db->prepare("UPDATE city_product_categories SET name=?,icon=?,image=?,serial_no=?,is_active=? WHERE id=?");
        $stmt->bind_param('sssiii',$name,$icon,$image,$serial,$active,$rid);
        $stmt->execute(); flash_set('success','Category updated.');
    }
    header('Location: product_categories.php'); exit;
}

if ($action==='delete' && $id && can('product_categories','delete')) {
    $db->query("DELETE FROM city_product_categories WHERE id=$id");
    flash_set('success','Deleted.');
    header('Location: product_categories.php'); exit;
}

$edit=null;
if ($action==='edit' && $id) { $r=$db->query("SELECT * FROM city_product_categories WHERE id=$id LIMIT 1"); if ($r) $edit=$r->fetch_assoc(); }

$rows=[];
$r=$db->query("SELECT * FROM city_product_categories ORDER BY serial_no,id");
if ($r) while ($row=$r->fetch_assoc()) $rows[]=$row;

$page_slug='product_categories'; $page_title='Product Categories';
include __DIR__.'/includes/layout_header.php';
?>
<?php if ($action==='new' || $edit): ?>
  <div class="card">
    <h3><i class="fa-solid fa-tags"></i> <?= $edit?'Edit':'New' ?> Category</h3>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="op" value="<?= $edit?'update':'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="field"><label>Name</label><input name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
        <div class="field"><label>Icon (FontAwesome)</label><input name="icon" value="<?= e($edit['icon'] ?? '') ?>" placeholder="fa-solid fa-tag"></div>
        <div class="field"><label>Serial</label><input name="serial_no" type="number" value="<?= (int)($edit['serial_no'] ?? 0) ?>"></div>
        <div class="field"><label>Active</label><label><input type="checkbox" name="is_active" <?= !isset($edit['is_active'])||$edit['is_active']?'checked':'' ?>> Show</label></div>
        <div class="field full"><label>Image (optional)</label>
          <?php if (!empty($edit['image'])): ?><img src="<?= e(admin_img_src($edit['image'])) ?>" style="width:50px;height:50px;border-radius:8px;object-fit:cover;"><?php endif; ?>
          <input name="image" type="file" accept="image/*"><input type="hidden" name="image_old" value="<?= e($edit['image'] ?? '') ?>"></div>
      </div>
      <div class="mt-3"><button class="btn"><i class="fa-solid fa-save"></i> Save</button>
        <a href="product_categories.php" class="btn secondary">Cancel</a></div>
    </form>
  </div>
<?php else: ?>
  <div class="search-row">
    <?php if (can('product_categories','add')): ?><a href="product_categories.php?action=new" class="btn"><i class="fa-solid fa-plus"></i> Add Category</a><?php endif; ?>
  </div>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>#</th><th>Icon</th><th>Name</th><th>Serial</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><?php if ($row['icon']): ?><i class="<?= e($row['icon']) ?>" style="font-size:18px;color:var(--brand);"></i><?php endif; ?></td>
          <td><b><?= e($row['name']) ?></b></td>
          <td><?= (int)$row['serial_no'] ?></td>
          <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Off' ?></span></td>
          <td class="row-actions">
            <?php if (can('product_categories','edit')): ?><a href="product_categories.php?action=edit&id=<?= (int)$row['id'] ?>" class="btn sm secondary"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
            <?php if (can('product_categories','delete')): ?><a href="product_categories.php?action=delete&id=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="6" class="empty-state"><i class="fa-solid fa-tags"></i><div>No product categories.</div></td></tr><?php endif; ?>
    </tbody></table></div>
<?php endif; ?>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
