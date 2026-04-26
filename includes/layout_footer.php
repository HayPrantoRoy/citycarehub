<?php
$city_slug = $_SESSION['city_slug'] ?? null;
$qs = $city_slug ? '?city=' . urlencode($city_slug) : '';
$active = $active_page ?? 'home';
?>
<nav class="bottom-nav">
  <a href="city.php<?= $qs ?>" class="<?= $active==='home'   ? 'active':'' ?>"><i class="fa-solid fa-house"></i><span>Home</span></a>
  <a href="post.php<?= $qs ?>" class="<?= $active==='posts'  ? 'active':'' ?>"><i class="fa-solid fa-comments"></i><span>Posts</span></a>
  <a href="order.php<?= $qs ?>" class="<?= $active==='order' ? 'active':'' ?>"><i class="fa-solid fa-bag-shopping"></i><span>Shop</span></a>
  <a href="ride_share.php<?= $qs ?>" class="<?= $active==='ride' ? 'active':'' ?>"><i class="fa-solid fa-motorcycle"></i><span>Ride</span></a>
  <a href="about.php<?= $qs ?>" class="<?= $active==='about' ? 'active':'' ?>"><i class="fa-solid fa-circle-info"></i><span>About</span></a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
