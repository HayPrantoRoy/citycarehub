<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('ad_slides');
$db = admin_db();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    $image = admin_upload_image('image','slides') ?: ($_POST['image_old'] ?? '');
    $title = $_POST['title'] ?? '';
    $link  = $_POST['link']  ?? '';
    $serial= (int)($_POST['serial_no'] ?? 0);
    $active= isset($_POST['is_active']) ? 1 : 0;
    if (!$image && $op==='create') { flash_set('danger','Image required.'); }
    elseif ($op==='create' && can('ad_slides','add')) {
        $stmt=$db->prepare("INSERT INTO ad_slides (title,image,link,serial_no,is_active) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssii',$title,$image,$link,$serial,$active); $stmt->execute();
        flash_set('success','Slide added.');
    } elseif ($op==='update' && can('ad_slides','edit')) {
        $rid=(int)$_POST['id'];
        $stmt=$db->prepare("UPDATE ad_slides SET title=?,image=?,link=?,serial_no=?,is_active=? WHERE id=?");
        $stmt->bind_param('sssiii',$title,$image,$link,$serial,$active,$rid); $stmt->execute();
        flash_set('success','Slide updated.');
    }
    header('Location: ad_slides.php'); exit;
}
if ($action==='delete' && $id && can('ad_slides','delete')) {
    $db->query("DELETE FROM ad_slides WHERE id=$id"); flash_set('success','Deleted.'); header('Location: ad_slides.php'); exit;
}

$edit=null;
if ($action==='edit' && $id) { $r=$db->query("SELECT * FROM ad_slides WHERE id=$id LIMIT 1"); if ($r) $edit=$r->fetch_assoc(); }
$rows=[]; $r=$db->query("SELECT * FROM ad_slides ORDER BY serial_no,id");
if ($r) while ($row=$r->fetch_assoc()) $rows[]=$row;

$page_slug='ad_slides'; $page_title='Home Slider';
include __DIR__.'/includes/layout_header.php';
?>
<?php if ($action==='new' || $edit): ?>
  <div class="card">
    <h3><i class="fa-solid fa-images"></i> <?= $edit?'Edit':'New' ?> Slide</h3>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="op" value="<?= $edit?'update':'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="field"><label>Title</label><input name="title" value="<?= e($edit['title'] ?? '') ?>"></div>
        <div class="field"><label>Link (optional)</label><input name="link" value="<?= e($edit['link'] ?? '') ?>"></div>
        <div class="field"><label>Serial</label><input name="serial_no" type="number" value="<?= (int)($edit['serial_no'] ?? 0) ?>"></div>
        <div class="field"><label>Active</label><label><input type="checkbox" name="is_active" <?= !isset($edit['is_active'])||$edit['is_active']?'checked':'' ?>> Active</label></div>
        <div class="field full"><label>Image</label>
          <?php if (!empty($edit['image'])): ?><img src="<?= e(admin_img_src($edit['image'])) ?>" style="max-width:200px;border-radius:8px;"><?php endif; ?>
          <input name="image" type="file" accept="image/*" <?= $edit?'':'required' ?>>
          <input type="hidden" name="image_old" value="<?= e($edit['image'] ?? '') ?>"></div>
      </div>
      <div class="mt-3"><button class="btn"><i class="fa-solid fa-save"></i> Save</button>
        <a href="ad_slides.php" class="btn secondary">Cancel</a></div>
    </form>
  </div>
<?php else: ?>
  <div class="search-row"><?php if (can('ad_slides','add')): ?><a href="ad_slides.php?action=new" class="btn"><i class="fa-solid fa-plus"></i> Add Slide</a><?php endif; ?></div>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>#</th><th>Image</th><th>Title</th><th>Link</th><th>Serial</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><img src="<?= e(admin_img_src($row['image'])) ?>" style="width:80px;height:45px;border-radius:6px;object-fit:cover;"></td>
          <td><?= e($row['title']) ?></td>
          <td><?php if ($row['link']): ?><a href="<?= e($row['link']) ?>" target="_blank">Open</a><?php endif; ?></td>
          <td><?= (int)$row['serial_no'] ?></td>
          <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Off' ?></span></td>
          <td class="row-actions">
            <?php if (can('ad_slides','edit')): ?><a href="ad_slides.php?action=edit&id=<?= (int)$row['id'] ?>" class="btn sm secondary"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
            <?php if (can('ad_slides','delete')): ?><a href="ad_slides.php?action=delete&id=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="7" class="empty-state"><i class="fa-solid fa-images"></i><div>No slides.</div></td></tr><?php endif; ?>
    </tbody></table></div>
<?php endif; ?>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
