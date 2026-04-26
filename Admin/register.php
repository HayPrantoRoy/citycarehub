<?php
/**
 * Self-registration page for Riders / Delivery staff.
 * They can only register under an existing, active city.
 */
require_once __DIR__ . '/includes/admin_auth.php';
require_once __DIR__ . '/includes/helpers.php';

$err = ''; $ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $master;
    $city_id = (int)($_POST['city_id'] ?? 0);
    $name    = trim($_POST['name']      ?? '');
    $phone   = trim($_POST['mobile_no'] ?? '');
    $pass    = trim($_POST['password']  ?? '');
    $type    = $_POST['type']           ?? 'Rider';
    $shift   = $_POST['prefered_shift'] ?? 'Day';
    $addr    = trim($_POST['address']   ?? '');

    if (!$city_id || $name === '' || $phone === '' || strlen($pass) < 4) {
        $err = 'Fill all required fields (password min 4 chars).';
    } else {
        $cr = $master->query("SELECT db_name FROM cities WHERE id=$city_id AND is_active=1 LIMIT 1");
        $city = $cr ? $cr->fetch_assoc() : null;
        if (!$city) $err = 'City not found.';
        else {
            $cdb = db_connect($city['db_name']);
            if (!$cdb) $err = 'Could not connect to city DB.';
            else {
                $p = $cdb->real_escape_string($phone);
                $ex = $cdb->query("SELECT id FROM city_staff WHERE mobile_no='$p' LIMIT 1");
                if ($ex && $ex->num_rows) $err = 'A staff account with that phone already exists.';
                else {
                    $image = '';
                    if (!empty($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
                        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                            $dir = __DIR__ . '/../uploads/users';
                            if (!is_dir($dir)) @mkdir($dir, 0777, true);
                            $fname = time() . '_' . uniqid() . '.' . $ext;
                            if (move_uploaded_file($_FILES['image']['tmp_name'], $dir . '/' . $fname)) {
                                $image = 'uploads/users/' . $fname;
                            }
                        }
                    }
                    $hash = password_hash($pass, PASSWORD_DEFAULT);
                    $stmt = $cdb->prepare("INSERT INTO city_staff (name, mobile_no, password, address, type, prefered_shift, image, is_available, is_active) VALUES (?,?,?,?,?,?,?,1,1)");
                    $stmt->bind_param('sssssss', $name, $phone, $hash, $addr, $type, $shift, $image);
                    if ($stmt->execute()) $ok = true;
                    else $err = 'Could not create account.';
                }
            }
        }
    }
}

// Active cities
global $master;
$cities = [];
if ($master) {
    $r = $master->query("SELECT id, city_name FROM cities WHERE is_active=1 ORDER BY city_name");
    if ($r) while ($row = $r->fetch_assoc()) $cities[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register as Rider - <?= APP_NAME ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap">
<link rel="stylesheet" href="assets/admin.css">
<script src="assets/image-resize.js" defer></script>
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="brand-head">
      <div class="logo"><i class="fa-solid fa-motorcycle"></i></div>
      <h3 style="margin:0;">Join as Rider / Delivery</h3>
      <p class="text-muted" style="margin:4px 0 0;font-size:13px;">Create a staff account for your city</p>
    </div>

    <?php if ($ok): ?>
      <div class="flash success">
        <i class="fa-solid fa-circle-check"></i> Account created. You can now log in.
      </div>
      <a href="index.php" class="btn w-100"><i class="fa-solid fa-right-to-bracket"></i> Go to Login</a>
    <?php else: ?>
      <?php if ($err): ?><div class="flash danger"><?= e($err) ?></div><?php endif; ?>
      <form method="post" enctype="multipart/form-data">
        <div class="field"><label>City</label>
          <select name="city_id" required>
            <option value="">-- Choose your city --</option>
            <?php foreach ($cities as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['city_name']) ?></option><?php endforeach; ?>
          </select></div>
        <div class="field mt-2"><label>Full Name</label><input name="name" required></div>
        <div class="field mt-2"><label>Mobile Number</label><input name="mobile_no" required></div>
        <div class="field mt-2"><label>Password</label><input name="password" type="password" required></div>
        <div class="field mt-2"><label>Type</label>
          <select name="type"><option>Rider</option><option>Delivery</option></select></div>
        <div class="field mt-2"><label>Preferred Shift</label>
          <select name="prefered_shift"><option>Day</option><option>Night</option><option>Both</option></select></div>
        <div class="field mt-2"><label>Address</label><input name="address"></div>
        <div class="field mt-2"><label>Profile Photo</label><input name="image" type="file" accept="image/*"></div>
        <button class="btn w-100 mt-3"><i class="fa-solid fa-user-plus"></i> Create Account</button>
      </form>
      <p class="text-center mt-3" style="font-size:13px;">
        Already have an account? <a href="index.php">Login</a>
      </p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
