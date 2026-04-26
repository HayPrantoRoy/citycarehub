<?php
/**
 * Shared bottom navigation for citizen-facing pages. Every link carries the
 * current ?city=<slug> so the target page loads data for the same city.
 *
 * Set $active_page before including (home|posts|order|about) to highlight.
 */
if (!function_exists('city_url')) { require_once __DIR__ . '/config.php'; }
$ap = $active_page ?? '';
?>
<div class="bottom-nav fixed-bottom">
    <div class="row text-center">
        <div class="col">
            <a href="<?= htmlspecialchars(city_url('city.php')) ?>" class="<?= $ap==='home'?'active':'' ?>">
                <span class="icon"><img src="img/house.png" alt="Home" style="width: 30px;"></span>
                <span>Home</span>
            </a>
        </div>
        <div class="col">
            <a href="<?= htmlspecialchars(city_url('post.php')) ?>" class="complain-btn <?= $ap==='posts'?'active':'' ?>">
                <span class="icon"><img src="img/post.png" alt="Posts" style="width: 27px;"></span>
                <span>Posts</span>
            </a>
        </div>
        <div class="col">
            <a href="<?= htmlspecialchars(city_url('order.php')) ?>" class="complain-btn <?= $ap==='order'?'active':'' ?>">
                <span class="icon"><img src="img/add_cart.png" alt="Order" style="width: 27px;"></span>
                <span>Order Now</span>
            </a>
        </div>
        <div class="col">
            <a class="complain-btn <?= $ap==='about'?'active':'' ?>" href="<?= htmlspecialchars(city_url('about.php')) ?>">
                <span class="icon"><img src="img/person.png" alt="About" style="width: 27px;"></span>
                <span>About</span>
            </a>
        </div>
    </div>
</div>
