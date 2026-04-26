<?php
/**
 * CityCareHub - City Registration
 * Creates a new row in cities + a dedicated citycare_city{id} database
 * with all tables, views and seed data.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/connection.php';
require_once __DIR__ . '/includes/city_bootstrap.php';

if (!$master) {
    die('Master database is not installed. Run <a href="install.php">install.php</a> first.');
}

$errors = [];
$success = false;

function upload_image($field, $dest_dir) {
    if (empty($_FILES[$field]) || !is_uploaded_file($_FILES[$field]['tmp_name'])) return '';
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','gif','webp'])) return '';
    if (!is_dir($dest_dir)) mkdir($dest_dir, 0777, true);
    $name = time() . '_' . uniqid() . '.' . $ext;
    $path = $dest_dir . '/' . $name;
    if (move_uploaded_file($_FILES[$field]['tmp_name'], $path)) {
        return str_replace(__DIR__ . DIRECTORY_SEPARATOR, '', $path);
    }
    return '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $city_name   = trim($_POST['city_name']    ?? '');
    $city_name_bn= trim($_POST['city_name_bn'] ?? '');
    $owner_name  = trim($_POST['owner_name']   ?? '');
    $owner_phone = trim($_POST['owner_phone']  ?? '');
    $owner_email = trim($_POST['owner_email']  ?? '');
    $owner_pass  = trim($_POST['owner_password'] ?? '');
    $address     = trim($_POST['address']      ?? '');
    $lat         = trim($_POST['lat']          ?? '');
    $lng         = trim($_POST['lng']          ?? '');
    $theme       = trim($_POST['theme_color']  ?? '#e91e63');
    $description = trim($_POST['description']  ?? '');

    if ($city_name === '')    $errors[] = 'City name is required.';
    if ($owner_name === '')   $errors[] = 'Owner name is required.';
    if ($owner_phone === '')  $errors[] = 'Owner phone is required.';
    if (strlen($owner_pass) < 4) $errors[] = 'Password must be at least 4 characters.';

    $slug = slugify($city_name);

    // Uniqueness
    if (!$errors) {
        $phone_esc = $master->real_escape_string($owner_phone);
        $slug_esc  = $master->real_escape_string($slug);
        $r = $master->query("SELECT id FROM cities WHERE owner_phone='$phone_esc' OR city_slug='$slug_esc' LIMIT 1");
        if ($r && $r->num_rows) $errors[] = 'A city with this phone number or slug already exists.';
    }

    if (!$errors) {
        $logo   = upload_image('logo',        __DIR__ . '/uploads/cities');
        $cover  = upload_image('cover_image', __DIR__ . '/uploads/cities');

        $pass_hash = password_hash($owner_pass, PASSWORD_DEFAULT);
        $stmt = $master->prepare("INSERT INTO cities
            (city_name, city_name_bn, city_slug, db_name, owner_name, owner_phone, owner_email, owner_password,
             address, lat, lng, logo, cover_image, theme_color, description, role_id, is_active)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)");
        $db_name_placeholder = 'pending';
        $latN = $lat !== '' ? $lat : null;
        $lngN = $lng !== '' ? $lng : null;
        $role_id = 1;
        $stmt->bind_param('sssssssssssssssi',
            $city_name, $city_name_bn, $slug, $db_name_placeholder,
            $owner_name, $owner_phone, $owner_email, $pass_hash,
            $address, $latN, $lngN, $logo, $cover, $theme, $description,
            $role_id
        );
        if ($stmt->execute()) {
            $city_id = $stmt->insert_id;

            // Build the city database
            [$db_name, $ok, $msg] = bootstrap_city_db($city_id, [
                'city_name'    => $city_name,
                'city_name_bn' => $city_name_bn,
                'owner_name'   => $owner_name,
                'owner_phone'  => $owner_phone,
                'owner_email'  => $owner_email,
                'address'      => $address,
                'lat'          => $latN,
                'lng'          => $lngN,
                'logo'         => $logo,
                'cover_image'  => $cover,
                'theme_color'  => $theme,
                'description'  => $description,
            ]);

            // Update master.cities.db_name
            if ($ok) {
                $master->query("UPDATE cities SET db_name='" . $master->real_escape_string($db_name) . "' WHERE id=$city_id");
                $success = true;
                flash_set('success', 'City "' . e($city_name) . '" created. You can now log into the Admin panel.');
            } else {
                $errors[] = 'City row created (#' . $city_id . ') but DB bootstrap failed: ' . $msg;
            }
        } else {
            $errors[] = 'Insert failed: ' . $master->error;
        }
    }
}

$page_title = 'Register Your City';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($page_title) ?> | CityCareHub</title>
<link rel="icon" type="image/x-icon" href="img/logo.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>
  :root{--brand:#e91e63;--brand-2:#8e24aa;--ink:#0f172a;--ink-2:#475569;--line:#e5e7eb;--bg:#f6f7fb;}
  *{box-sizing:border-box}
  html,body{margin:0}
  body{font-family:'Inter','Segoe UI',system-ui,sans-serif;background:
        radial-gradient(1200px 600px at -10% -20%,rgba(233,30,99,.12),transparent 60%),
        radial-gradient(900px 500px at 110% 120%,rgba(142,36,170,.10),transparent 60%),
        var(--bg);min-height:100vh;color:var(--ink);}
  .shell{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:28px 14px;}
  .card-box{width:100%;max-width:760px;background:#fff;border:1px solid var(--line);border-radius:22px;
            padding:28px 28px 24px;box-shadow:0 20px 60px rgba(15,23,42,.08);}
  h2{margin:8px 0 6px;font-weight:700}
  .text-muted{color:var(--ink-2)}
  .form-field{margin-bottom:12px}
  .form-field label{display:block;font-weight:600;margin-bottom:6px;color:var(--ink);font-size:14px}
  .input-icon{position:relative}
  .input-icon i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8}
  .input-icon input,.input-icon textarea{
      width:100%;padding:12px 14px 12px 40px;border:1.5px solid var(--line);border-radius:12px;
      background:#fafbff;font-size:14px;outline:none;transition:.2s;
  }
  .input-icon input:focus,.input-icon textarea:focus{border-color:var(--brand);background:#fff;box-shadow:0 0 0 3px rgba(233,30,99,.15)}
  .brand-btn{background:linear-gradient(135deg,var(--brand),var(--brand-2));color:#fff;border:0;padding:12px 18px;border-radius:12px;font-weight:600;cursor:pointer;transition:.2s;display:block;width:100%;text-align:center}
  .brand-btn:hover{transform:translateY(-1px);box-shadow:0 10px 24px rgba(142,36,170,.25)}
  .flash.danger{background:#fee2e2;color:#b91c1c;border:1px solid #fecaca;padding:10px 12px;border-radius:10px;margin-bottom:10px;font-size:14px}
  .alert-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0;padding:12px 14px;border-radius:10px}
  .logo-badge{width:64px;height:64px;margin:0 auto 6px;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--brand),var(--brand-2));color:#fff;font-size:28px;}
  .divider{height:1px;background:var(--line);margin:14px 0 16px}
</style>
</head>
<body>
<div class="shell">
  <div class="card-box">
    <div class="text-center mb-3">
      <div class="logo-badge"><i class="fa-solid fa-city"></i></div>
      <h2 class="mt-2 mb-1">Register Your City</h2>
      <p class="text-muted mb-0">Add your city to CityCareHub. A dedicated database will be created for it.</p>
    </div>
    <div class="divider"></div>

    <?php foreach ($errors as $err): ?>
      <div class="flash danger"><?= e($err) ?></div>
    <?php endforeach; ?>

    <?php if ($success): ?>
      <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i> City registered successfully.
        <a href="Admin/index.php" class="btn btn-sm brand-btn ms-2">Go to Admin Login</a>
        <a href="index.php" class="btn btn-sm btn-outline-secondary ms-1">Back to Home</a>
      </div>
    <?php else: ?>
    <form method="post" enctype="multipart/form-data" autocomplete="off">
      <div class="row g-2">
        <div class="col-md-6">
          <div class="form-field">
            <label>City Name (English)</label>
            <div class="input-icon"><i class="fa-solid fa-city"></i>
              <input name="city_name" required placeholder="e.g. Birganj">
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-field">
            <label>City Name (Bangla)</label>
            <div class="input-icon"><i class="fa-solid fa-language"></i>
              <input name="city_name_bn" placeholder="বীরগঞ্জ">
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-field">
            <label>Owner / Admin Name</label>
            <div class="input-icon"><i class="fa-solid fa-user"></i>
              <input name="owner_name" required>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-field">
            <label>Owner Phone (login username)</label>
            <div class="input-icon"><i class="fa-solid fa-phone"></i>
              <input name="owner_phone" required>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-field">
            <label>Owner Email</label>
            <div class="input-icon"><i class="fa-solid fa-envelope"></i>
              <input name="owner_email" type="email">
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-field">
            <label>Admin Password</label>
            <div class="input-icon"><i class="fa-solid fa-lock"></i>
              <input name="owner_password" type="password" required>
            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="form-field">
            <label>City Address</label>
            <div class="input-icon"><i class="fa-solid fa-location-dot"></i>
              <input name="address" placeholder="Upazila, District">
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-field">
            <label>Latitude</label>
            <div class="input-icon"><i class="fa-solid fa-map-location"></i>
              <input name="lat" id="lat" placeholder="e.g. 25.85672">
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-field">
            <label>Longitude</label>
            <div class="input-icon"><i class="fa-solid fa-map-location-dot"></i>
              <input name="lng" id="lng" placeholder="e.g. 88.65499">
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-field">
            <label>Theme Color</label>
            <div class="input-icon"><i class="fa-solid fa-palette"></i>
              <input name="theme_color" type="color" value="#e91e63" style="padding-left:40px;height:48px;">
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-field">
            <label>City Logo</label>
            <div class="input-icon"><i class="fa-solid fa-image"></i>
              <input name="logo" type="file" accept="image/*">
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-field">
            <label>Cover Image</label>
            <div class="input-icon"><i class="fa-solid fa-images"></i>
              <input name="cover_image" type="file" accept="image/*">
            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="form-field">
            <label>Description</label>
            <div class="input-icon"><i class="fa-solid fa-pen"></i>
              <textarea name="description" rows="3" placeholder="About your city..."></textarea>
            </div>
          </div>
        </div>
      </div>

      <button type="button" class="btn btn-outline-secondary w-100 mb-2" onclick="detectLocation()">
        <i class="fa-solid fa-location-crosshairs"></i> Auto-detect my location
      </button>
      <button type="submit" class="brand-btn w-100">
        <i class="fa-solid fa-circle-plus"></i> Register City
      </button>
      <p class="text-center mt-3 mb-0">
        <a href="index.php" class="text-muted"><i class="fa-solid fa-arrow-left"></i> Back to home</a>
      </p>
    </form>
    <?php endif; ?>
</div>
</div>

<script>
function detectLocation() {
  if (!navigator.geolocation) return alert('Geolocation not supported.');
  navigator.geolocation.getCurrentPosition(
    p => { document.getElementById('lat').value = p.coords.latitude.toFixed(6);
           document.getElementById('lng').value = p.coords.longitude.toFixed(6); },
    e => alert('Location error: ' + e.message)
  );
}
</script>
</body>
</html>
