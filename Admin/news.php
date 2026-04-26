<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('news');
$db = admin_db();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    $head = $_POST['headline'] ?? '';
    $link = $_POST['link'] ?? '';
    $active = isset($_POST['is_active']) ? 1 : 0;
    if ($op==='create' && can('news','add')) {
        $stmt=$db->prepare("INSERT INTO City_News (headline,link,is_active) VALUES (?,?,?)");
        $stmt->bind_param('ssi',$head,$link,$active); $stmt->execute();
        flash_set('success','News added.');
    } elseif ($op==='update' && can('news','edit')) {
        $rid=(int)$_POST['id'];
        $stmt=$db->prepare("UPDATE City_News SET headline=?,link=?,is_active=? WHERE id=?");
        $stmt->bind_param('ssii',$head,$link,$active,$rid); $stmt->execute();
        flash_set('success','News updated.');
    }
    header('Location: news.php'); exit;
}
if ($action==='delete' && $id && can('news','delete')) {
    $db->query("DELETE FROM City_News WHERE id=$id"); flash_set('success','Deleted.'); header('Location: news.php'); exit;
}

$edit=null;
if ($action==='edit' && $id) { $r=$db->query("SELECT * FROM City_News WHERE id=$id LIMIT 1"); if ($r) $edit=$r->fetch_assoc(); }
$rows=[]; $r=$db->query("SELECT * FROM City_News ORDER BY id DESC");
if ($r) while ($row=$r->fetch_assoc()) $rows[]=$row;

$page_slug='news'; $page_title='News';
include __DIR__.'/includes/layout_header.php';
?>
<?php if ($action==='new' || $edit): ?>
  <div class="card">
    <h3><i class="fa-solid fa-bullhorn"></i> <?= $edit?'Edit':'New' ?> News</h3>
    <form method="post">
      <input type="hidden" name="op" value="<?= $edit?'update':'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="field"><label>Headline</label><input name="headline" required value="<?= e($edit['headline'] ?? '') ?>"></div>
      <div class="field mt-2"><label>Link (optional)</label><input name="link" value="<?= e($edit['link'] ?? '') ?>"></div>
      <div class="field mt-2"><label><input type="checkbox" name="is_active" <?= !isset($edit['is_active'])||$edit['is_active']?'checked':'' ?>> Active</label></div>
      <div class="mt-3"><button class="btn"><i class="fa-solid fa-save"></i> Save</button>
        <a href="news.php" class="btn secondary">Cancel</a></div>
    </form>
  </div>
<?php else: ?>
  <div class="search-row"><?php if (can('news','add')): ?><a href="news.php?action=new" class="btn"><i class="fa-solid fa-plus"></i> Add News</a><?php endif; ?></div>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>#</th><th>Headline</th><th>Link</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><?= e($row['headline']) ?></td>
          <td><?php if ($row['link']): ?><a href="<?= e($row['link']) ?>" target="_blank">Open</a><?php endif; ?></td>
          <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Off' ?></span></td>
          <td class="row-actions">
            <?php if (can('news','edit')): ?><a href="news.php?action=edit&id=<?= (int)$row['id'] ?>" class="btn sm secondary"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
            <?php if (can('news','delete')): ?><a href="news.php?action=delete&id=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="5" class="empty-state"><i class="fa-solid fa-bullhorn"></i><div>No news.</div></td></tr><?php endif; ?>
    </tbody></table></div>
<?php endif; ?>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
