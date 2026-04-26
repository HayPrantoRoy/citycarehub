<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('categories');
$db = admin_db();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    if (($op === 'create' && can('categories','add')) || ($op === 'update' && can('categories','edit'))) {
        $image = admin_upload_image('image', 'categories') ?: ($_POST['image_old'] ?? '');
        $name    = $_POST['name'] ?? '';
        $name_bn = $_POST['name_bn'] ?? '';
        $icon    = $_POST['icon'] ?? '';
        $serial  = (int)($_POST['serial_no'] ?? 0);
        $active  = isset($_POST['is_active']) ? 1 : 0;
        if ($op === 'create') {
            $stmt = $db->prepare("INSERT INTO cty_category (name, name_bn, image, icon, serial_no, is_active) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('ssssii', $name, $name_bn, $image, $icon, $serial, $active);
            $stmt->execute();
            flash_set('success', 'Category created.');
        } else {
            $rid = (int)$_POST['id'];
            $stmt = $db->prepare("UPDATE cty_category SET name=?, name_bn=?, image=?, icon=?, serial_no=?, is_active=? WHERE id=?");
            $stmt->bind_param('ssssiii', $name, $name_bn, $image, $icon, $serial, $active, $rid);
            $stmt->execute();
            flash_set('success', 'Category updated.');
        }
    }
    header('Location: categories.php'); exit;
}

if ($action === 'delete' && $id && can('categories','delete')) {
    $db->query("DELETE FROM cty_category WHERE id=$id");
    flash_set('success', 'Category deleted.');
    header('Location: categories.php'); exit;
}

$edit = null;
if ($action === 'edit' && $id) {
    $r = $db->query("SELECT * FROM cty_category WHERE id=$id LIMIT 1");
    if ($r) $edit = $r->fetch_assoc();
}

$rows = [];
$r = $db->query("SELECT * FROM cty_category ORDER BY serial_no ASC, id ASC");
if ($r) while ($row = $r->fetch_assoc()) $rows[] = $row;

$page_slug='categories'; $page_title='Service Categories';
include __DIR__ . '/includes/layout_header.php';
?>
<?php if ($action === 'new' || $edit): ?>
  <div class="card">
    <h3><i class="fa-solid fa-<?= $edit?'pen':'plus' ?>"></i> <?= $edit?'Edit':'New' ?> Category</h3>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="op" value="<?= $edit?'update':'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="field"><label>Name (English)</label>
          <input name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
        <div class="field"><label>Name (Bangla)</label>
          <input name="name_bn" value="<?= e($edit['name_bn'] ?? '') ?>"></div>
        <div class="field"><label>Icon class (Font Awesome)</label>
          <input name="icon" placeholder="fa-solid fa-store" value="<?= e($edit['icon'] ?? '') ?>"></div>
        <div class="field"><label>Serial No.</label>
          <input name="serial_no" type="number" value="<?= (int)($edit['serial_no'] ?? 0) ?>"></div>
        <div class="field"><label>Image</label>
          <?php if (!empty($edit['image'])): ?><img src="<?= e(admin_img_url($edit['image'], 'categories')) ?>" style="width:50px;height:50px;border-radius:8px;object-fit:cover;"><?php endif; ?>
          <input name="image" type="file" accept="image/*">
          <input type="hidden" name="image_old" value="<?= e($edit['image'] ?? '') ?>"></div>
        <div class="field"><label>Active</label>
          <label><input type="checkbox" name="is_active" <?= !isset($edit['is_active']) || $edit['is_active']?'checked':'' ?>> Show on city page</label></div>
      </div>
      <div class="mt-3"><button class="btn"><i class="fa-solid fa-save"></i> Save</button>
        <a href="categories.php" class="btn secondary"><i class="fa-solid fa-xmark"></i> Cancel</a></div>
    </form>
  </div>
<?php else: ?>
  <div class="search-row">
    <div class="sb"><i class="fa-solid fa-magnifying-glass"></i><input id="q" placeholder="Search..."></div>
    <?php if (can('categories','add')): ?><a href="categories.php?action=new" class="btn"><i class="fa-solid fa-plus"></i> Add Category</a><?php endif; ?>
  </div>
  <div class="tbl-wrap"><table class="tbl" id="tbl">
    <thead><tr><th>#</th><th>Icon</th><th>Name</th><th>Bangla</th><th>Views</th><th>Serial</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$rows): ?><tr><td colspan="8" class="empty-state"><i class="fa-solid fa-shapes"></i><div>No categories yet.</div></td></tr>
      <?php else: foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><?php if ($row['icon']): ?><i class="<?= e($row['icon']) ?>" style="font-size:20px;color:var(--brand);"></i>
              <?php elseif ($row['image']): ?><img src="<?= e(admin_img_url($row['image'], 'categories')) ?>" class="thumb"><?php endif; ?></td>
          <td><b><?= e($row['name']) ?></b></td>
          <td class="text-muted"><?= e($row['name_bn']) ?></td>
          <td><?= (int)$row['view_count'] ?></td>
          <td><?= (int)$row['serial_no'] ?></td>
          <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Off' ?></span></td>
          <td class="row-actions">
            <?php if (can('categories','edit')): ?><a href="categories.php?action=edit&id=<?= (int)$row['id'] ?>" class="btn sm secondary"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
            <?php if (can('categories','delete')): ?><a href="categories.php?action=delete&id=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody></table></div>
  <script>
  document.getElementById('q').addEventListener('input', e => {
    const q = e.target.value.toLowerCase();
    document.querySelectorAll('#tbl tbody tr').forEach(tr => tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none');
  });
  </script>
<?php endif; ?>
<?php include __DIR__ . '/includes/layout_footer.php'; ?>
