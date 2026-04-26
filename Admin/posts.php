<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('posts');
$db = admin_db();

if ($_SERVER['REQUEST_METHOD']==='POST' && can('posts','edit')) {
    $id = (int)($_POST['id'] ?? 0);
    $active = isset($_POST['is_active']) ? 1 : 0;
    $db->query("UPDATE posts SET is_active=$active WHERE id=$id");
    flash_set('success','Post updated.');
    header('Location: posts.php'); exit;
}
if (!empty($_GET['delete']) && can('posts','delete')) {
    $id = (int)$_GET['delete'];
    $db->query("DELETE FROM posts WHERE id=$id");
    $db->query("DELETE FROM comments WHERE post_id=$id");
    $db->query("DELETE FROM reactions WHERE post_id=$id");
    flash_set('success','Post deleted.'); header('Location: posts.php'); exit;
}

$rows = [];
$r = $db->query("SELECT p.*, v.reaction_count, v.comment_count FROM posts p LEFT JOIN reaction_comment_count_vw v ON v.post_id=p.id ORDER BY p.id DESC LIMIT 200");
if ($r) while ($row = $r->fetch_assoc()) $rows[] = $row;

$page_slug='posts'; $page_title='Community Posts';
include __DIR__.'/includes/layout_header.php';
?>
<div class="tbl-wrap"><table class="tbl">
  <thead><tr><th>#</th><th>User</th><th>Text</th><th>Image</th><th>Reactions</th><th>Comments</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($rows as $row): ?>
      <tr>
        <td>#<?= (int)$row['id'] ?></td>
        <td><?= e($row['user_name']) ?></td>
        <td style="max-width:280px;"><?= e(mb_strimwidth($row['post_text'] ?? '', 0, 120, '...')) ?></td>
        <td><?php if ($row['post_image']): ?><img src="<?= e(admin_img_src($row['post_image'])) ?>" class="thumb"><?php endif; ?></td>
        <td><?= (int)$row['reaction_count'] ?></td>
        <td><?= (int)$row['comment_count'] ?></td>
        <td><?= e(time_ago($row['post_date'])) ?></td>
        <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Hidden' ?></span></td>
        <td class="row-actions">
          <?php if (can('posts','edit')): ?>
          <form method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
            <?php if ($row['is_active']): ?>
              <button class="btn sm secondary" title="Hide"><i class="fa-solid fa-eye-slash"></i></button>
            <?php else: ?>
              <input type="hidden" name="is_active" value="1">
              <button class="btn sm secondary" title="Show"><i class="fa-solid fa-eye"></i></button>
            <?php endif; ?>
          </form>
          <?php endif; ?>
          <?php if (can('posts','delete')): ?><a href="posts.php?delete=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete permanently?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="9" class="empty-state"><i class="fa-solid fa-comments"></i><div>No posts yet.</div></td></tr><?php endif; ?>
  </tbody></table></div>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
