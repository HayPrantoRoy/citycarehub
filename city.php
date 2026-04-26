<?php
require_once __DIR__ . '/connection.php';

// auth.php (loaded by connection.php) already restores the user session from
// cookies, scoped to the current city. user_is_logged_in() returns true only
// when the logged-in user belongs to the active city.
$userLoggedIn = user_is_logged_in();

// Normalise is_user_active so template comparisons never trip on a
// string/empty value inherited from a cookie. When there is no logged-in
// user we default to "active" so the Register/Login popup shows both buttons.
$userActive = $userLoggedIn
    ? (int)($_SESSION['is_user_active'] ?? 1)
    : 1;

// Pull dynamic ad slides for the homepage slider (per city).
$ad_slides = [];
if ($conn) {
    $r = $conn->query("SELECT image, link FROM ad_slides WHERE is_active = 1 ORDER BY serial_no ASC, id ASC");
    if ($r) while ($row = $r->fetch_assoc()) $ad_slides[] = $row;
}

// Active cities list for the "switch city" dropdown next to City Care Services.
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="img/logo.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <?php $active_page = 'home'; include __DIR__ . '/includes/bottom_nav.php'; ?>

    <?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="left-content">
                <div class="logo">
                    <a href="<?= htmlspecialchars(city_url('city.php')) ?>">
                        <img src="img/logo.png" alt="Logo">
                    </a>
                </div>
                <div class="brand-name">
                    <?= htmlspecialchars($basic['city_name'] ?? 'City') ?> City Care<br>
                    <span><?= htmlspecialchars($basic['city_name_bn'] ?? '') ?></span>
                </div>
            </div>
            <div class="right-content">
                <?php if ($userLoggedIn): ?>
                <?php if ($userActive === 0): ?>
                <a href="#" class="register-btn"
                    onclick="event.preventDefault(); document.getElementById('pendingPopup').style.display = 'flex';">
                    <img src="img/user.png" alt="Icon" class="btn-icon" width="20px"> Pending...
                </a>
                <?php else: ?>
                <div class="profile-info" onclick="showProfilePopup()">
                    <img src="<?= htmlspecialchars($_SESSION['user_image'] ?? 'img/blank_user.png') ?>" alt="User Image" class="user-img" onerror="this.src='img/blank_user.png'">
                    <span><?= htmlspecialchars(explode(' ', $_SESSION['user_name'] ?? 'User')[0]) ?></span>
                </div>
                <?php endif; ?>
                <?php else: ?>
                <a href="#" class="register-btn" onclick="event.preventDefault(); showLoginOrRegister();">
                    <img src="img/user.png" alt="Icon" class="btn-icon" width="20px"> Profile
                </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Pending Popup -->
    <div id="pendingPopup" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#fff;padding:20px 30px;border-radius:10px;position:relative;text-align:center;max-width:350px;width:90%;box-shadow:0 10px 25px rgba(0,0,0,0.2);">
            <span onclick="document.getElementById('pendingPopup').style.display='none';" style="position:absolute;top:10px;right:15px;cursor:pointer;font-size:24px;font-weight:bold;">&times;</span>
            <h3 style="margin:0 0 10px;">Pending Approval</h3>
            <p style="font-size:16px;">Your account is still pending approval.<br>Please wait for admin verification.</p>
        </div>
    </div>

    <!-- Overlay for profile popup -->
    <div class="overlay" id="overlay"></div>

    <!-- Profile popup -->
    <div class="profile-popup" id="profilePopup">
        <div class="close-btn" onclick="closeProfilePopup()">×</div>
        <button class="logout-btn" onclick="explore_profile()"><span>Explore Profile</span></button>
        <button class="logout-btn" onclick="logout()"><span>Log Out</span></button>
        <br><br>
    </div>

    <!-- Choice Popup (Login/Register) -->
    <div class="popup-overlay" id="choicePopup">
        <div class="choice-box">
            <div class="popup-header">
                <img src="img/logo.png" alt="Logo">
                <div class="popup-brand"><?= htmlspecialchars($basic['city_name'] ?? 'City') ?> City Care<br><span><?= htmlspecialchars($basic['city_name_bn'] ?? '') ?></span></div>
            </div>
            <div class="choice-buttons">
                <button onclick="showLoginPopup()" class="choice-btn">Login</button>
                <button onclick="showRegisterPopup()" class="choice-btn filled"
                    <?php if ($userLoggedIn && $userActive === 0): ?>style="display:none;"<?php endif; ?>>
                    Register Now
                </button>
            </div>
            <span class="close-btn" onclick="closeAllPopups()">×</span>
        </div>
    </div>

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
            <form class="popup-form" action="login.php" method="POST">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="01XXXXXXXXX" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit" class="submit-btn">Login</button>
            </form>
        </div>
    </div>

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
    <div
        style="display: flex; align-items: center; width: 100%; background-color: #f1f5f9; padding: 0; font-family: 'Segoe UI', sans-serif; font-size: 16px; font-weight: 500; color: #0f172a; height: 50px;">
        <div
            style="padding: 0 10px; background-color:white; color:rgb(88, 53, 213); font-weight: 600; font-size: 17px; height: 100%; display: flex; align-items: center; border-top-right-radius: 8px; border-bottom-right-radius: 8px; box-shadow: 2px 0 8px rgba(0,0,0,0.08);">
            City News
        </div>
        <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();"
            onmouseout="this.start();" style="flex: 1;  white-space: nowrap;">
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

    <!-- Service Title + Hotline (city switcher lives in the top navbar). -->
    <style>
    .enhanced-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:12px 16px; }
    </style>
    <div class="enhanced-header">
        <div class="service-title-container">
            <h2 class="service-title"><span class="title-highlight">City Care Services</span></h2>
            <div class="title-divider"></div>
        </div>

        <div class="enhanced-hotline">
            <div class="live-indicator">
                <span class="live-dot"></span>
                <span class="live-text">Live</span>
            </div>
            <div class="hotline-content">
                <span class="hotline-label">HOTLINE SERVICE</span>
                <a href="tel:<?php echo preg_replace('/\s+/','',isset($basic['hotline_number'])?$basic['hotline_number']:''); ?>" class="phone-number"><?php echo htmlspecialchars(isset($basic['hotline_number'])?$basic['hotline_number']:''); ?></a>
            </div>
            <a href="tel:<?php echo preg_replace('/\s+/','',isset($basic['hotline_number'])?$basic['hotline_number']:''); ?>" class="call-button">
                <img src="img/phone_call.png" alt="Call" width="18">
            </a>
        </div>
    </div>

    <div class="main-container">
        <div class="category-grid">

        <a class="category-card-a" href="<?= htmlspecialchars(city_url('order.php','category_id=8')) ?>" style="display:none;">
                <div class="category-card">
                    <div class="category-views">
                        <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjYh2OggCIF06WLi7dcsvGbdChCJK_TwQLDNFtPJ_XzgqIJSlCcy3_8AEn5OcN9USdJXJRzElK1rR5bnsqvVzGNlxKwjhncaDmFL2vQid6tuhVwzELsTvP6U4a_uWN8XcaxAeM0GxgqcO3qV5f8j99902pCgwTlk7jvvKeMHUohbJizDh--abuaI2bK/s600/offer-Gif.gif" alt="Views" class="category-views-icon">
                        <span> </span>
                    </div>
                    <div class="category-image-container">
                        <img  src="https://i.pinimg.com/originals/fd/2c/1a/fd2c1a96b654e220d09525f006482477.gif" alt="Image" class="category-image" style="max-height:150% !important; max-width:150% !important;">
                    </div>
                    <div class="category-text-container">
                        <div class="category-name-english" style="color:red !important;">Surprise Box</div>
                        <div class="category-name-bengali" style="color:red !important;">????? ?? ????</div>
                    </div>
                </div>
            </a>

            <a class="category-card-a" href="<?= htmlspecialchars(city_url('home.php')) ?>">
                <div class="category-card">
                    <div class="category-views">
                        <img src="img/premium.png" alt="Views" class="category-views-icon">
                        <span> </span>
                    </div>
                    <div class="category-image-container">
                        <img src="img/smart_city.png" alt="Image" class="category-image">
                    </div>
                    <div class="category-text-container">
                        <div class="category-name-english">City Information</div>
                        <div class="category-name-bengali">??? ????????? ????</div>
                    </div>
                </div>
            </a>
            <a class="category-card-a" href="<?= htmlspecialchars(city_url('order.php')) ?>">
                <div class="category-card">
                    <div class="category-views">
                        <img src="img/premium.png" alt="Views" class="category-views-icon">
                        <span> </span>
                    </div>
                    <div class="category-image-container">
                        <img src="img/courier_delivery.png" alt="Image" class="category-image">
                    </div>
                    <div class="category-text-container">
                        <div class="category-name-english">Shopping & Home Delivery </div>
                        <div class="category-name-bengali">???????? - ????????</div>
                    </div>
                </div>
            </a>
            <a class="category-card-a" href="<?= htmlspecialchars(city_url('ride_share.php')) ?>">
                <div class="category-card">
                    <div class="category-views">
                        <img src="img/premium.png" alt="Views" class="category-views-icon">
                        <span> </span>
                    </div>
                    <div class="category-image-container">
                        <img src="img/motorcycle.png" alt="Image" class="category-image">
                    </div>
                    <div class="category-text-container">
                        <div class="category-name-english">Ride Share Service</div>
                        <div class="category-name-bengali">???? ????????</div>
                    </div>
                </div>
            </a>
            <a class="category-card-a" href="<?= htmlspecialchars(city_url('info.php','category=57')) ?>">
                <div class="category-card">
                    <div class="category-views">
                        <img src="img/premium.png" alt="Views" class="category-views-icon">
                        <span> </span>
                    </div>
                    <div class="category-image-container">
                        <img src="img/house_rent.png" alt="Image" class="category-image">
                    </div>
                    <div class="category-text-container">
                        <div class="category-name-english">House Rent</div>
                        <div class="category-name-bengali">????? ?????</div>
                    </div>
                </div>
            </a>
            <a class="category-card-a" href="<?= htmlspecialchars(city_url('info.php','category=64')) ?>">
                <div class="category-card">
                    <div class="category-views">
                        <img src="img/premium.png" alt="Views" class="category-views-icon">
                        <span> </span>
                    </div>
                    <div class="category-image-container">
                        <img src="img/Coaching.png" alt="Image" class="category-image">
                    </div>
                    <div class="category-text-container">
                        <div class="category-name-english">Tution Service</div>
                        <div class="category-name-bengali">????? ????</div>
                    </div>
                </div>
            </a>
            <a class="category-card-a" href="<?= htmlspecialchars(city_url('post.php')) ?>">
                <div class="category-card">
                    <div class="category-views">
                        <img src="img/premium.png" alt="Views" class="category-views-icon">
                        <span> </span>
                    </div>
                    <div class="category-image-container">
                        <img src="img/social-media.png" alt="Image" class="category-image">
                    </div>
                    <div class="category-text-container">
                        <div class="category-name-english">City Social Media</div>
                        <div class="category-name-bengali">??????? ??????? ???????????</div>
                    </div>
                </div>
            </a>

            <?php    
$sql = "SELECT * FROM `cty_category` where id in(7,59,1,26,41,43,58,66)  ORDER BY `view_count` DESC LIMIT 8";
$result = $conn->query($sql);

$newsItems = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
    
        echo '<a class="category-card-a" href="'.htmlspecialchars(city_url('info.php','category='.$row["id"])).'\">
                <div class="category-card">
                    <div class="category-views">
                        <img src="img/premium.png" alt="Views" class="category-views-icon">
                        <span> </span>
                    </div>
                    <div class="category-image-container">
                        <img src="uploads/'.$row["image"].'" alt="Image" class="category-image">
                    </div>
                    <div class="category-text-container">
                        <div class="category-name-english">'.$row["name"].'</div>
                        <div class="category-name-bengali">'.$row["name_bn"].'</div>
                    </div>
                </div>
            </a>';
    
    }
}
?>





        </div>
    </div>
    <br>

    <!-- Shop Advertisements Slider Section -->
    <section class="shop-slider-section">
        <div class="service-title-container" style="text-align: center;">
            <h2 class="service-title" style="display: inline-block; margin: 0 auto;">
                <span class="title-highlight">City Care Shops</span>
            </h2>
            <div class="title-divider" style="margin: 10px auto; width: 60px; height: 3px; background-color: #0ea5e9;">
            </div>
        </div>


        <div class="container-fluid px-3">
            <!-- Shop slider using Slick slider (which is more reliable for multiple items) -->
            <div class="shop-slider">
                <?php
            
// Function to check if remote file exists
function imageExists($url) {
    if (!$url) return false;
    if (strpos($url,'http') === 0) {
        $h = @get_headers($url);
        return is_array($h) && strpos($h[0],'200') !== false;
    }
    return file_exists(__DIR__ . '/' . ltrim($url,'/'));
}
            
            // Fetch shop data from database
            $query = "SELECT `id`, `shop_name`, `image`, `description`,mobile_no,
category_id FROM `City_Info` where is_shop=1  ORDER BY `like_count` DESC LIMIT 20";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                while ($shop = mysqli_fetch_assoc($result)) {
                    
$imageName = $shop["image"];
$primaryUrl = 'uploads/' . $imageName;
$backupUrl = 'img/' . $imageName;

// Check image existence
$imageUrl = imageExists($primaryUrl) ? $primaryUrl : $backupUrl;
                    
                    ?>
                <div class="shop-item">
                    <div class="shop-card">
                        <div class="shop-image-container">
                            <img src="<?php echo $imageUrl; ?>" alt="<?php echo $shop['shop_name']; ?>"
                                class="shop-image">
                        </div>
                        <div class="shop-info">
                            <h4 class="shop-name"><?php echo $shop['shop_name']; ?></h4>
                            <?php 
                                $shortDesc = !empty($shop['description']) ? substr($shop['description'], 0, 60) . (strlen($shop['description']) > 60 ? '...' : '') : 'Visit our shop for great deals!';
                                ?>
                            <p class="shop-description"><?php echo $shortDesc; ?></p>
                            <p class="shop-description"><b>Contact: </b><?php echo $shop['mobile_no']; ?></p>
                            <a href="<?= htmlspecialchars(city_url('order.php','vendor_id='.$shop['id'])) ?>" class="visit-shop-btn">shop
                                Now</a>
                        </div>
                    </div>
                </div>
                <?php
                }
            } else {
                // No shops found
                echo '<div class="no-shops-message">';
                echo '<p>No local businesses available at the moment.</p>';
                echo '</div>';
            }
            ?>
            </div>
        </div>
    </section>


    <link rel="stylesheet" href="css/shop-slider.css">
    <script src="js/shop-slider.js" defer></script>


    <section class="clean-app-download">
        <div class="white-container">
            <div class="app-logo-container">
                <img src="img/logo.png" alt="App Logo" class="app-logo-clean">
                <div class="mini-dots">
                    <span class="mini-dot"></span>
                    <span class="mini-dot"></span>
                    <span class="mini-dot"></span>
                </div>
            </div>
            <div class="clean-app-info">
                <div class="title-badge-wrap">
                    <h3 class="app-title-clean"><?php echo htmlspecialchars(isset($basic['city_name'])?$basic['city_name']:'City'); ?> City App</h3>
                </div>
                <p class="app-desc-clean">Smart city services in your pocket</p>

                <div class="clean-download-options">
                    <a href="https://play.google.com/store/apps/details?id=com.apps.birganjcity" class="clean-platform-btn">
                        <span class="platform-logo android-logo"></span>
                        <span>Android</span>
                        <span class="mini-arrow">?</span>
                    </a>
                    <span class="platform-divider">|</span>
                    <a href="#" class="clean-platform-btn">
                        <span class="platform-logo ios-logo"></span>
                        <span>iOS</span>
                        <span class="mini-arrow">?</span>
                    </a>
                </div>
                <div class="mini-line"></div>
            </div>
        </div>
    </section>

    <footer id="styled-footer">
        <div id="footer-content">
            <div class="footer-description">
                <div class="simple-policy">
        <h3>Emergency Services</h3>
        <div class="enhanced-hotline">
            <div class="live-indicator">
                <span class="live-dot"></span>
                <span class="live-text">Live</span>
            </div>
            <div class="hotline-content">
                <span class="hotline-label">FIRE SERVICE</span>
                <a href="tel:<?php echo htmlspecialchars(isset($basic['fire_number'])?$basic['fire_number']:'999'); ?>" class="phone-number">+88 01901023279</a>
            </div>
            <a href="tel:<?php echo htmlspecialchars(isset($basic['fire_number'])?$basic['fire_number']:'999'); ?>" class="call-button">
                <img src="img/phone_call.png" alt="Call" width="18">
            </a>
        </div>
        <br>
        
        <div class="enhanced-hotline">
            <div class="live-indicator">
                <span class="live-dot"></span>
                <span class="live-text">Live</span>
            </div>
            <div class="hotline-content">
                <span class="hotline-label">Police</span>
                <a href="tel:<?php echo htmlspecialchars(isset($basic['police_number'])?$basic['police_number']:'999'); ?>" class="phone-number">+88 01713373967</a>
            </div>
            <a href="tel:<?php echo htmlspecialchars(isset($basic['police_number'])?$basic['police_number']:'999'); ?>" class="call-button">
                <img src="img/phone_call.png" alt="Call" width="18">
            </a>
        </div>
        <br>
        <div class="enhanced-hotline">
            <div class="live-indicator">
                <span class="live-dot"></span>
                <span class="live-text">Live</span>
            </div>
            <div class="hotline-content">
                <span class="hotline-label">National Emergency Number</span>
                <a href="tel:999" class="phone-number">999</a>
            </div>
            <a href="tel:<?php echo preg_replace('/\s+/','',isset($basic['hotline_number'])?$basic['hotline_number']:''); ?>" class="call-button">
                <img src="img/phone_call.png" alt="Call" width="18">
            </a>
        </div>
    
       <div class="enhanced-hotline">
            
            <div class="live-indicator">
                <span class="live-dot"></span>
                <span class="live-text">Live</span>
            </div>
            
            <div class="hotline-content">
                <span class="hotline-label">AMBULANCE SERVICE</span>
                <a href="<?= htmlspecialchars(city_url('info.php','category=9')) ?>" class="phone-number">Click Here</a>
            </div>
           
        </div>
        <br>
    
    </div>
    </div>
    </div>
    </footer>

    <!-- Footer -->
    <footer id="styled-footer">
        <div id="footer-content">
            <div class="footer-description">
                <div class="simple-policy">
                    <h3>Our Policies</h3>
                    <div
                        style="font-family: 'Segoe UI', sans-serif; font-size: 14px; line-height: 1.6; color: #333; background-color: #f9f9f9; padding: 20px; border-radius: 10px; max-width: 800px; margin: auto;">

                        <h3 style="color: #2c3e50; font-size: 16px;">????????? ???????? (Terms and Conditions)</h3>
                        <ul style="padding-left: 20px;">
                            <li><strong>1. Smart City Service</strong> ???? ??????? ???? ????????????</li>
                            <li>2. ?????? ??????? ???? ???????????? ?????? ?????? ?? ????????? ???????? <strong>Smart
                                    City Service ????? ???</strong>?</li>
                            <li>3. ?????? ???? ??????? ???? ???????, ???? ????? ?????? ?? ???? ??? ??????? ??? ?????????
                                ????? ??????</li>
                            <li>4. ???? ????????? ???? ???? ???? ??????????? ???? ??????????? ???????????? ????????
                                ??????</li>
                        </ul>

                        <h3 style="color: #2c3e50; margin-top: 30px; font-size: 16px;">????????? ???? (Privacy Policy)
                        </h3>
                        <ul style="padding-left: 20px;">
                            <li><strong>1. Smart City Service</strong> ?????????????? ????????? ???? ???????? ???? ???
                                ???? ?????? ?????? ???? <strong>????????? ?????? ??? ??</strong>?</li>
                            <li>2. ????? ???, ??????, ??? ????? ?? ???????? ???? ????????? ????? ????? ??? ??????? ????
                                ??????? ????</li>
                            <li>3. ???? ???? ????????? ???????? ?? ???? ??????? ????????? ???????????? ???? ??????? ???
                                ???</li>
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
                        <a href="https://www.facebook.com/profile.php?id=100055940783750" class="developer-link"
                            target="_blank" rel="noopener noreferrer">
                            <span style="color: #0ea5e9;">Pranto Roy</span>
                        </a>
                        <a href="https://www.facebook.com/profile.php?id=100055940783750" target="_blank"
                            rel="noopener noreferrer">
                            <i class="fab fa-facebook" style="color: #0ea5e9; font-size: 14px;"></i>
                        </a>
                    </p>
                </div>
                <br>
            </div>
    </footer>
    <br><br><br>
    <!-- End Footer -->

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

    // Check if searchInput exists before adding event listener
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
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
                var englishName = card.querySelector('.category-name-english').textContent
                    .toLowerCase();
                var bengaliName = card.querySelector('.category-name-bengali').textContent
                    .toLowerCase();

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
    }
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

    function showChoicePopUp() {
        closeAllPopups();
        document.getElementById('choicePopup').style.display = 'flex';
    }

    function showLoginOrRegister() {
        document.body.classList.add('popup-open');
        document.getElementById('choicePopup').style.display = 'flex';
    }

    // Close all
    function closeAllPopups() {
        document.body.classList.remove('popup-open');
        document.querySelectorAll('.popup-overlay').forEach(popup => popup.style.display = 'none');
    }

    // Image preview
    document.getElementById('imageUpload').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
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
    </script>

    <!-- jquery Min JS -->
    <script src="js/jquery.min.js"></script>
    <!-- jquery Migrate JS -->
    <script src="js/jquery-migrate-3.0.0.js"></script>
    <!-- jquery Ui JS -->
    <script src="js/jquery-ui.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Main JS -->
    <script src="js/main.js"></script>

    <script>
    // Function to check if this is the first visit
    function isFirstVisit() {
        if (sessionStorage.getItem('visited') === null) {
            // Set the flag in session storage
            sessionStorage.setItem('visited', 'true');
            return true;
        }
        return false;
    }

    // Function to show the ads popup with animation
    function showAdsPopup() {
        const popup = document.getElementById('adsPopup');
        popup.style.display = 'flex';

        // Trigger animation after a small delay
        setTimeout(() => {
            popup.classList.add('active');
            startAdTimer();
        }, 100);
    }

    // Function to close the ads popup
    function closeAdsPopup() {
        const popup = document.getElementById('adsPopup');
        popup.classList.remove('active');

        // Remove from DOM after animation completes
        setTimeout(() => {
            popup.style.display = 'none';
        }, 500);
    }

    // Ad timer functionality
    function startAdTimer() {
        const timerElement = document.getElementById('adTimer');
        let timeLeft = 15;

        const timerId = setInterval(() => {
            timeLeft -= 1;
            timerElement.textContent = timeLeft;

            if (timeLeft <= 0) {
                clearInterval(timerId);
                timerElement.style.display = 'none';
            }
        }, 1000);
    }

    // Show ads popup on page load if it's the first visit
    document.addEventListener('DOMContentLoaded', function() {
        if (isFirstVisit()) {
            setTimeout(function() {
                showAdsPopup();
            }, 1500); // Show after 1.5 seconds
        }
    });

    var latitude = "";
    var longitude = "";

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition);
        } else {
            save_without_position();
        }
    }

    function showPosition(position) {

        latitude = position.coords.latitude;
        longitude = position.coords.longitude;

        var dataString = "latitude=" + latitude + "&longitude=" + longitude + '&siteit=' + 0 + '&siteid=' + 0;

        $.ajax({
            type: "POST",
            url: "API/save_visitor_info.php",
            data: dataString,
            cache: false,
            success: function(html) {

                //document.getElementById("visitor_info").innerHTML = "Total Visitor : "+html;

                // alert(html);

            }
        });

    }



    function save_without_position() {

        latitude = "";
        longitude = "";

        var dataString = "latitude=" + latitude + "&longitude=" + longitude + '&siteit=' + 0 + '&siteid=' + 0;

        $.ajax({
            type: "POST",
            url: "API/save_visitor_info.php",
            data: dataString,
            cache: false,
            success: function(html) {

                //document.getElementById("visitor_info").innerHTML = "Total Visitor : "+html;

                //alert(html);

            }
        });

    }

    $(document).ready(function() {

        // Get Visitor Data . . . 

        getLocation();

    });
    </script>
</body>

</html>