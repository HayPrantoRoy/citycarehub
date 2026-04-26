<?php
/**
 * CityCareHub - City Selector (ported from BCC cty_index.php)
 * Dynamic: city list comes from master.cities.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/connection.php';

// If a ?city=slug was passed, set it as active and jump to city.php
if (!empty($_GET['city'])) {
    $slug = slugify(trim($_GET['city']));
    if ($master) {
        $s = $master->real_escape_string($slug);
        $r = $master->query("SELECT * FROM cities WHERE city_slug = '$s' AND is_active = 1 LIMIT 1");
        if ($r && $c = $r->fetch_assoc()) {
            $_SESSION['city_id']   = (int)$c['id'];
            $_SESSION['city_name'] = $c['city_name'];
            $_SESSION['city_slug'] = $c['city_slug'];
            $_SESSION['city_db']   = $c['db_name'];
            setcookie('userLocationId',   (string)$c['id'],      time()+60*60*24*30, '/');
            setcookie('userLocationName', $c['city_name'],        time()+60*60*24*30, '/');
            setcookie('userLocationSlug', $c['city_slug'],        time()+60*60*24*30, '/');
            header('Location: city.php?city=' . rawurlencode($c['city_slug']));
            exit;
        }
    }
}

// Active cities list for the selector
$cities = [];
if ($master) {
    $r = $master->query("SELECT id, city_name, city_slug, lat, lng FROM cities WHERE is_active = 1 ORDER BY city_name ASC");
    if ($r) while ($row = $r->fetch_assoc()) $cities[] = $row;
}

// If zero cities exist, jump directly to the onboarding register page.
if (!$cities) { header('Location: register.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="img/logo.png">
  <title><?= e(APP_NAME) ?></title>
  <style>
    body, html {
      margin: 0; padding: 0; height: 100%;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow: hidden;
    }
    .background { position: fixed; top:0; left:0; width:100%; height:100%; z-index:-1;
      background: linear-gradient(135deg,#e91e63,#f06292,#ff80ab);
    }
    .overlay { position: relative; height: 100vh; display: flex; flex-direction: column; background: rgba(0,0,0,0.2); }
    .logo-container { display: flex; align-items: center; justify-content: center; padding: 30px 20px 20px; }
    .logo { background: rgba(255,255,255,0.95); padding: 15px 25px; border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15); font-size: 24px; font-weight: bold;
            color: #e91e63; text-align: center; backdrop-filter: blur(10px); }
    .card-container { position: fixed; bottom: 0; left: 0; right: 0; z-index: 1000; }
    .card { background: #fff; border-radius: 20px 20px 0 0;
            box-shadow: 0 -4px 30px rgba(0,0,0,0.2); padding: 25px 20px 30px; margin: 0;
            transform: translateY(100%); opacity: 0; transition: opacity 0.3s ease; max-height: 80vh; overflow-y: auto; }
    .card.show { animation: slideUp 0.8s ease-out forwards; opacity: 1; }
    @keyframes slideUp { to { transform: translateY(0); } }
    .card h2 { font-size: 18px; margin: 0 0 20px 0; color: #333; text-align: center; font-weight: 600; }
    .location-option { display: flex; align-items: center; justify-content: space-between;
      padding: 14px 16px; border: 2px solid #f0f0f0; border-radius: 10px; margin-bottom: 10px;
      cursor: pointer; transition: all 0.3s ease; background: #fafafa; }
    .location-option:hover { border-color: #e91e63; background: #fff;
      transform: translateY(-1px); box-shadow: 0 3px 10px rgba(233, 30, 99, 0.15); }
    .location-option.selected { border-color: #e91e63; background: linear-gradient(135deg, #e91e63, #f06292);
      color: white; box-shadow: 0 3px 12px rgba(233, 30, 99, 0.3); }
    .location-option input { display: none; }
    .location-option label { cursor: pointer; display: flex; align-items: center; flex: 1; }
    .city-info { display: flex; flex-direction: column; flex: 1; }
    .city-icon { width: 10px; height: 10px; border-radius: 50%; background: #e91e63;
      margin-right: 12px; transition: all 0.3s ease; }
    .location-option.selected .city-icon { background: white; transform: scale(1.2); }
    .city-name { font-size: 15px; font-weight: 600; margin-bottom: 2px; }
    .city-distance { font-size: 12px; opacity: 0.7; }
    .location-option.selected .city-name, .location-option.selected .city-distance { color: white; }

    button.confirm-btn { width: 100%; background: linear-gradient(135deg, #e91e63, #f06292); color: white;
      border: none; padding: 16px; font-size: 16px; font-weight: 600; border-radius: 10px;
      cursor: pointer; margin-top: 20px; transition: all 0.3s ease;
      box-shadow: 0 3px 12px rgba(233, 30, 99, 0.3); }
    button.confirm-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 18px rgba(233, 30, 99, 0.4); }
    button.confirm-btn:disabled { opacity: 0.6; cursor: not-allowed; }

    .loading-overlay { position: fixed; top:0;left:0;right:0;bottom:0;
      background: rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center;
      z-index:2000; backdrop-filter: blur(5px); }
    .loading-card { background: white; padding: 30px 40px; border-radius: 16px;
      text-align: center; box-shadow: 0 8px 30px rgba(0,0,0,0.3); max-width: 300px; }
    .loading-card h3 { margin: 0 0 15px 0; color: #333; font-size: 18px; }
    .loading-card p { margin: 0 0 20px 0; color: #666; font-size: 14px; line-height: 1.4; }
    .spinner { width: 40px; height: 40px; border: 4px solid #f0f0f0; border-top: 4px solid #e91e63;
      border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto; }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    .new-city-link { display:block;text-align:center;margin-top:14px;color:#666;font-size:13px;text-decoration:none; }
    .new-city-link:hover { color:#e91e63; }
    @media (max-width: 500px) { .card { padding: 20px 15px 25px; } .logo { font-size:20px;padding:12px 20px; }
      .location-option { padding:12px 14px; } }
  </style>
</head>
<body>
  <div class="background"></div>
  <div class="overlay">
    <div class="logo-container">
      <div class="logo"><?= e(APP_NAME) ?></div>
    </div>

    <div class="loading-overlay" id="loadingOverlay">
      <div class="loading-card">
        <h3>Getting Your Location</h3>
        <p>We need your location to show distances to nearby cities</p>
        <div class="spinner"></div>
      </div>
    </div>

    <div class="card-container">
      <div class="card" id="cityCard">
        <h2>Confirm Your Location</h2>
        <?php foreach ($cities as $i => $c): ?>
          <div class="location-option <?= $i===0?'selected':'' ?>" data-slug="<?= e($c['city_slug']) ?>" data-name="<?= e($c['city_name']) ?>" data-lat="<?= e($c['lat']) ?>" data-lng="<?= e($c['lng']) ?>">
            <input type="radio" name="city" id="city<?= (int)$c['id'] ?>" value="<?= e($c['city_slug']) ?>" <?= $i===0?'checked':'' ?>>
            <label for="city<?= (int)$c['id'] ?>">
              <div class="city-icon"></div>
              <div class="city-info">
                <span class="city-name"><?= e($c['city_name']) ?></span>
                <span class="city-distance">Calculating...</span>
              </div>
            </label>
          </div>
        <?php endforeach; ?>
        <button class="confirm-btn" id="confirmBtn">Confirm Location</button>
        <a href="register.php" class="new-city-link">+ Register a new city</a>
      </div>
    </div>
  </div>

<script>
const CITIES = <?= json_encode(array_map(function($c){
  return [
    'slug' => $c['city_slug'], 'name' => $c['city_name'],
    'lat'  => (float)$c['lat'], 'lng' => (float)$c['lng']
  ];
}, $cities)) ?>;

let selectedSlug = CITIES[0].slug;
let selectedName = CITIES[0].name;

function setCookie(n,v,days){ const d=new Date(); d.setTime(d.getTime()+days*86400000);
  document.cookie=n+'='+v+';expires='+d.toUTCString()+';path=/'; }
function getCookie(n){ const m=document.cookie.match(new RegExp('(^| )'+n+'=([^;]+)')); return m?m[2]:null; }

function distKM(la1,lo1,la2,lo2){
  const R=6371, dLa=(la2-la1)*Math.PI/180, dLo=(lo2-lo1)*Math.PI/180;
  const a=Math.sin(dLa/2)**2 + Math.cos(la1*Math.PI/180)*Math.cos(la2*Math.PI/180)*Math.sin(dLo/2)**2;
  return Math.round(R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a)));
}

function showCard(){ document.getElementById('loadingOverlay').style.display='none';
  document.getElementById('cityCard').classList.add('show'); }

function renderList(list){
  const card = document.getElementById('cityCard');
  card.innerHTML = '<h2>Confirm Your Location</h2>' +
    list.map((c,i)=>`
      <div class="location-option ${i===0?'selected':''}" data-slug="${c.slug}" data-name="${c.name}">
        <input type="radio" name="city" id="city_${c.slug}" value="${c.slug}" ${i===0?'checked':''}>
        <label for="city_${c.slug}">
          <div class="city-icon"></div>
          <div class="city-info">
            <span class="city-name">${c.name}</span>
            <span class="city-distance">${c.distanceLabel||''}</span>
          </div>
        </label>
      </div>`).join('') +
    '<button class="confirm-btn" id="confirmBtn">Confirm Location</button>' +
    '<a href="register.php" class="new-city-link">+ Register a new city</a>';
  selectedSlug = list[0].slug; selectedName = list[0].name;
  showCard();
}

function orderByDistance(lat,lng){
  const withDist = CITIES.map(c => {
    if (!isFinite(c.lat) || !isFinite(c.lng) || (c.lat===0&&c.lng===0)) return {...c, distance: 9999, distanceLabel: ''};
    const d = distKM(lat,lng,c.lat,c.lng);
    return {...c, distance: d, distanceLabel: d < 5 ? 'Current location' : d + ' km away'};
  }).sort((a,b)=>a.distance-b.distance);
  renderList(withDist);
}

function fallback(){
  renderList(CITIES.map((c,i)=>({...c, distanceLabel: i===0?'Current location':''})));
}

function getLocation(){
  if (!navigator.geolocation) { setTimeout(fallback, 800); return; }
  navigator.geolocation.getCurrentPosition(
    p => orderByDistance(p.coords.latitude, p.coords.longitude),
    e => setTimeout(fallback, 800),
    { enableHighAccuracy:true, timeout:10000, maximumAge:300000 }
  );
}

function checkSaved(){
  const slug = getCookie('userLocationSlug');
  if (slug && CITIES.some(c => c.slug === slug)) {
    location.href = 'city.php?city=' + encodeURIComponent(slug);
    return true;
  }
  return false;
}

document.addEventListener('click', e => {
  const opt = e.target.closest('.location-option');
  if (opt) {
    document.querySelectorAll('.location-option').forEach(o=>o.classList.remove('selected'));
    opt.classList.add('selected');
    const inp = opt.querySelector('input'); if (inp) inp.checked = true;
    selectedSlug = opt.dataset.slug; selectedName = opt.dataset.name;
  }
  if (e.target.id === 'confirmBtn') {
    e.preventDefault();
    if (!selectedSlug) return;
    setCookie('userLocationSlug', selectedSlug, 30);
    setCookie('userLocationName', selectedName, 30);
    e.target.textContent = 'Processing...'; e.target.disabled = true;
    setTimeout(()=>{ location.href = 'city.php?city=' + encodeURIComponent(selectedSlug); }, 400);
  }
});

window.addEventListener('load', () => { if (!checkSaved()) getLocation(); });
</script>
</body>
</html>
