<?php

require_once __DIR__ . '/connection.php';
$userLoggedIn = user_is_logged_in();

// Pull dynamic ad slides for the slider (active, ordered by serial_no).
$ad_slides = [];
if ($conn) {
    $r = $conn->query("SELECT image, link FROM ad_slides WHERE is_active = 1 ORDER BY serial_no ASC, id ASC");
    if ($r) while ($row = $r->fetch_assoc()) $ad_slides[] = $row;
}

// Active cities for the city switcher dropdown next to "City Care Services".
$all_cities = [];
$current_slug = $_SESSION['city_slug'] ?? ($_COOKIE['city_slug'] ?? '');
if (!empty($master)) {
    $rc = $master->query("SELECT city_slug, city_name FROM cities WHERE is_active = 1 ORDER BY city_name ASC");
    if ($rc) while ($row = $rc->fetch_assoc()) $all_cities[] = $row;
}
?>

<!doctype html>
<html class="no-js" lang="zxx">
    <head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="keywords" content="Site keywords here">
		<meta name="description" content="">
		<meta name='copyright' content=''>
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		
		<!-- Title -->
        <title>City Care - <?php echo htmlspecialchars(isset($basic['city_name'])?$basic['city_name']:'City'); ?></title>
		
		<!-- Favicon -->
		<link rel="icon" type="image/x-icon" href="img/logo.png">
		<!-- Google Fonts -->
		<link href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <link rel="stylesheet" href="css/home.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		<!-- Medipro CSS -->
        <link rel="stylesheet" href="css/normalize.css">
        <link rel="stylesheet" href="styles.css">
        <link rel="stylesheet" href="css/responsive.css">


    </head>
    <body> 

<?php $active_page = 'home'; include __DIR__ . '/includes/bottom_nav.php'; ?>

<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>

<!-- Registration Popup -->
<div class="popup-overlay" id="registerPopup">
  <div class="popup">
    <span class="close-btn" onclick="closeAllPopups()">�</span>
    <div class="popup-header">
      <img src="img/logo.png" alt="Logo">
      <div class="popup-brand"><?php echo htmlspecialchars(isset($basic['city_name'])?$basic['city_name']:'City'); ?> City Care<br><span><?php echo htmlspecialchars(isset($basic['city_name_bn'])?$basic['city_name_bn']:''); ?></span></div>
    </div>
    <form class="popup-form" action="<?= htmlspecialchars(city_url('register_user.php')) ?>" method="POST" enctype="multipart/form-data">
  <label>Profile Image</label>
  <input type="file" name="image" id="imageUpload" accept="image/*" required>
  <div class="image-preview">
    <img id="imagePreview" src="img/user.png" alt="Preview">
  </div>

  <label>Full Name</label>
  <input type="text" name="full_name" required placeholder="Your Full Name">

  <label>Full Address</label>
  <textarea name="address" required placeholder="Your Address"></textarea>

  <label>Phone Number</label>
  <input type="text" name="phone" required placeholder="01XXXXXXXXX">

  <label>Email</label>
  <input type="email" name="email" required placeholder="you@example.com">

  <label>Password</label>
  <input type="password" name="password" required placeholder="Password">

  <button type="submit" class="submit-btn">Submit</button>
  <br><br>
</form>

  </div>
</div>

<!-- Login Popup -->
<div class="popup-overlay" id="loginPopup">
  <div class="popup">
    <span class="close-btn" onclick="closeAllPopups()">�</span>
    <div class="popup-header">
      <img src="img/logo.png" alt="Logo">
      <div class="popup-brand"><?php echo htmlspecialchars(isset($basic['city_name'])?$basic['city_name']:'City'); ?> City Care<br><span><?php echo htmlspecialchars(isset($basic['city_name_bn'])?$basic['city_name_bn']:''); ?></span></div>
    </div>
    <form class="popup-form" action="<?= htmlspecialchars(city_url('login.php')) ?>" method="POST">
  <label>Phone Number</label>
  <input type="text" name="phone" placeholder="01XXXXXXXXX" required>

  <label>Password</label>
  <input type="password" name="password" placeholder="Password" required>

  <button type="submit" class="submit-btn">Login</button>
</form>

  </div>
</div>

    <!-- Get Pro Button 
    <ul class="pro-features">
        <a class="get-pro" href="#">Details</a>
        <li class="big-title">Smart City Birganj � Advancing Towards a Futuristic, Sustainable, and Digital City!</li>
        <li class="title">Welcome to Smart City Birganj � Transforming Urban Living with Innovation, Smart Infrastructure, and a Sustainable Future! Join Us in Building a Greener, Smarter, and More Connected City for Everyone.</li>
    </ul>-->
   

 <?php

// Fetch latest 10 active news items ordered by ID (latest first)
$sql = "SELECT `headline`, `link` FROM `City_News` WHERE `is_active` = 1 ORDER BY `id` DESC LIMIT 10";
$result = $conn->query($sql);

$newsItems = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $headline = htmlspecialchars($row['headline']);
        $link = htmlspecialchars($row['link']);
        $newsItems[] = "<a href='$link' target='_blank' style='margin-right: 10px; margin-left: 10px; color: #0f172a; border-left:2px solid blue; padding:10px;'>$headline</a>";
    }
}

?>
<div style="display: flex; align-items: center; width: 100%; background-color: #f1f5f9; padding: 0; font-family: 'Segoe UI', sans-serif; font-size: 16px; font-weight: 500; color: #0f172a; height: 50px;">
    <div style="padding: 0 20px; background-color:white; color:rgb(88, 53, 213); font-weight: 600; font-size: 17px; height: 100%; display: flex; align-items: center; border-top-right-radius: 8px; border-bottom-right-radius: 8px; box-shadow: 2px 0 8px rgba(0,0,0,0.08);">
        City News
    </div>
    <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();" style="flex: 1; margin-left: 20px; white-space: nowrap;">
        <?= implode(" ", $newsItems); ?>
    </marquee>
</div>

<?php if (!empty($ad_slides)): ?>
<div class="ad-slider-container" id="sliderContainer">
    <div class="ad-slider">
        <?php foreach ($ad_slides as $i => $s):
            $img = $s['image'] ?? '';
            if ($img && strpos($img, 'http') !== 0 && strpos($img, 'uploads/') !== 0) {
                $img = (file_exists(__DIR__ . '/uploads/' . $img) ? 'uploads/' : 'img/') . $img;
            }
            $link = $s['link'] ?? '';
        ?>
        <div class="ad-slide<?= $i === 0 ? ' active' : '' ?>">
            <?php if ($link): ?><a href="<?= htmlspecialchars($link) ?>" target="_blank"><?php endif; ?>
                <img src="<?= htmlspecialchars($img) ?>" alt="Slide <?= $i + 1 ?>">
            <?php if ($link): ?></a><?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="ad-navigation"></div>
</div>
<?php endif; ?>
<hr>

<!-- Enhanced Header: City Care Services + City Switcher -->
<div class="enhanced-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:12px 16px;margin:10px auto 0;max-width:1200px;">
    <div class="service-title-container" style="display:flex;align-items:center;gap:10px;">
        <h2 class="service-title" style="margin:0;font-size:20px;font-weight:700;color:#e91e63;">
            <span class="title-highlight">City Care Services</span>
        </h2>
    </div>
    <?php if (count($all_cities) > 0): ?>
    <div class="city-switcher" style="display:flex;align-items:center;gap:8px;">
        <i class="fa fa-map-marker-alt" style="color:#e91e63;"></i>
        <select id="citySwitcher" onchange="switchCity(this.value)"
                style="padding:8px 12px;border:2px solid #e91e63;border-radius:20px;background:#fff;color:#333;font-size:14px;font-weight:600;cursor:pointer;outline:none;">
            <?php foreach ($all_cities as $c): ?>
                <option value="<?= htmlspecialchars($c['city_slug']) ?>" <?= ($c['city_slug'] === $current_slug) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['city_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php endif; ?>
</div>
<script>
function switchCity(slug){
    if (!slug) return;
    var d = new Date(); d.setTime(d.getTime() + 365*24*60*60*1000);
    document.cookie = 'city_slug=' + slug + ';expires=' + d.toUTCString() + ';path=/';
    var url = new URL(window.location.href);
    url.searchParams.set('city', slug);
    window.location.href = url.toString();
}
</script>

<div class="search-container">
            <input type="text" class="search-input" placeholder="Search services, categories..." id="searchInput">
</div>

    <!-- Start Fun-facts
    <div id="fun-facts" class="fun-facts section overlay">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="single-fun">
                        <i><img src="img/service.png" width="40px"></i>
                        <div class="content">
                        <span class="counter">1909</span>
                            <p style="font-size: 17px;">Daily Services</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="single-fun">
                      <i><img src="img/analysis.png" width="40px"></i>
                        <div class="content">
                        <span class="counter">5273</span>
                            <p style="font-size: 17px;">Daily Views</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- End Fun-facts --> 

    <div class="main-container">
    <div class="category-grid">
        
          <?php
$sql = "SELECT * FROM cty_category order by view_count desc";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
        
        echo '<a href="'.htmlspecialchars(city_url('info.php','category='.$row["id"])).'" class="category-card-a">
           <div class="category-card">
                <div class="category-views">
                    <img src="img/viewers.png" alt="Views" class="category-views-icon">
                    <span>'.$row["view_count"].' Views</span>
                </div>
                <div class="category-image-container">
                    <img src="uploads/'.$row["image"].'" alt="Image" class="category-image">
                </div>
                <div class="category-text-container">
                    <div class="category-name-english">'.$row["name"].'</div>
                    <div class="category-name-bengali">'.$row["name_bn"].'</div>
                </div>
            </div></a>';
    
  }
}        
        ?> 
      </div>
    </div> <br>
   
<!-- Footer --> 
<footer id="styled-footer">
        <div id="footer-content">
            <div class="footer-description">
                <div class="simple-policy">
                    <h3>Our Policies</h3>
                            <div style="font-family: 'Segoe UI', sans-serif; font-size: 14px; line-height: 1.6; color: #333; background-color: #f9f9f9; padding: 20px; border-radius: 10px; max-width: 800px; margin: auto;">

  <h3 style="color: #2c3e50; font-size: 16px;">????????? ???????? (Terms and Conditions)</h3>
  <ul style="padding-left: 20px;">
    <li><strong>1. Smart City Service</strong> ???? ??????? ???? ????????????</li>
    <li>2. ?????? ??????? ???? ???????????? ?????? ?????? ?? ????????? ???????? <strong>Smart City Service ????? ???</strong>?</li>
    <li>3. ?????? ???? ??????? ???? ???????, ???? ????? ?????? ?? ???? ??? ??????? ??? ????????? ????? ??????</li>
    <li>4. ???? ????????? ???? ???? ???? ??????????? ???? ??????????? ???????????? ???????? ??????</li>
  </ul>

  <h3 style="color: #2c3e50; margin-top: 30px; font-size: 16px;">????????? ???? (Privacy Policy)</h3>
  <ul style="padding-left: 20px;">
    <li><strong>1. Smart City Service</strong> ?????????????? ????????? ???? ???????? ???? ??? ???? ?????? ?????? ???? <strong>????????? ?????? ??? ??</strong>?</li>
    <li>2. ????? ???, ??????, ??? ????? ?? ???????? ???? ????????? ????? ????? ??? ??????? ???? ??????? ????</li>
    <li>3. ???? ???? ????????? ???????? ?? ???? ??????? ????????? ???????????? ???? ??????? ??? ???</li>
  </ul>

</div>


            </div>
            <a href="https://techshilpo.com/">
                <div class="powered-by">
                    <span>Powered by</span>
                    <img src="img/techsilpo.png" alt="Logo" class="footer-logo">
                </div>
            </a>

            <div class="developer-credit">
                <p>
                    Designed by
                    <a href="https://www.facebook.com/profile.php?id=100055940783750" class="developer-link" target="_blank" rel="noopener noreferrer">
                        <span style="color: #0ea5e9;">Pranto Roy</span>
                    </a>
                    <a href="https://www.facebook.com/profile.php?id=100055940783750" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-facebook" style="color: #0ea5e9; font-size: 14px;"></i>
                    </a>
                </p>
            </div>
            <br>
        </div>
    </footer>
<br><br><br>
<!-- End Footer -->
</div>
<script>
  class AdSlider {
    constructor(container) {
      this.container = container;
      this.slides = Array.from(container.querySelectorAll('.ad-slide'));
      this.navigation = container.querySelector('.ad-navigation');
      this.currentIndex = 0;
      this.autoPlayInterval = null;
      this.init();
    }

    init() {
      this.slides.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.classList.add('ad-dot');
        if (index === 0) dot.classList.add('active');
        dot.addEventListener('click', () => this.goToSlide(index));
        this.navigation.appendChild(dot);
      });

      window.addEventListener('load', () => this.updateHeight());
      window.addEventListener('resize', () => this.updateHeight());

      this.startAutoPlay();
    }

    updateHeight() {
      const img = this.slides[this.currentIndex].querySelector('img');
      if (img.complete) {
        this.container.style.height = img.offsetHeight + 'px';
      } else {
        img.onload = () => {
          this.container.style.height = img.offsetHeight + 'px';
        };
      }
    }

    goToSlide(index) {
      this.slides[this.currentIndex].classList.remove('active');
      this.navigation.children[this.currentIndex].classList.remove('active');

      this.currentIndex = index;

      this.slides[this.currentIndex].classList.add('active');
      this.navigation.children[this.currentIndex].classList.add('active');

      this.updateHeight();
    }

    startAutoPlay() {
      this.autoPlayInterval = setInterval(() => {
        let nextIndex = (this.currentIndex + 1) % this.slides.length;
        this.goToSlide(nextIndex);
      }, 4000);
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const el = document.querySelector('.ad-slider-container');
    if (el && el.querySelectorAll('.ad-slide').length) new AdSlider(el);
  });
document.getElementById('searchInput').addEventListener('input', function() {
    var searchValue = this.value.toLowerCase();
    var cards = document.querySelectorAll('.category-card-a');
    var container = document.querySelector('.category-grid');
    
    // If search is empty, reset display
    if (searchValue === '') {
        cards.forEach(function(card) {
            card.style.display = 'block';
            card.style.visibility = 'visible';
        });
        return;
    }
    
    // Hide all cards
    cards.forEach(function(card) {
        card.style.display = 'none';
        card.style.visibility = 'hidden';
    });
    
    // Filter and show matching cards
    var matchingCards = Array.from(cards).filter(function(card) {
        var englishName = card.querySelector('.category-name-english').textContent.toLowerCase();
        var bengaliName = card.querySelector('.category-name-bengali').textContent.toLowerCase();
        
        return englishName.includes(searchValue) || bengaliName.includes(searchValue);
    });
    
    // Show matching cards
    matchingCards.forEach(function(card) {
        card.style.display = 'block';
        card.style.visibility = 'visible';
    });
    
    // Reorder matching cards to the top
    matchingCards.forEach(function(card) {
        container.prepend(card);
    });
});
  
  
</script>
<script>
  // Main register button in nav
  document.querySelector('.register-btn').addEventListener('click', () => {
    document.body.classList.add('popup-open');
    document.getElementById('choicePopup').style.display = 'flex';
  });

  // Show Register
  function showRegisterPopup() {
    closeAllPopups();
    document.getElementById('registerPopup').style.display = 'flex';
  }

  // Show Login
  function showLoginPopup() {
    closeAllPopups();
    document.getElementById('loginPopup').style.display = 'flex';
  }

  // Close all
  function closeAllPopups() {
    document.body.classList.remove('popup-open');
    document.querySelectorAll('.popup-overlay').forEach(popup => popup.style.display = 'none');
  }

  // Image preview
  document.getElementById('imageUpload').addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        document.getElementById('imagePreview').src = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  });
</script>
<script>
function explore_profile() {
    window.location.href = '<?= htmlspecialchars(city_url("profile.php")) ?>';
}
</script>

<script>
    // Show the profile popup
    function showProfilePopup() {
      document.getElementById('profilePopup').classList.add('show');
      document.getElementById('overlay').classList.add('show');
    }

    // Close the profile popup
    function closeProfilePopup() {
      document.getElementById('profilePopup').classList.remove('show');
      document.getElementById('overlay').classList.remove('show');
    }

    // Logout function
    function logout() {
      window.location.href = '<?= htmlspecialchars(city_url("logout.php")) ?>'; // Redirect to logout page
    }

    // Show Login or Registration form
  </script>
		<!--/ End Fun-facts -->
	
		<!-- jquery Min JS -->
        <script src="js/jquery.min.js"></script>
		<!-- jquery Migrate JS -->
		<script src="js/jquery-migrate-3.0.0.js"></script>
		<!-- jquery Ui JS -->
		<script src="js/jquery-ui.min.js"></script>
		<!-- Easing JS -->
        
		<!-- Bootstrap JS -->
		<script src="js/bootstrap.min.js"></script>
		<!-- Main JS -->
		<script src="js/main.js"></script>
    </body>
</html>pt src="js/jquery-ui.min.js"></script>
		<!-- Easing JS -->
        
		<!-- Bootstrap JS -->
		<script src="js/bootstrap.min.js"></script>
		<!-- Main JS -->
		<script src="js/main.js"></script>
    </body>
</html>