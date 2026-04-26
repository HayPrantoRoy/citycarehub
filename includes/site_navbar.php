<?php
/**
 * Shared top navbar + city switcher + Hind Siliguri font for every
 * citizen-facing page (home, post, order, profile, info, ride_share,
 * available_rides, RideRequestList, cart, checkout, confirm, city.php).
 *
 * Requires connection.php (or includes/connection.php) to be loaded first
 * so $basic, $conn, $master and session helpers are available.
 *
 * Emits:
 *   - Google Fonts: Hind Siliguri (Bengali) + Poppins (Latin)
 *   - <nav class="navbar"> with logo, city brand, profile/login control
 *   - Pink gradient "city switcher" dropdown pill with position:fixed menu
 *   - switchCity() JS that navigates to the SAME page on a different city
 *     (?city=<slug>) WITHOUT any URL fragment.
 *   - profile / pending / choice popups and logout glue (same as city.php).
 */

if (!function_exists('city_url')) {
    require_once __DIR__ . '/config.php';
}

$__nav_basic       = $basic ?? [];
$__nav_userLogged  = function_exists('user_is_logged_in') ? user_is_logged_in() : false;
$__nav_userActive  = $__nav_userLogged ? (int)($_SESSION['is_user_active'] ?? 1) : 1;
$__nav_currentSlug = $_SESSION['city_slug'] ?? ($_COOKIE['city_slug'] ?? '');
$__nav_cities = [];
if (!empty($GLOBALS['master'])) {
    $rc = $GLOBALS['master']->query("SELECT city_slug, city_name FROM cities WHERE is_active = 1 ORDER BY city_name ASC");
    if ($rc) while ($row = $rc->fetch_assoc()) $__nav_cities[] = $row;
}
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* Bengali text automatically in Hind Siliguri; Latin stays in Poppins/site font. */
:lang(bn), .bn, .bangla, [data-lang="bn"] {
    font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif !important;
}
/* Range U+0980-U+09FF is the full Bengali unicode block. */
@font-face {
    font-family: 'Hind Siliguri';
    unicode-range: U+0980-U+09FF;
}
html, body { font-family: 'Poppins', 'Hind Siliguri', 'Noto Sans Bengali', system-ui, sans-serif; }
.navbar .brand-name span { font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif; }

/* ---- City switcher (pink gradient pill + floating menu) ---- */
.city-switcher-wrap { position:relative; display:inline-flex; }
.city-switcher-btn {
    display:inline-flex; align-items:center; gap:8px;
    padding:9px 16px; border:none; border-radius:24px; cursor:pointer;
    background:linear-gradient(135deg,#e91e63,#f06292); color:#fff;
    font-size:14px; font-weight:600; letter-spacing:.2px;
    box-shadow:0 4px 14px rgba(233,30,99,.35); transition:all .25s ease;
}
.city-switcher-btn:hover { transform:translateY(-1px); box-shadow:0 6px 18px rgba(233,30,99,.5); }
.city-switcher-btn .chev { transition:transform .25s; font-size:12px; }
.city-switcher-wrap.open .city-switcher-btn .chev { transform:rotate(180deg); }
/* Menu uses position:fixed so it can't be clipped by any ancestor. */
.city-switcher-menu {
    display:none; position:fixed;
    min-width:240px; max-height:340px; overflow-y:auto;
    background:#fff; border-radius:14px; border:1px solid #f0d6e0;
    box-shadow:0 16px 40px rgba(0,0,0,.2); z-index:2147483647; padding:6px;
    animation:cs-pop .18s ease-out;
}
.city-switcher-wrap.open .city-switcher-menu { display:block; }
.city-switcher-item {
    display:flex; align-items:center; gap:10px;
    padding:10px 14px; border-radius:10px; cursor:pointer; color:#333;
    font-size:14px; transition:background .15s; user-select:none;
    font-family:'Hind Siliguri','Poppins',sans-serif;
}
.city-switcher-item:hover { background:#fdf0f6; color:#e91e63; }
.city-switcher-item.active { background:linear-gradient(135deg,#e91e63,#f06292); color:#fff; font-weight:600; }
.city-switcher-item .pin { font-size:12px; opacity:.8; }
@keyframes cs-pop { from{opacity:0;transform:translateY(-4px);} to{opacity:1;transform:translateY(0);} }

/* Unified top navbar look (same as city.php's .navbar). Only applied if the
   page hasn't already loaded its own stronger rules. */
.navbar .right-content { display:flex; align-items:center; gap:10px; }
.navbar .city-switcher-wrap { margin-right:6px; }
</style>

<nav class="navbar">
    <div class="navbar-container">
        <div class="left-content">
            <div class="logo">
                <a href="<?= htmlspecialchars(city_url('city.php')) ?>">
                    <img src="img/logo.png" alt="Logo">
                </a>
            </div>
            <div class="brand-name">
                <?= htmlspecialchars($__nav_basic['city_name'] ?? 'City') ?> City Care<br>
                <span><?= htmlspecialchars($__nav_basic['city_name_bn'] ?? '') ?></span>
            </div>
        </div>
        <div class="right-content">
            <?php if (count($__nav_cities) > 0): ?>
            <div class="city-switcher-wrap" id="cityswitch">
                <button type="button" class="city-switcher-btn" id="citySwitchBtn" onclick="toggleCitySwitch(event)">
                    <i class="fa-solid fa-location-dot"></i>
                    <span><?= htmlspecialchars($__nav_basic['city_name'] ?? 'Choose City') ?></span>
                    <i class="fa-solid fa-chevron-down chev"></i>
                </button>
                <div class="city-switcher-menu" id="citySwitchMenu">
                    <?php foreach ($__nav_cities as $__c): ?>
                        <div class="city-switcher-item <?= $__c['city_slug'] === $__nav_currentSlug ? 'active' : '' ?>"
                             onclick="switchCity('<?= htmlspecialchars($__c['city_slug']) ?>')">
                            <i class="fa-solid fa-city pin"></i>
                            <span><?= htmlspecialchars($__c['city_name']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($__nav_userLogged && $__nav_userActive === 1): ?>
                <div class="profile-info" onclick="showProfilePopup()">
                    <img src="<?= htmlspecialchars(!empty($_SESSION['user_image']) ? $_SESSION['user_image'] : 'img/blank_user.png') ?>"
                         alt="User Image" class="user-img" onerror="this.src='img/blank_user.png'">
                    <span><?= htmlspecialchars(explode(' ', $_SESSION['user_name'] ?? 'User')[0]) ?></span>
                </div>
            <?php elseif ($__nav_userLogged && $__nav_userActive === 0): ?>
                <a href="#" class="register-btn"
                   onclick="event.preventDefault(); document.getElementById('pendingPopup').style.display='flex';">
                    <img src="img/user.png" alt="Icon" class="btn-icon" width="20px"> Pending...
                </a>
            <?php else: ?>
                <a href="#" class="register-btn" onclick="event.preventDefault(); showLoginOrRegister();">
                    <img src="img/user.png" alt="Icon" class="btn-icon" width="20px"> Profile
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Pending-approval popup -->
<div id="pendingPopup" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);justify-content:center;align-items:center;z-index:99999;">
    <div style="background:#fff;padding:20px 30px;border-radius:10px;position:relative;text-align:center;max-width:350px;width:90%;box-shadow:0 10px 25px rgba(0,0,0,.2);">
        <span onclick="document.getElementById('pendingPopup').style.display='none';" style="position:absolute;top:10px;right:15px;cursor:pointer;font-size:24px;font-weight:bold;">&times;</span>
        <h3 style="margin:0 0 10px;">Pending Approval</h3>
        <p>Your account is still pending approval.<br>Please wait for admin verification.</p>
    </div>
</div>

<!-- Profile popup (logged-in menu) -->
<div class="overlay" id="overlay" onclick="closeProfilePopup()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:99990;"></div>
<div class="profile-popup" id="profilePopup" style="display:none;position:fixed;right:24px;top:72px;background:#fff;border-radius:14px;box-shadow:0 16px 40px rgba(0,0,0,.18);padding:18px;min-width:220px;z-index:99991;">
    <div style="display:flex;justify-content:flex-end;"><span onclick="closeProfilePopup()" style="cursor:pointer;font-size:22px;">&times;</span></div>
    <button onclick="window.location.href='<?= htmlspecialchars(city_url('profile.php')) ?>'" style="width:100%;padding:10px;border:none;border-radius:8px;background:linear-gradient(135deg,#e91e63,#f06292);color:#fff;font-weight:600;margin-bottom:8px;cursor:pointer;">Explore Profile</button>
    <button onclick="window.location.href='<?= htmlspecialchars(city_url('logout.php')) ?>'" style="width:100%;padding:10px;border:none;border-radius:8px;background:#f1f3f5;color:#333;font-weight:600;cursor:pointer;">Log Out</button>
</div>

<!-- Login / Register choice popup -->
<div class="popup-overlay" id="choicePopup" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:99995;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:18px;padding:26px;max-width:380px;width:90%;box-shadow:0 20px 50px rgba(0,0,0,.2);text-align:center;position:relative;">
        <span onclick="closeAllPopups()" style="position:absolute;top:10px;right:16px;cursor:pointer;font-size:24px;">&times;</span>
        <h3 style="margin-top:0;color:#e91e63;">Welcome!</h3>
        <p>Please login or register to continue.</p>
        <div style="display:flex;gap:10px;justify-content:center;margin-top:16px;">
            <a href="<?= htmlspecialchars(city_url('login.php')) ?>" style="padding:10px 22px;border-radius:24px;background:#fff;border:2px solid #e91e63;color:#e91e63;text-decoration:none;font-weight:600;">Login</a>
            <a href="<?= htmlspecialchars(city_url('city.php')) ?>#register" style="padding:10px 22px;border-radius:24px;background:linear-gradient(135deg,#e91e63,#f06292);color:#fff;text-decoration:none;font-weight:600;">Register Now</a>
        </div>
    </div>
</div>

<script>
/* ---- City switcher JS ---- */
function positionCityMenu(){
    var btn  = document.getElementById('citySwitchBtn');
    var menu = document.getElementById('citySwitchMenu');
    if (!btn || !menu) return;
    var r = btn.getBoundingClientRect();
    var menuW = Math.max(menu.offsetWidth, 240);
    var left  = Math.min(r.right - menuW, window.innerWidth - menuW - 8);
    if (left < 8) left = 8;
    menu.style.top  = (r.bottom + 8) + 'px';
    menu.style.left = left + 'px';
    menu.style.minWidth = Math.max(r.width, 240) + 'px';
}
function toggleCitySwitch(e){
    if (e) e.stopPropagation();
    var wrap = document.getElementById('cityswitch');
    if (!wrap) return;
    wrap.classList.toggle('open');
    if (wrap.classList.contains('open')) positionCityMenu();
}
/* Stay on the SAME page when switching cities; just change ?city=<slug>.
   Hash is always stripped. */
function switchCity(slug){
    if (!slug) return;
    var d = new Date(); d.setTime(d.getTime() + 365*24*60*60*1000);
    document.cookie = 'city_slug=' + encodeURIComponent(slug) + ';expires=' + d.toUTCString() + ';path=/';
    var url = new URL(window.location.href);
    url.searchParams.set('city', slug);
    url.hash = '';
    window.location.assign(url.pathname + url.search);
}
document.addEventListener('click', function(e){
    var sw = document.getElementById('cityswitch');
    if (sw && !sw.contains(e.target)) sw.classList.remove('open');
});
window.addEventListener('resize', function(){
    var sw = document.getElementById('cityswitch');
    if (sw && sw.classList.contains('open')) positionCityMenu();
});
window.addEventListener('scroll', function(){
    var sw = document.getElementById('cityswitch');
    if (sw && sw.classList.contains('open')) positionCityMenu();
}, true);

/* ---- Profile popup / login popup glue ---- */
function showProfilePopup(){
    var o = document.getElementById('overlay'), p = document.getElementById('profilePopup');
    if (o) o.style.display = 'block';
    if (p) p.style.display = 'block';
}
function closeProfilePopup(){
    var o = document.getElementById('overlay'), p = document.getElementById('profilePopup');
    if (o) o.style.display = 'none';
    if (p) p.style.display = 'none';
}
function showLoginOrRegister(){
    var c = document.getElementById('choicePopup');
    if (c) c.style.display = 'flex';
}
function closeAllPopups(){
    ['choicePopup','overlay','profilePopup','pendingPopup'].forEach(function(id){
        var el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });
}
function logout(){ window.location.href = '<?= htmlspecialchars(city_url('logout.php')) ?>'; }
</script>
