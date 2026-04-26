<?php
/**
 * CityCareHub - User login.
 *
 * 1:1 port of the original BCC `login.php`, adapted to per-city databases.
 * Looks up the citizen in the ACTIVE CITY's `citycare_users` table, verifies
 * phone + password (plain-text to stay BCC-compatible), writes the same
 * session keys and 2-year cookies, plus a `user_city_slug` marker so the
 * session is valid only while that city is active.
 */
require_once __DIR__ . '/connection.php';

// Variable to hold error/success message
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone    = trim($_POST['phone']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($phone) || empty($password)) {
        $message = "Phone and password are required.";
    } elseif (!$conn) {
        $message = "Please choose a city first.";
    } else {
        $sql = "SELECT * FROM citycare_users WHERE phone = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $phone, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ($user['is_user_active'] == 1) {
                $citySlug = $_SESSION['city_slug'] ?? ($_COOKIE['city_slug'] ?? '');

                $_SESSION['user_id']         = $user['id'];
                $_SESSION['user_name']       = $user['full_name'];
                $_SESSION['user_image']      = $user['image'];
                $_SESSION['user_address']    = $user['address'];
                $_SESSION['user_phone']      = $user['phone'];
                $_SESSION['user_email']      = $user['email'];
                $_SESSION['is_user_active']  = $user['is_user_active'];
                $_SESSION['user_city_slug']  = $citySlug;

                $cookie_expiry = time() + (2 * 365 * 24 * 60 * 60); // 2 years
                setcookie('user_id',        (string)$user['id'],             $cookie_expiry, '/');
                setcookie('user_name',      (string)$user['full_name'],      $cookie_expiry, '/');
                setcookie('user_image',     (string)$user['image'],          $cookie_expiry, '/');
                setcookie('user_address',   (string)$user['address'],        $cookie_expiry, '/');
                setcookie('user_phone',     (string)$user['phone'],          $cookie_expiry, '/');
                setcookie('user_email',     (string)$user['email'],          $cookie_expiry, '/');
                setcookie('is_user_active', (string)$user['is_user_active'], $cookie_expiry, '/');
                setcookie('user_city_slug', $citySlug,                       $cookie_expiry, '/');

                $back = $citySlug
                    ? 'city.php?city=' . rawurlencode($citySlug)
                    : 'index.php';
                header("Location: " . $back);
                exit();
            } else {
                $message = "Your account is pending approval.";
            }
        } else {
            $message = "Invalid phone number or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        .popup-container { position:fixed; top:0; left:0; width:100vw; height:100vh;
            background:rgba(0,0,0,.6); display:flex; align-items:center;
            justify-content:center; z-index:9999; }
        .popup-content { background:#fff; padding:30px; border-radius:15px;
            box-shadow:0 10px 30px rgba(0,0,0,.25); text-align:center;
            font-family:'Segoe UI',sans-serif; animation:popupFadeIn .4s ease;
            max-width:500px; width:80%; }
        .popup-content h3 { color:#333; font-size:20px; margin-bottom:20px; }
        .popup-content p  { font-size:16px; color:#666; }
        .popup-content button { margin-top:20px; padding:10px 25px; background:#007bff;
            color:#fff; border:none; border-radius:8px; font-weight:700; cursor:pointer;
            transition:background-color .3s ease; }
        .popup-content button:hover { background:#0056b3; }
        @keyframes popupFadeIn { from { transform:scale(.8); opacity:0; }
                                 to   { transform:scale(1);  opacity:1; } }
    </style>
</head>
<body>
    <div id="popupMessage" class="popup-container" style="display:none;">
        <div class="popup-content">
            <h3>Notice</h3>
            <p id="popupText"></p>
            <button onclick="closePopup()">OK</button>
        </div>
    </div>

    <script>
        function showPopup(message) {
            document.getElementById("popupText").innerText = message;
            document.getElementById("popupMessage").style.display = "flex";
        }
        function closePopup() {
            document.getElementById("popupMessage").style.display = "none";
            <?php
                $back = !empty($_SESSION['city_slug'])
                    ? 'city.php?city=' . rawurlencode($_SESSION['city_slug'])
                    : 'index.php';
            ?>
            window.location.href = "<?= htmlspecialchars($back) ?>";
        }
        <?php if (!empty($message)): ?>
            showPopup("<?= htmlspecialchars($message, ENT_QUOTES) ?>");
        <?php endif; ?>
    </script>
</body>
</html>
