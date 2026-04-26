<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('products');
$db = admin_db();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    $image = admin_upload_image('image_url','products') ?: ($_POST['image_old'] ?? '');
    $name  = $_POST['Name'] ?? '';
    $cid   = (int)($_POST['city_category_id'] ?? 0);
    $desc  = $_POST['description'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $disc  = $_POST['discount_price']!=='' ? (float)$_POST['discount_price'] : null;
    $stock = (int)($_POST['stock'] ?? 0);
    $tags  = $_POST['tags']   ?? '';
    $active= isset($_POST['is_active']) ? 1 : 0;
    if ($op==='create' && can('products','add')) {
        $stmt=$db->prepare("INSERT INTO city_products (Name,description,city_category_id,price,discount_price,stock,image_url,tags,is_active) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('ssiddissi',$name,$desc,$cid,$price,$disc,$stock,$image,$tags,$active);
        $stmt->execute(); flash_set('success','Product created.');
    } elseif ($op==='update' && can('products','edit')) {
        $rid=(int)$_POST['id'];
        $stmt=$db->prepare("UPDATE city_products SET Name=?,description=?,city_category_id=?,price=?,discount_price=?,stock=?,image_url=?,tags=?,is_active=? WHERE id=?");
        $stmt->bind_param('ssiddissii',$name,$desc,$cid,$price,$disc,$stock,$image,$tags,$active,$rid);
        $stmt->execute(); flash_set('success','Product updated.');
    }
    header('Location: products.php'); exit;
}

if ($action==='delete' && $id && can('products','delete')) {
    $db->query("DELETE FROM city_products WHERE id=$id");
    flash_set('success','Deleted.'); header('Location: products.php'); exit;
}

$cats=[]; $r=$db->query("SELECT id,name FROM city_product_categories ORDER BY serial_no,id");
if ($r) while ($row=$r->fetch_assoc()) $cats[]=$row;

$edit=null;
if ($action==='edit' && $id) { $r=$db->query("SELECT * FROM city_products WHERE id=$id LIMIT 1"); if ($r) $edit=$r->fetch_assoc(); }

// Lazy load: 30 per page
$page=max(1,(int)($_GET['p'] ?? 1));
$per=30; $off=($page-1)*$per;
$q=trim($_GET['q'] ?? '');
$where='1=1';
if ($q!=='') { $qe=$db->real_escape_string($q); $where .= " AND (Name LIKE '%$qe%' OR tags LIKE '%$qe%')"; }
$total=0; $tr=$db->query("SELECT COUNT(*) c FROM city_products WHERE $where");
if ($tr && $row=$tr->fetch_assoc()) $total=(int)$row['c'];
$rows=[]; $r=$db->query("SELECT p.*,c.name cat_name FROM city_products p LEFT JOIN city_product_categories c ON c.id=p.city_category_id WHERE $where ORDER BY p.id DESC LIMIT $per OFFSET $off");
if ($r) while ($row=$r->fetch_assoc()) $rows[]=$row;
$pages=max(1,(int)ceil($total/$per));

$page_slug='products'; $page_title='Products';
include __DIR__.'/includes/layout_header.php';
?>
<?php if ($action==='new' || $edit): ?>
  <div class="card">
    <h3><i class="fa-solid fa-box"></i> <?= $edit?'Edit':'New' ?> Product</h3>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="op" value="<?= $edit?'update':'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="field"><label>Name</label><input name="Name" required value="<?= e($edit['Name'] ?? '') ?>"></div>
        <div class="field"><label>Category</label>
          <select name="city_category_id"><option value="0">--</option>
            <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= isset($edit['city_category_id'])&&$edit['city_category_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
          </select></div>
        <div class="field"><label>Price (৳)</label><input name="price" type="number" step="0.01" required value="<?= e($edit['price'] ?? 0) ?>"></div>
        <div class="field"><label>Discount Price</label><input name="discount_price" type="number" step="0.01" value="<?= e($edit['discount_price'] ?? '') ?>"></div>
        <div class="field"><label>Stock</label><input name="stock" type="number" value="<?= (int)($edit['stock'] ?? 0) ?>"></div>
        <div class="field"><label>Tags (comma separated)</label><input name="tags" value="<?= e($edit['tags'] ?? '') ?>"></div>
        <div class="field full"><label>Description</label><textarea name="description" rows="3"><?= e($edit['description'] ?? '') ?></textarea></div>
        <div class="field"><label>Image</label>
          <?php if (!empty($edit['image_url'])): ?><img src="<?= e(admin_img_src($edit['image_url'])) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:8px;"><?php endif; ?>
          <input name="image_url" type="file" accept="image/*">
          <input type="hidden" name="image_old" value="<?= e($edit['image_url'] ?? '') ?>"></div>
        <div class="field"><label>Active</label><label><input type="checkbox" name="is_active" <?= !isset($edit['is_active'])||$edit['is_active']?'checked':'' ?>> Show in shop</label></div>
      </div>
      <div class="mt-3"><button class="btn"><i class="fa-solid fa-save"></i> Save</button>
        <a href="products.php" class="btn secondary">Cancel</a></div>
    </form>
  </div>
<?php else: ?>
  <form class="search-row" method="get">
    <div class="sb"><i class="fa-solid fa-magnifying-glass"></i><input name="q" value="<?= e($q) ?>" placeholder="Search products..."></div>
    <button class="btn secondary"><i class="fa-solid fa-filter"></i> Search</button>
    <?php if (can('products','add')): ?><a href="products.php?action=new" class="btn"><i class="fa-solid fa-plus"></i> Add Product</a><?php endif; ?>
  </form>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>#</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><?php if ($row['image_url']): ?><img src="<?= e(admin_img_src($row['image_url'])) ?>" class="thumb"><?php endif; ?></td>
          <td><b><?= e($row['Name']) ?></b></td>
          <td><?= e($row['cat_name'] ?? '-') ?></td>
          <td>৳<?= number_format((float)$row['price'],2) ?><?php if ($row['discount_price']!==null): ?><br><small class="text-muted">Disc: ৳<?= number_format((float)$row['discount_price'],2) ?></small><?php endif; ?></td>
          <td><?= (int)$row['stock'] ?></td>
          <td><span class="badge <?= $row['is_active']?'on':'off' ?>"><?= $row['is_active']?'Active':'Off' ?></span></td>
          <td class="row-actions">
            <?php if (can('products','edit')): ?><a href="products.php?action=edit&id=<?= (int)$row['id'] ?>" class="btn sm secondary"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
            <?php if (can('products','delete')): ?><a href="products.php?action=delete&id=<?= (int)$row['id'] ?>" class="btn sm danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="8" class="empty-state"><i class="fa-solid fa-box-open"></i><div>No products.</div></td></tr><?php endif; ?>
    </tbody></table></div>
  <?php if ($pages>1): ?>
    <div class="mt-3 text-center">
      <?php for ($i=1;$i<=$pages;$i++): ?>
        <a href="?p=<?= $i ?>&q=<?= urlencode($q) ?>" class="btn sm <?= $i===$page?'':'secondary' ?>" style="margin:0 2px;"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>
<?php include __DIR__.'/includes/layout_footer.php'; ?>
