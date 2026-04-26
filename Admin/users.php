<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('users');

global $master;
$cid = (int)$_SESSION['admin_city_id'];
$q = trim($_GET['q'] ?? '');
$where = "home_city_id = $cid";
if ($q !== '') { $qe = $master->real_escape_string($q); $where .= " AND (full_name LIKE '%$qe%' OR phone LIKE '%$qe%' OR email LIKE '%$qe%')"; }

if ($_SERVER['REQUEST_METHOD']==='POST' && can('users','edit')) {
    $id = (int)$_POST['id'];
    $active = isset($_POST['is_user_active']) ? 1 : 0;
    $master->query("UPDATE citycare_users SET is_user_active=$active WHERE id=$id AND home_city_id=$cid");
    flash_set('success','User updated.');
    header('Location: users.php'); exit;
}

$rows=[];
$r = $master->query("SELECT * FROM citycare_users WHERE $where ORDER BY id DESC LIMIT 500");
if ($r) while ($row = $r->fetch_assoc()) $rows[]=$row;

$page_slug='users'; $page_title='Users';
include __DIR__.'/includes/layout_header.php';
?>
<form class="search-row" method="get">
  <div class="sb"><i class="fa-solid fa-magnifying-glass"></i><input name="q" value="<?= e($q) ?>" placeholder="Search..."></div>
  <button class="btn secondary"><i class="fa-solid fa-filter"></i> Search</button>
</form>
<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>#</th><th></th><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($rows as $row): ?>
      <tr>
        <td>#<?= (int)$row['id'] ?></td>
        <td><img src="<?= e(admin_img_src($row['image'] ?: 'img/blank_user.png')) ?>" class="thumb"></td>
        <td><b><?= e($row['full_name']) ?></b></td>
        <td><?= e($row['phone']) ?></td>
        <td><?= e($row['email']) ?></td>
        <td><?= e($row['address']) ?></td>
        <td><span class="badge <?= $row['is_user_active']?'on':'off' ?>"><?= $row['is_user_active']?'Active':'Pending' ?></span></td>
        <td class="row-actions">
          <?php if (can('users','edit')): ?>
          <form method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
            <?php if ($row['is_user_active']): ?>
              <button class="btn sm danger" title="Deactivate"><i class="fa-solid fa-user-slash"></i></button>
            <?php else: ?>
              <input type="hidden" name="is_user_active" value="1">
              <button class="btn sm secondary" title="Activate"><i class="fa-solid fa-user-check"></i></button>
            <?php endif; ?>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="empty-state"><i class="fa-solid fa-users"></i><div>No users registered from this city yet.</div></td></tr><?php endif; ?>
  </tbody></table></div>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
