<?php
/**
 * CityCareHub - Per-City Database Bootstrap
 *
 * Creates a new database (citycare_city{id}) with all tables, views,
 * and seed data that every city needs to run.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/connection.php';

/**
 * Create a new city database and populate it with schema + seed data.
 *
 * @param int   $city_id Internal cities.id from the master DB
 * @param array $basic   Basic info: city_name, city_name_bn, owner_name, owner_email,
 *                       owner_phone, owner_password, address, logo, cover_image,
 *                       lat, lng, theme_color, description
 * @return array [db_name, success, message]
 */
function bootstrap_city_db($city_id, array $basic) {
    $server = db_connect();
    if (!$server) return [null, false, 'Could not connect to MySQL server.'];

    $db_name = CITY_DB_PREFIX . (int)$city_id;
    $safe = preg_replace('/[^a-zA-Z0-9_]/', '', $db_name);

    // Create the database
    if (!$server->query("CREATE DATABASE IF NOT EXISTS `$safe` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
        return [null, false, 'Failed to create database: ' . $server->error];
    }

    // Connect to the new DB
    $conn = db_connect($safe);
    if (!$conn) return [$safe, false, 'Created DB but could not connect.'];

    // ---- Schema ----
    $stmts = [];

    // cty_category (services list)
    $stmts[] = "CREATE TABLE IF NOT EXISTS `cty_category` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(150) NOT NULL,
        `name_bn` VARCHAR(150) DEFAULT NULL,
        `image` VARCHAR(255) DEFAULT NULL,
        `icon` VARCHAR(100) DEFAULT NULL,
        `view_count` INT DEFAULT 0,
        `serial_no` INT DEFAULT 0,
        `is_active` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // City_Info (businesses / shops listed under a category)
    $stmts[] = "CREATE TABLE IF NOT EXISTS `City_Info` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `category_id` INT NOT NULL,
        `shop_name` VARCHAR(255) NOT NULL,
        `owner_name` VARCHAR(150) DEFAULT NULL,
        `mobile_no` VARCHAR(30) DEFAULT NULL,
        `address` VARCHAR(255) DEFAULT NULL,
        `description` TEXT,
        `image` VARCHAR(255) DEFAULT NULL,
        `like_count` INT DEFAULT 0,
        `view_count` INT DEFAULT 0,
        `is_shop` TINYINT(1) DEFAULT 0,
        `is_shopname_visible` TINYINT(1) DEFAULT 1,
        `is_active` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX(`category_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // City_News (marquee news)
    $stmts[] = "CREATE TABLE IF NOT EXISTS `City_News` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `headline` VARCHAR(500) NOT NULL,
        `link` VARCHAR(500) DEFAULT NULL,
        `is_active` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // city_product_categories
    $stmts[] = "CREATE TABLE IF NOT EXISTS `city_product_categories` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(150) NOT NULL,
        `icon` VARCHAR(100) DEFAULT NULL,
        `image` VARCHAR(255) DEFAULT NULL,
        `serial_no` INT DEFAULT 0,
        `is_active` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // city_products
    $stmts[] = "CREATE TABLE IF NOT EXISTS `city_products` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `Name` VARCHAR(255) NOT NULL,
        `description` TEXT,
        `city_category_id` INT DEFAULT NULL,
        `vendor_id` INT DEFAULT NULL,
        `price` DECIMAL(12,2) DEFAULT 0.00,
        `discount_price` DECIMAL(12,2) DEFAULT NULL,
        `stock` INT DEFAULT 0,
        `image_url` VARCHAR(255) DEFAULT NULL,
        `tags` VARCHAR(255) DEFAULT NULL,
        `is_active` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX(`city_category_id`), INDEX(`vendor_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // city_order_master
    $stmts[] = "CREATE TABLE IF NOT EXISTS `city_order_master` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `userid` INT DEFAULT 0,
        `order_type` VARCHAR(50) DEFAULT 'Shop',
        `customer_name` VARCHAR(150) DEFAULT NULL,
        `customer_phone_no` VARCHAR(30) DEFAULT NULL,
        `Delivery_Address` VARCHAR(500) DEFAULT NULL,
        `order_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `payment_status` VARCHAR(50) DEFAULT 'Cash on Delivery',
        `delivery_status` VARCHAR(50) DEFAULT 'Pending',
        `Total_Price` DECIMAL(12,2) DEFAULT 0.00,
        `staff_id` INT DEFAULT NULL,
        `assigned_to` INT DEFAULT NULL,
        INDEX(`userid`), INDEX(`delivery_status`), INDEX(`staff_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // city_order_details
    $stmts[] = "CREATE TABLE IF NOT EXISTS `city_order_details` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `order_id` INT NOT NULL,
        `product_id` INT DEFAULT NULL,
        `product_details` VARCHAR(500) DEFAULT NULL,
        `Quantity` INT DEFAULT 0,
        `Price` DECIMAL(12,2) DEFAULT 0.00,
        `Total_Price` DECIMAL(12,2) DEFAULT 0.00,
        INDEX(`order_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // city_staff (per-city staff)
    $stmts[] = "CREATE TABLE IF NOT EXISTS `city_staff` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(150) NOT NULL,
        `mobile_no` VARCHAR(30) NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `address` VARCHAR(500) DEFAULT NULL,
        `type` VARCHAR(50) DEFAULT 'Delivery',
        `prefered_shift` VARCHAR(50) DEFAULT 'Day',
        `image` VARCHAR(255) DEFAULT NULL,
        `is_available` TINYINT(1) DEFAULT 1,
        `is_active` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `uniq_mobile` (`mobile_no`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // distance_based_pricing
    $stmts[] = "CREATE TABLE IF NOT EXISTS `distance_based_pricing` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `location_en` VARCHAR(150) NOT NULL,
        `location_bn` VARCHAR(150) DEFAULT NULL,
        `distance_km` DECIMAL(6,2) DEFAULT NULL,
        `one_way_single` DECIMAL(10,2) DEFAULT 0,
        `return_trip_single` DECIMAL(10,2) DEFAULT 0,
        `one_way_double` DECIMAL(10,2) DEFAULT 0,
        `return_trip_double` DECIMAL(10,2) DEFAULT 0,
        `is_active` TINYINT(1) DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // city_ride_request
    $stmts[] = "CREATE TABLE IF NOT EXISTS `city_ride_request` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `userid` INT NOT NULL,
        `locationid` INT NOT NULL,
        `ride_type` VARCHAR(50) NOT NULL,
        `price` DECIMAL(10,2) DEFAULT 0,
        `ride_date_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `userName` VARCHAR(150) DEFAULT NULL,
        `userPhone` VARCHAR(30) DEFAULT NULL,
        `userAddress` VARCHAR(500) DEFAULT NULL,
        `status` VARCHAR(50) DEFAULT 'Pending',
        `staff_id` INT DEFAULT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX(`userid`), INDEX(`status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // (city_available_rides is defined lower in this file alongside the
    //  other legacy BCC tables so both old and new column names coexist.)

    // posts
    $stmts[] = "CREATE TABLE IF NOT EXISTS `posts` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT DEFAULT 0,
        `user_name` VARCHAR(150) DEFAULT NULL,
        `profile_pic` VARCHAR(255) DEFAULT NULL,
        `post_text` TEXT,
        `post_image` VARCHAR(255) DEFAULT NULL,
        `post_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `reactions` INT DEFAULT 0,
        `is_active` TINYINT(1) DEFAULT 1,
        INDEX(`user_id`), INDEX(`post_date`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // comments
    $stmts[] = "CREATE TABLE IF NOT EXISTS `comments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `post_id` INT NOT NULL,
        `comment_text` TEXT,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX(`post_id`), INDEX(`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // reactions
    $stmts[] = "CREATE TABLE IF NOT EXISTS `reactions` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `post_id` INT NOT NULL,
        `reactions` TINYINT DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `uniq_user_post` (`user_id`,`post_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // basic_info (city basic profile stored locally in city DB)
    $stmts[] = "CREATE TABLE IF NOT EXISTS `basic_info` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `city_name` VARCHAR(150) NOT NULL,
        `city_name_bn` VARCHAR(150) DEFAULT NULL,
        `owner_name` VARCHAR(150) DEFAULT NULL,
        `mobile` VARCHAR(30) DEFAULT NULL,
        `email` VARCHAR(150) DEFAULT NULL,
        `address` VARCHAR(500) DEFAULT NULL,
        `logo` VARCHAR(255) DEFAULT NULL,
        `cover_image` VARCHAR(255) DEFAULT NULL,
        `lat` DECIMAL(10,6) DEFAULT NULL,
        `lng` DECIMAL(10,6) DEFAULT NULL,
        `theme_color` VARCHAR(20) DEFAULT '#e91e63',
        `description` TEXT,
        `hotline_number` VARCHAR(30) DEFAULT NULL,
        `fire_number` VARCHAR(30) DEFAULT '999',
        `police_number` VARCHAR(30) DEFAULT '999',
        `ambulance_category_id` INT DEFAULT NULL,
        `play_store_link` VARCHAR(500) DEFAULT NULL,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // visitors (anonymous visit log)
    $stmts[] = "CREATE TABLE IF NOT EXISTS `visitors` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `latitude` VARCHAR(30) DEFAULT NULL,
        `longitude` VARCHAR(30) DEFAULT NULL,
        `ip` VARCHAR(50) DEFAULT NULL,
        `user_agent` VARCHAR(500) DEFAULT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX(`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // city_available_rides (riders post the rides they're about to make).
    // Schema carries both new + legacy BCC column names so any copied page
    // keeps working without query rewrites.
    $stmts[] = "CREATE TABLE IF NOT EXISTS `city_available_rides` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `rider_id` INT NOT NULL,
        `staff_id` INT DEFAULT NULL,
        `from_location` VARCHAR(150) DEFAULT NULL,
        `to_location`   VARCHAR(150) DEFAULT NULL,
        `destination`   VARCHAR(255) NOT NULL,
        `ride_type`     VARCHAR(50)  DEFAULT 'Bike',
        `price`         DECIMAL(10,2) DEFAULT 0,
        `seats_available` INT DEFAULT 1,
        `ride_datetime` DATETIME NOT NULL,
        `description`   VARCHAR(500) DEFAULT NULL,
        `entry_date`    DATETIME DEFAULT CURRENT_TIMESTAMP,
        `is_active`     TINYINT(1) DEFAULT 1,
        INDEX(`rider_id`), INDEX(`ride_datetime`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // ad_slides (for homepage slider)
    $stmts[] = "CREATE TABLE IF NOT EXISTS `ad_slides` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(200) DEFAULT NULL,
        `image` VARCHAR(255) NOT NULL,
        `link` VARCHAR(500) DEFAULT NULL,
        `serial_no` INT DEFAULT 0,
        `is_active` TINYINT(1) DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // citycare_users (per-city citizen/profile accounts - BCC-compatible schema).
    // Each city has its own user list. Users register, login, post, order, and
    // request rides strictly within their city scope.
    $stmts[] = "CREATE TABLE IF NOT EXISTS `citycare_users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `full_name` VARCHAR(150) NOT NULL,
        `address` VARCHAR(500) DEFAULT NULL,
        `phone` VARCHAR(30) NOT NULL,
        `email` VARCHAR(150) DEFAULT NULL,
        `password` VARCHAR(255) NOT NULL,
        `image` VARCHAR(255) DEFAULT NULL,
        `is_user_active` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `uniq_phone` (`phone`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    // Execute all
    foreach ($stmts as $sql) {
        if (!$conn->query($sql)) {
            return [$safe, false, 'Schema error: ' . $conn->error];
        }
    }

    // Views
    $conn->query("DROP VIEW IF EXISTS `reaction_comment_count_vw`");
    $conn->query("CREATE VIEW `reaction_comment_count_vw` AS
        SELECT p.id AS post_id,
               COALESCE((SELECT COUNT(*) FROM reactions r WHERE r.post_id = p.id),0) AS reaction_count,
               COALESCE((SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id),0) AS comment_count
        FROM posts p");

    $conn->query("DROP VIEW IF EXISTS `city_products_vw`");
    $conn->query("CREATE VIEW `city_products_vw` AS
        SELECT p.*, c.name AS category_name
        FROM city_products p
        LEFT JOIN city_product_categories c ON p.city_category_id = c.id");

    // Legacy BCC view - some pages still query this name with the old column list.
    $conn->query("DROP VIEW IF EXISTS `city_care_shop_products`");
    $conn->query("CREATE VIEW `city_care_shop_products` AS
        SELECT p.id, p.vendor_id AS shop_id, p.Name AS product_name,
               p.price AS product_price, p.image_url AS img_url,
               p.tags AS product_tag, 0 AS product_rating, p.stock, p.is_active
        FROM city_products p
        WHERE p.is_active = 1");

    // ---- Seed data ----

    // Insert basic_info row
    $stmt = $conn->prepare("INSERT INTO basic_info
        (city_name, city_name_bn, owner_name, mobile, email, address, logo, cover_image, lat, lng, theme_color, description)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $lat = $basic['lat']   !== '' ? $basic['lat']   : null;
    $lng = $basic['lng']   !== '' ? $basic['lng']   : null;
    $stmt->bind_param('ssssssssddss',
        $basic['city_name'], $basic['city_name_bn'], $basic['owner_name'],
        $basic['owner_phone'], $basic['owner_email'], $basic['address'],
        $basic['logo'], $basic['cover_image'], $lat, $lng,
        $basic['theme_color'], $basic['description']);
    $stmt->execute();

    // Default service categories (based on original BCC services)
    seed_default_categories($conn);
    // Default product categories
    seed_default_product_categories($conn);
    // Welcome news
    $conn->query("INSERT INTO City_News (headline, link, is_active) VALUES
        ('Welcome to " . $conn->real_escape_string($basic['city_name']) . " - your smart city hub', '', 1)");
    // Default distance pricing row
    $conn->query("INSERT INTO distance_based_pricing (location_en, location_bn, distance_km, one_way_single, return_trip_single, one_way_double, return_trip_double)
        VALUES ('City Center', 'শহর কেন্দ্র', 1.00, 50, 90, 70, 120)");

    return [$safe, true, 'City database created successfully.'];
}

/**
 * Idempotent schema upgrades for an existing city DB.
 * Called lazily from includes/connection.php once per request when a
 * city is active. Uses MariaDB/MySQL 8 "IF NOT EXISTS" column syntax.
 *
 * Add new ALTERs here whenever a column/table is introduced so older
 * city DBs catch up automatically on next request.
 */
function migrate_city_db(mysqli $conn) {
    $alters = [
        // City_Info: columns used by order.php shop list / info.php
        "ALTER TABLE `City_Info`  ADD COLUMN IF NOT EXISTS `view_count`          INT       DEFAULT 0",
        "ALTER TABLE `City_Info`  ADD COLUMN IF NOT EXISTS `is_shop`             TINYINT(1) DEFAULT 0",
        "ALTER TABLE `City_Info`  ADD COLUMN IF NOT EXISTS `is_shopname_visible` TINYINT(1) DEFAULT 1",
        "ALTER TABLE `City_Info`  ADD COLUMN IF NOT EXISTS `is_active`           TINYINT(1) DEFAULT 1",

        // cty_category
        "ALTER TABLE `cty_category` ADD COLUMN IF NOT EXISTS `icon`      VARCHAR(100) DEFAULT NULL",
        "ALTER TABLE `cty_category` ADD COLUMN IF NOT EXISTS `serial_no` INT          DEFAULT 0",
        "ALTER TABLE `cty_category` ADD COLUMN IF NOT EXISTS `view_count` INT         DEFAULT 0",

        // city_products
        "ALTER TABLE `city_products` ADD COLUMN IF NOT EXISTS `description`    TEXT",
        "ALTER TABLE `city_products` ADD COLUMN IF NOT EXISTS `discount_price` DECIMAL(12,2) DEFAULT NULL",
        "ALTER TABLE `city_products` ADD COLUMN IF NOT EXISTS `tags`           VARCHAR(255)  DEFAULT NULL",

        // city_order_master
        "ALTER TABLE `city_order_master` ADD COLUMN IF NOT EXISTS `assigned_to` INT DEFAULT NULL",
        "ALTER TABLE `city_order_master` ADD COLUMN IF NOT EXISTS `staff_id`    INT DEFAULT NULL",

        // city_available_rides (legacy BCC + new column names coexist)
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `rider_id`        INT          DEFAULT 0",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `staff_id`        INT          DEFAULT NULL",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `from_location`   VARCHAR(150) DEFAULT NULL",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `to_location`     VARCHAR(150) DEFAULT NULL",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `destination`     VARCHAR(255) DEFAULT NULL",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `ride_type`       VARCHAR(50)  DEFAULT 'Bike'",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `price`           DECIMAL(10,2) DEFAULT 0",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `seats_available` INT          DEFAULT 1",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `ride_datetime`   DATETIME     DEFAULT CURRENT_TIMESTAMP",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `description`     VARCHAR(500) DEFAULT NULL",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `entry_date`      DATETIME     DEFAULT CURRENT_TIMESTAMP",
        "ALTER TABLE `city_available_rides` ADD COLUMN IF NOT EXISTS `is_active`       TINYINT(1)   DEFAULT 1",

        // city_ride_request
        "ALTER TABLE `city_ride_request` ADD COLUMN IF NOT EXISTS `status`      VARCHAR(30) DEFAULT 'Pending'",
        "ALTER TABLE `city_ride_request` ADD COLUMN IF NOT EXISTS `assigned_to` INT         DEFAULT NULL",

        // basic_info (emergency + play store)
        "ALTER TABLE `basic_info` ADD COLUMN IF NOT EXISTS `hotline_number`        VARCHAR(30)  DEFAULT NULL",
        "ALTER TABLE `basic_info` ADD COLUMN IF NOT EXISTS `fire_number`           VARCHAR(30)  DEFAULT '999'",
        "ALTER TABLE `basic_info` ADD COLUMN IF NOT EXISTS `police_number`         VARCHAR(30)  DEFAULT '999'",
        "ALTER TABLE `basic_info` ADD COLUMN IF NOT EXISTS `ambulance_category_id` INT          DEFAULT NULL",
        "ALTER TABLE `basic_info` ADD COLUMN IF NOT EXISTS `play_store_link`       VARCHAR(500) DEFAULT NULL",
    ];
    foreach ($alters as $sql) {
        // Swallow errors silently - older MySQL without IF NOT EXISTS will
        // bounce for already-present columns and that's fine.
        @$conn->query($sql);
    }

    // Ensure the legacy BCC shop-product view exists on older city DBs.
    @$conn->query("CREATE OR REPLACE VIEW `city_care_shop_products` AS
        SELECT p.id, p.vendor_id AS shop_id, p.Name AS product_name,
               p.price AS product_price, p.image_url AS img_url,
               p.tags AS product_tag, 0 AS product_rating, p.stock, p.is_active
        FROM city_products p
        WHERE p.is_active = 1");

    // Ensure city_available_rides table exists on legacy DBs.
    @$conn->query("CREATE TABLE IF NOT EXISTS `city_available_rides` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `rider_id` INT NOT NULL,
        `destination` VARCHAR(255) NOT NULL,
        `ride_datetime` DATETIME NOT NULL,
        `description` VARCHAR(500) DEFAULT NULL,
        `entry_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `is_active` TINYINT(1) DEFAULT 1,
        INDEX(`rider_id`), INDEX(`ride_datetime`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Ensure visitor + ad_slides tables exist on legacy DBs.
    @$conn->query("CREATE TABLE IF NOT EXISTS `visitors` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `latitude` VARCHAR(30) DEFAULT NULL,
        `longitude` VARCHAR(30) DEFAULT NULL,
        `ip` VARCHAR(50) DEFAULT NULL,
        `user_agent` VARCHAR(500) DEFAULT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX(`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    @$conn->query("CREATE TABLE IF NOT EXISTS `ad_slides` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(200) DEFAULT NULL,
        `image` VARCHAR(255) NOT NULL,
        `link` VARCHAR(500) DEFAULT NULL,
        `serial_no` INT DEFAULT 0,
        `is_active` TINYINT(1) DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Ensure per-city citycare_users table exists (BCC-compatible).
    @$conn->query("CREATE TABLE IF NOT EXISTS `citycare_users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `full_name` VARCHAR(150) NOT NULL,
        `address` VARCHAR(500) DEFAULT NULL,
        `phone` VARCHAR(30) NOT NULL,
        `email` VARCHAR(150) DEFAULT NULL,
        `password` VARCHAR(255) NOT NULL,
        `image` VARCHAR(255) DEFAULT NULL,
        `is_user_active` TINYINT(1) DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `uniq_phone` (`phone`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function seed_default_categories(mysqli $conn) {
    $cats = [
        ['Pharmacy',            'ফার্মেসি',           'pharmacy.png',          'fa-solid fa-capsules'],
        ['Doctor Chambers',     'ডাক্তার চেম্বার',   'doctorchambers.png',    'fa-solid fa-user-doctor'],
        ['Clinic',              'ক্লিনিক',            'clinic.png',            'fa-solid fa-hospital'],
        ['Grocery Store',       'মুদি দোকান',         'grocery-store.png',     'fa-solid fa-basket-shopping'],
        ['Restaurant',          'রেস্টুরেন্ট',        'restaurant.png',        'fa-solid fa-utensils'],
        ['Hotel',               'হোটেল',              'hotel.png',             'fa-solid fa-hotel'],
        ['Electrician',         'ইলেকট্রিশিয়ান',   'electrician.png',       'fa-solid fa-bolt'],
        ['Plumber',             'প্লাম্বার',          'plumber.png',           'fa-solid fa-faucet'],
        ['Mechanic',            'মেকানিক',           'mechanic.png',          'fa-solid fa-screwdriver-wrench'],
        ['Hardware',            'হার্ডওয়্যার',     'hardware.png',          'fa-solid fa-toolbox'],
        ['Clothes Shop',        'কাপড়ের দোকান',    'clothes-shop.png',      'fa-solid fa-shirt'],
        ['Cosmetics',           'কসমেটিকস',           'Cosmetics.png',         'fa-solid fa-spray-can'],
        ['Furniture Store',     'আসবাবপত্র',          'furniture-store.png',   'fa-solid fa-couch'],
        ['Gift Shop',           'গিফট শপ',           'gift-shop.png',         'fa-solid fa-gift'],
        ['Pet Shop',            'পোষা প্রাণী',        'pet-shop.png',          'fa-solid fa-paw'],
        ['Courier / Delivery',  'কুরিয়ার',            'courier_delivery.png',  'fa-solid fa-truck-fast'],
        ['Car Rental',          'কার রেন্টাল',        'car-rental.png',        'fa-solid fa-car'],
        ['House Rent',          'বাড়ি ভাড়া',        'house_rent.png',        'fa-solid fa-house'],
        ['Buy / Sell',          'কেনা-বেচা',          'buy_sell.png',          'fa-solid fa-right-left'],
        ['Wedding Planners',    'বিবাহ পরিকল্পনা',  'weading.png',           'fa-solid fa-ring'],
        ['Coaching',            'কোচিং',              'Coaching.png',          'fa-solid fa-chalkboard-user'],
        ['School',              'স্কুল',              'school.png',            'fa-solid fa-school'],
        ['University',          'বিশ্ববিদ্যালয়',   'university.png',        'fa-solid fa-graduation-cap'],
        ['Fire Services',       'ফায়ার সার্ভিস',   'fire_services.png',     'fa-solid fa-fire-extinguisher'],
        ['Police',              'পুলিশ',              'policeman.png',         'fa-solid fa-shield-halved'],
        ['Government',          'সরকারি',            'government.png',        'fa-solid fa-building-columns'],
        ['Post Office',         'পোস্ট অফিস',        'post-office.png',       'fa-solid fa-envelope'],
        ['Journalists',         'সাংবাদিক',           'journalist.png',        'fa-solid fa-newspaper'],
        ['Transport',           'পরিবহন',             'Transport.png',         'fa-solid fa-bus'],
        ['Gas Cylinder',        'গ্যাস সিলিন্ডার', 'gas-cylinder.png',      'fa-solid fa-fire'],
        ['Sports',              'খেলা',               'sports.png',            'fa-solid fa-futbol'],
        ['Community',           'কমিউনিটি',          'Communities.png',       'fa-solid fa-people-group'],
        ['Engineers',           'প্রকৌশলী',           'engineer.png',          'fa-solid fa-helmet-safety'],
        ['Carpenters',          'কাঠমিস্ত্রি',       'Carpenters.png',        'fa-solid fa-hammer'],
        ['Masons',              'রাজমিস্ত্রি',       'Masons.jpg',            'fa-solid fa-trowel-bricks'],
    ];
    $stmt = $conn->prepare("INSERT INTO cty_category (name, name_bn, image, icon, serial_no, is_active) VALUES (?,?,?,?,?,1)");
    $i = 1;
    foreach ($cats as $c) {
        $serial = $i++;
        $stmt->bind_param('ssssi', $c[0], $c[1], $c[2], $c[3], $serial);
        $stmt->execute();
    }
}

function seed_default_product_categories(mysqli $conn) {
    $cats = [
        ['Groceries',   'fa-solid fa-basket-shopping'],
        ['Pharmacy',    'fa-solid fa-capsules'],
        ['Food',        'fa-solid fa-burger'],
        ['Cosmetics',   'fa-solid fa-spray-can'],
        ['Electronics', 'fa-solid fa-plug'],
        ['Stationery',  'fa-solid fa-pen-nib'],
    ];
    $stmt = $conn->prepare("INSERT INTO city_product_categories (name, icon, serial_no, is_active) VALUES (?,?,?,1)");
    $i = 1;
    foreach ($cats as $c) {
        $serial = $i++;
        $stmt->bind_param('ssi', $c[0], $c[1], $serial);
        $stmt->execute();
    }
}
