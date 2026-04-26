<?php
/**
 * CityCareHub - User / Profile registration.
 *
 * This is a 1:1 port of the original BCC `register.php` system, adapted to
 * the multi-city model:
 *   - uses the ACTIVE CITY's database (`$conn`) via connection.php
 *   - writes into that city's own `citycare_users` table
 *   - stamps the session/cookie with `user_city_slug` so auth stays scoped
 *     to the city the user registered in
 *
 * Flow mirrors BCC exactly: duplicate-phone check, image upload to
 * /uploads/, INSERT with is_user_active = 1, full session + 2-year cookie
 * set, redirect back to the city page. Error popup on failure.
 *
 * The developer / city-owner onboarding is a DIFFERENT file: register.php.
 */
require_once __DIR__ . '/connection.php';

$showPopup    = false;
$popupMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['full_name'] ?? '';
    $address  = $_POST['address']   ?? '';
    $phone    = $_POST['phone']     ?? '';
    $email    = $_POST['email']     ?? '';
    $password = $_POST['password']  ?? '';

    $is_user_active = 1;

    $imageName = $_FILES['image']['name']     ?? '';
    $imageTmp  = $_FILES['image']['tmp_name'] ?? '';
    $imagePath = 'uploads/' . time() . '_' . basename($imageName);

    if (!file_exists(__DIR__ . '/uploads')) {
        mkdir(__DIR__ . '/uploads', 0777, true);
    }

    if (!$conn) {
        $showPopup = true;
        $popupMessage = 'Please choose a city first.';
    } else {
        $checkSql  = "SELECT id FROM citycare_users WHERE phone = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("s", $phone);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $showPopup = true;
            $popupMessage = "This phone number is already registered in this city. Please use a different number.";
        } else {
            if (move_uploaded_file($imageTmp, __DIR__ . '/' . $imagePath)) {
                $sql = "INSERT INTO citycare_users (full_name, address, phone, email, password, image, is_user_active)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssi", $fullName, $address, $phone, $email, $password, $imagePath, $is_user_active);

                if ($stmt->execute()) {
                    $newUserId = $conn->insert_id;
                    $citySlug  = $_SESSION['city_slug'] ?? ($_COOKIE['city_slug'] ?? '');

                    // Session (same keys BCC uses, plus city scope).
                    $_SESSION['user_id']         = $newUserId;
                    $_SESSION['user_name']       = $fullName;
                    $_SESSION['user_image']      = $imagePath;
                    $_SESSION['user_address']    = $address;
                    $_SESSION['user_phone']      = $phone;
                    $_SESSION['user_email']      = $email;
                    $_SESSION['is_user_active']  = $is_user_active;
                    $_SESSION['user_city_slug']  = $citySlug;

                    // Cookies (2 years).
                    $cookie_expiry = time() + (2 * 365 * 24 * 60 * 60);
                    setcookie('user_id',        (string)$newUserId,      $cookie_expiry, '/');
                    setcookie('user_name',      $fullName,               $cookie_expiry, '/');
                    setcookie('user_image',     $imagePath,              $cookie_expiry, '/');
                    setcookie('user_address',   $address,                $cookie_expiry, '/');
                    setcookie('user_phone',     $phone,                  $cookie_expiry, '/');
                    setcookie('user_email',     $email,                  $cookie_expiry, '/');
                    setcookie('is_user_active', (string)$is_user_active, $cookie_expiry, '/');
                    setcookie('user_city_slug', $citySlug,               $cookie_expiry, '/');

                    $back = $citySlug
                        ? 'city.php?city=' . rawurlencode($citySlug)
                        : 'index.php';
                    header("Location: " . $back);
                    exit();
                } else {
                    $showPopup = true;
                    $popupMessage = "Error inserting user: " . $stmt->error;
                }
            } else {
                $showPopup = true;
                $popupMessage = "Failed to upload image.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration</title>
    <style>
        body { margin:0; font-family:'Segoe UI',sans-serif; background:#f9f9f9; }
        .popup { position:fixed; top:0; left:0; width:100vw; height:100vh;
                 background:rgba(0,0,0,.55); display:flex; justify-content:center;
                 align-items:center; z-index:9999; }
        .popup-content { background:linear-gradient(135deg,#fff,#f1f1f1);
                         border:2px solid #e91e63; border-radius:20px; padding:40px;
                         width:90%; max-width:400px; box-shadow:0 20px 50px rgba(0,0,0,.2);
                         text-align:center; animation:slideUp .4s ease; }
        .popup-content h2 { color:#e91e63; margin-bottom:15px; font-size:26px; }
        .popup-content p { font-size:16px; color:#444; }
        .popup-content button { margin-top:25px; padding:12px 30px; background:#e91e63;
                                color:#fff; font-size:16px; border:none; border-radius:30px;
                                cursor:pointer; transition:all .3s ease; }
        .popup-content button:hover { background:#d81b60; transform:scale(1.05); }
        @keyframes slideUp { from { transform:translateY(60px); opacity:0; }
                             to   { transform:translateY(0);    opacity:1; } }
    </style>
</head>
<body>
<?php if ($showPopup): ?>
<?php
    $back = !empty($_SESSION['city_slug'])
        ? 'city.php?city=' . rawurlencode($_SESSION['city_slug'])
        : 'index.php';
?>
<div class="popup" id="popup">
    <div class="popup-content">
        <h2>Registration Error</h2>
        <p><?= htmlspecialchars($popupMessage) ?></p>
        <button onclick="window.location.href='<?= htmlspecialchars($back) ?>'">Close</button>
    </div>
</div>
<?php endif; ?>
</body>
</html>
