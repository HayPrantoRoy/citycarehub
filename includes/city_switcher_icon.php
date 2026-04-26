<?php
/**
 * Minimal floating city switcher icon.
 * Shows a small icon that opens a dropdown to switch cities.
 * Does NOT interfere with the page's existing navbar design.
 */
if (!function_exists('city_url')) {
    require_once __DIR__ . '/config.php';
}

$__cs_currentSlug = $_SESSION['city_slug'] ?? ($_COOKIE['city_slug'] ?? '');
$__cs_cities = [];
if (!empty($GLOBALS['master'])) {
    $rc = $GLOBALS['master']->query("SELECT city_slug, city_name FROM cities WHERE is_active = 1 ORDER BY city_name ASC");
    if ($rc) while ($row = $rc->fetch_assoc()) $__cs_cities[] = $row;
}
$__cs_currentCity = '';
foreach ($__cs_cities as $c) {
    if ($c['city_slug'] === $__cs_currentSlug) { $__cs_currentCity = $c['city_name']; break; }
}
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* Bengali font for all Bengali text */
:lang(bn), .bn, .bangla { font-family: 'Hind Siliguri', sans-serif !important; }

/* Floating city switcher icon */
.city-icon-wrap {
    position: fixed;
    bottom: 90px;
    right: 16px;
    z-index: 9999;
}
.city-icon-btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e91e63, #f06292);
    border: none;
    box-shadow: 0 4px 16px rgba(233,30,99,0.4);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s, box-shadow 0.2s;
}
.city-icon-btn:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 20px rgba(233,30,99,0.5);
}
.city-icon-btn svg {
    width: 24px;
    height: 24px;
    fill: #fff;
}
.city-dropdown {
    display: none;
    position: fixed;
    bottom: 150px;
    right: 16px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    min-width: 200px;
    max-height: 300px;
    overflow-y: auto;
    z-index: 10000;
    padding: 8px;
    animation: cityDropIn 0.2s ease;
}
.city-dropdown.show { display: block; }
@keyframes cityDropIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.city-dropdown-header {
    padding: 10px 14px;
    font-weight: 600;
    color: #e91e63;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
}
.city-dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    color: #333;
    transition: background 0.15s;
    font-family: 'Hind Siliguri', sans-serif;
}
.city-dropdown-item:hover { background: #fdf0f6; }
.city-dropdown-item.active {
    background: linear-gradient(135deg, #e91e63, #f06292);
    color: #fff;
    font-weight: 600;
}
.city-dropdown-item .icon { font-size: 12px; opacity: 0.7; }
</style>

<?php if (count($__cs_cities) > 1): ?>
<div class="city-icon-wrap">
    <button type="button" class="city-icon-btn" onclick="toggleCityDropdown()" title="Switch City: <?= htmlspecialchars($__cs_currentCity) ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
    </button>
    <div class="city-dropdown" id="cityDropdown">
        <div class="city-dropdown-header">Switch City</div>
        <?php foreach ($__cs_cities as $c): ?>
        <div class="city-dropdown-item <?= $c['city_slug'] === $__cs_currentSlug ? 'active' : '' ?>"
             onclick="switchToCity('<?= htmlspecialchars($c['city_slug']) ?>')">
            <span class="icon"><i class="fa-solid fa-repeat"></i></span>
            <span><?= htmlspecialchars($c['city_name']) ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function toggleCityDropdown() {
    var dd = document.getElementById('cityDropdown');
    if (dd) dd.classList.toggle('show');
}
function switchToCity(slug) {
    if (!slug) return;
    var d = new Date(); d.setTime(d.getTime() + 365*24*60*60*1000);
    document.cookie = 'city_slug=' + encodeURIComponent(slug) + ';expires=' + d.toUTCString() + ';path=/';
    var url = new URL(window.location.href);
    url.searchParams.set('city', slug);
    url.hash = '';
    window.location.assign(url.pathname + url.search);
}
document.addEventListener('click', function(e) {
    var wrap = document.querySelector('.city-icon-wrap');
    var dd = document.getElementById('cityDropdown');
    if (wrap && dd && !wrap.contains(e.target)) {
        dd.classList.remove('show');
    }
});
</script>
<?php endif; ?>
