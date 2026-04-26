<?php
require_once __DIR__ . '/includes/admin_auth.php';

if (admin_is_logged_in()) { header('Location: dashboard.php'); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $pass  = trim($_POST['password'] ?? '');
    if ($phone === '' || $pass === '') $err = 'Phone and password are required.';
    else {
        $res = try_admin_login($phone, $pass);
        if ($res === true) { header('Location: dashboard.php'); exit; }
        else $err = $res;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - <?= APP_NAME ?></title>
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
      <div class="logo"><i class="fa-solid fa-user-shield"></i></div>
      <h3 style="margin:0;">Admin Login</h3>
      <p class="text-muted" style="margin:4px 0 0;font-size:13px;">Sign in to manage your city</p>
    </div>
    <?php if ($err): ?><div class="flash danger"><?= e($err) ?></div><?php endif; ?>
    <form method="post">
      <div class="field">
        <label>Phone / Mobile</label>
        <input name="phone" required autofocus>
      </div>
      <div class="field mt-3">
        <label>Password</label>
        <input id="pw" name="password" type="password" required>
      </div>
      <label style="display:block;margin-top:6px;font-size:12px;color:var(--muted);">
        <input type="checkbox" onclick="document.getElementById('pw').type=this.checked?'text':'password'"> Show password
      </label>
      <button class="btn w-100 mt-3"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
    </form>
    <hr>
    <div class="text-center">
      <a href="../register.php" style="font-size:13px;"><i class="fa-solid fa-plus-circle"></i> Register a new city</a>
      <span style="margin:0 8px;color:#d1d5db;">|</span>
      <a href="../index.php" style="font-size:13px;color:var(--muted);"><i class="fa-solid fa-arrow-left"></i> Back</a>
    </div>
  </div>
</div>
</body>
</html>
