<?php
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';
require_admin('basic_info');
$db = admin_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && can('basic_info', 'edit')) {
    $logo  = admin_upload_image('logo',        'cities') ?: ($_POST['logo_old']  ?? '');
    $cover = admin_upload_image('cover_image', 'cities') ?: ($_POST['cover_old'] ?? '');
    $latN  = $_POST['lat'] !== '' ? $_POST['lat'] : null;
    $lngN  = $_POST['lng'] !== '' ? $_POST['lng'] : null;
    $ambCat = $_POST['ambulance_category_id'] !== '' ? (int)$_POST['ambulance_category_id'] : null;

    // Make sure the row exists (first-time admin edit)
    $db->query("INSERT INTO basic_info (city_name) SELECT 'Untitled' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM basic_info)");

    $stmt = $db->prepare(
        "UPDATE basic_info SET
            city_name=?, city_name_bn=?, owner_name=?, mobile=?, email=?, address=?,
            logo=?, cover_image=?, lat=?, lng=?, theme_color=?, description=?,
            hotline_number=?, fire_number=?, police_number=?, ambulance_category_id=?,
            play_store_link=?, updated_at=NOW()
         WHERE id = (SELECT id FROM (SELECT MIN(id) id FROM basic_info) t)"
    );
    // 17 placeholders: 8 s, 2 d (lat/lng), 2 s (color/desc), 3 s (hotline/fire/police), 1 i, 1 s
    $stmt->bind_param(
        'ssssssssddsssssis',
        $_POST['city_name'], $_POST['city_name_bn'], $_POST['owner_name'],
        $_POST['mobile'], $_POST['email'], $_POST['address'],
        $logo, $cover, $latN, $lngN, $_POST['theme_color'], $_POST['description'],
        $_POST['hotline_number'], $_POST['fire_number'], $_POST['police_number'],
        $ambCat, $_POST['play_store_link']
    );
    $stmt->execute();
    flash_set('success', 'City info updated.');
    header('Location: basic_info.php'); exit;
}

$info = [
    'city_name'=>'','city_name_bn'=>'','owner_name'=>'','mobile'=>'','email'=>'',
    'address'=>'','logo'=>'','cover_image'=>'','lat'=>'','lng'=>'',
    'theme_color'=>'#e91e63','description'=>'',
    'hotline_number'=>'','fire_number'=>'999','police_number'=>'999',
    'ambulance_category_id'=>'','play_store_link'=>'',
];
$r = $db->query("SELECT * FROM basic_info LIMIT 1");
if ($r && $row = $r->fetch_assoc()) $info = array_merge($info, $row);

$cats = [];
$r = $db->query("SELECT id,name FROM cty_category WHERE is_active=1 ORDER BY name");
if ($r) while ($row = $r->fetch_assoc()) $cats[] = $row;

$page_slug='basic_info'; $page_title='City Information';
include __DIR__ . '/includes/layout_header.php';
?>
<div class="card">
  <form method="post" enctype="multipart/form-data">
    <div class="form-grid">
      <div class="field"><label>City Name (English)</label>
        <input name="city_name" value="<?= e($info['city_name']) ?>" required></div>
      <div class="field"><label>City Name (Bangla)</label>
        <input name="city_name_bn" value="<?= e($info['city_name_bn']) ?>"></div>
      <div class="field"><label>Owner / Admin</label>
        <input name="owner_name" value="<?= e($info['owner_name']) ?>"></div>
      <div class="field"><label>Phone</label>
        <input name="mobile" value="<?= e($info['mobile']) ?>"></div>
      <div class="field"><label>Email</label>
        <input name="email" type="email" value="<?= e($info['email']) ?>"></div>
      <div class="field"><label>Theme Color</label>
        <input name="theme_color" type="color" value="<?= e($info['theme_color'] ?: '#e91e63') ?>"></div>
      <div class="field full"><label>Address</label>
        <input name="address" value="<?= e($info['address']) ?>"></div>
      <div class="field"><label>Latitude</label>
        <input name="lat" value="<?= e($info['lat']) ?>"></div>
      <div class="field"><label>Longitude</label>
        <input name="lng" value="<?= e($info['lng']) ?>"></div>
      <div class="field"><label>Logo</label>
        <?php if ($info['logo']): ?><img src="<?= e(admin_img_url($info['logo'], 'cities')) ?>" style="width:60px;height:60px;border-radius:8px;object-fit:cover;margin-bottom:4px;"><?php endif; ?>
        <input name="logo" type="file" accept="image/*">
        <input type="hidden" name="logo_old" value="<?= e($info['logo']) ?>"></div>
      <div class="field"><label>Cover Image</label>
        <?php if ($info['cover_image']): ?><img src="<?= e(admin_img_url($info['cover_image'], 'cities')) ?>" style="width:120px;height:60px;border-radius:8px;object-fit:cover;margin-bottom:4px;"><?php endif; ?>
        <input name="cover_image" type="file" accept="image/*">
        <input type="hidden" name="cover_old" value="<?= e($info['cover_image']) ?>"></div>
      <div class="field full"><label>Description</label>
        <textarea name="description" rows="3"><?= e($info['description']) ?></textarea></div>
    </div>

    <h4 class="mt-4"><i class="fa-solid fa-phone-volume"></i> Emergency / Hotline</h4>
    <div class="form-grid">
      <div class="field"><label>Hotline (main service)</label>
        <input name="hotline_number" value="<?= e($info['hotline_number']) ?>" placeholder="+8801XXXXXXXXX"></div>
      <div class="field"><label>Fire Service</label>
        <input name="fire_number" value="<?= e($info['fire_number']) ?>"></div>
      <div class="field"><label>Police</label>
        <input name="police_number" value="<?= e($info['police_number']) ?>"></div>
      <div class="field"><label>Ambulance Category (listings)</label>
        <select name="ambulance_category_id">
          <option value="">-- None --</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (int)$info['ambulance_category_id']===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="field full"><label>Play Store Link</label>
        <input name="play_store_link" value="<?= e($info['play_store_link']) ?>" placeholder="https://play.google.com/store/apps/details?id=..."></div>
    </div>

    <?php if (can('basic_info','edit')): ?>
      <button class="btn mt-3"><i class="fa-solid fa-save"></i> Save</button>
    <?php endif; ?>
  </form>
</div>
<?php include __DIR__ . '/includes/layout_footer.php'; ?>
