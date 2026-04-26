<?php

// Keep your existing code and add this PHP function at the top of your file
function getShopProducts($shopId, $conn) {
    $sql = "SELECT * FROM city_care_shop_products WHERE shop_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $shopId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    return $products;
}

// Keep your existing connection code
include 'connection.php';

// Debug session variables
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/logo.png">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Medipro CSS -->
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/order.css">
    <link rel="stylesheet" href="css/responsive.css">
    <title>Order Now</title>
    <style>
    /* Product Grid Container */

    .product-card {
        margin-bottom: 24px;
    }

    /* Responsive Grid Layout */
    .col-lg-4.col-md-6.col-sm-12 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    @media (min-width: 768px) {
        .col-lg-4.col-md-6.col-sm-12 {
            flex: 0 0 25%;
            max-width: 25%;
        }
    }

    /* Product Card */
    .product-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
        height: 350px;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        border-color: #d1d5db;
    }

    /* Remove Floating Elements */
    .floating-element {
        display: none;
    }

    /* Image Section */
    .card-image-section {
        position: relative;
        height: 180px;
        overflow: hidden;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid #f1f5f9;
    }

    .product-icon {
        position: absolute;
        top: 12px;
        left: 12px;
        font-size: 18px;
        color: #6b7280;
        z-index: 2;
        padding: 8px;
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    /* Action Buttons */
    .action-buttons {
        position: absolute;
        top: 12px;
        right: 12px;
        display: flex;
        gap: 6px;
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 3;
    }

    .product-card:hover .action-buttons {
        opacity: 1;
        transform: translateY(0);
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 8px;
        background: #ffffff;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        font-size: 14px;
    }

    .action-btn:hover {
        background: #3b82f6;
        color: white;
        transform: scale(1.1);
    }

    /* Stock Badge */
    .stock-badge {
        position: absolute;
        bottom: 12px;
        left: 12px;
        padding: 4px 8px;
        background: #10b981;
        color: white;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        z-index: 2;
    }

    .stock-badge.out-of-stock {
        background: #ef4444;
    }

    /* Card Content */
    .card-content {
        padding: 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }



    .product-name {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 6px 0;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-category {
        display: inline-block;
        padding: 2px 8px;
        background: #f3f4f6;
        color: #6b7280;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Price Section */
    .price-section {
        margin: 8px 0;
    }

    .current-price {
        font-size: 20px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    /* Bottom Actions */
    .card-bottom {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-top: auto;
    }

    .view-data {
        display: flex;
        align-items: center;
        gap: 4px;
        color: #6b7280;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.3s ease;
        padding: 6px 10px;
        border-radius: 6px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
    }

    .view-data:hover {
        color: #3b82f6;
        background: #eff6ff;
        border-color: #dbeafe;
    }

    .add-to-cart {
        flex: 1;
        padding: 8px 8px;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .add-to-cart:hover {
        background: #2563eb;
        transform: translateY(-1px);
    }

    .add-to-cart:disabled {
        background: #9ca3af;
        cursor: not-allowed;
        transform: none;
    }

    .add-to-cart:disabled:hover {
        transform: none;
        background: #9ca3af;
    }

    /* No Products Message */
    .no-products-message {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 60px 20px !important;
        text-align: center !important;
        margin: 40px 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .no-products-message i {
        color: #d1d5db !important;
        margin-bottom: 20px !important;
    }

    .no-products-message h3 {
        color: #1f2937 !important;
        font-weight: 600 !important;
        margin-bottom: 10px !important;
    }

    .no-products-message p {
        color: #6b7280 !important;
    }

    /* Mobile Responsiveness */
    @media (max-width: 576px) {


        .product-card {
            height: 320px;
            width:100%;
        }

        .card-image-section {
            height: 150px;
        }

        .product-name {
            font-size: 14px;
        }

        .current-price {
            font-size: 18px;
        }

        .card-content {
            padding: 12px;
        }

        .card-bottom {
            flex-direction: column;
            gap: 8px;
        }

        .view-data {
            align-self: stretch;
            justify-content: center;
        }
    }

    /* Increase card height */
    .clean-card {
        min-height: 280px;
        /* taller card */
    }

    .clean-card {
        min-height: 240px;
        /* increased from 200px */
        margin-top: -3rem;
        /* space above the card */
        margin-bottom: 8rem;
        /* increased space below each card */
    }


    .clean-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        border-color: #d1d9e0;
    }

    .clean-card-header {
        background: #ffffff;
        padding: 2rem 2rem 1rem 2rem;
        border-bottom: 2px solid #f1f3f6;
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .order-info {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .order-number {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 800;
        display: inline-block;
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .customer-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 0.5rem 0 0 0;
    }

    .datetime-info {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.3rem;
    }

    .date-badge {
        background: #f8f9fa;
        color: #495057;
        padding: 0.5rem 1rem;
        border-radius: 15px;
        font-size: 0.85rem;
        font-weight: 600;
        border: 1px solid #e9ecef;
    }

    .time-badge {
        background: #e3f2fd;
        color: #1565c0;
        padding: 0.4rem 0.8rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .clean-card-body {
        padding: 1.5rem 2rem 2rem 2rem;
        flex: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        align-items: start;
    }

    .card-left,
    .card-right {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .info-group {
        background: #fafbfc;
        border-radius: 16px;
        padding: 1.25rem;
        border: 1px solid #f1f3f6;
        transition: all 0.3s ease;
        position: relative;
    }

    .info-group:hover {
        background: #f8f9fa;
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .info-group-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        font-size: 0.9rem;
        font-weight: 700;
        color: #667eea;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-group-title i {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .info-content {
        color: #495057;
        font-size: 0.95rem;
        line-height: 1.5;
        font-weight: 500;
    }

    .status-group {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .status-badge {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 600;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .status-badge i {
        font-size: 1rem;
    }

    .status-badge.payment-paid {
        background: #d4edda;
        color: #155724;
        border-color: #c3e6cb;
    }

    .status-badge.payment-unpaid {
        background: #f8d7da;
        color: #721c24;
        border-color: #f5c6cb;
    }

    .status-badge.delivery-delivered {
        background: #cce5ff;
        color: #004085;
        border-color: #b3d7ff;
    }

    .status-badge.delivery-pending {
        background: #fff3cd;
        color: #856404;
        border-color: #ffeaa7;
    }

    .total-section {
        grid-column: 1 / -1;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 3px solid #667eea;
        border-radius: 20px;
        padding: 1.5rem;
        text-align: center;
        margin-top: 1rem;
        position: relative;
        overflow: hidden;
    }

    .total-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(102, 126, 234, 0.05) 0%, transparent 100%);
        pointer-events: none;
    }

    .total-amount {
        font-size: 2rem;
        font-weight: 900;
        color: #667eea;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .total-label {
        font-size: 0.9rem;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.5rem;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .clean-card-body {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .total-section {
            grid-column: 1;
        }
    }

    @media (max-width: 768px) {
        .clean-card {
            min-height: 480px;
        }

        .clean-card-header {
            padding: 1.5rem 1.5rem 1rem 1.5rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .datetime-info {
            align-items: flex-start;
            flex-direction: row;
            gap: 0.5rem;
        }

        .clean-card-body {
            padding: 1.25rem 1.5rem 1.5rem 1.5rem;
        }

        .customer-name {
            font-size: 1.2rem;
        }

        .total-amount {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 576px) {
        .clean-card {
            min-height: 450px;
        }

        .clean-card-header {
            padding: 1.25rem;
        }

        .clean-card-body {
            padding: 1rem 1.25rem 1.25rem 1.25rem;
            gap: 1rem;
        }

        .info-group {
            padding: 1rem;
        }

        .customer-name {
            font-size: 1.1rem;
        }

        .order-number {
            padding: 0.6rem 1.2rem;
            font-size: 0.8rem;
        }

        .total-amount {
            font-size: 1.6rem;
        }
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .search-container {
        position: relative;
        width: 90%;
        max-width: 700px;
        background: white;
        border-radius: 50px;
        padding: 5px 5px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        transition: 0.3s ease;
    }

    .search-container:focus-within {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .search-container input {
        width: 100%;
        padding: 15px 20px 10px 50px;
        font-size: 16px;
        border: none;
        outline: none;
        background: transparent;
    }

    .search-container label {
        position: absolute;
        left: 50px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        pointer-events: none;
        transition: 0.2s ease;
    }

    .search-container input:focus+label,
    .search-container input:not(:placeholder-shown)+label {
        top: 10px;
        font-size: 12px;
        color: #555;
    }

    .search-icon-img {
        position: absolute;
        top: 50%;
        left: 18px;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        opacity: 0.6;
    }

    @media screen and (max-width: 600px) {
        .search-container input {
            font-size: 14px;
            padding-left: 45px;
        }

        .search-container label {
            left: 45px;
        }

        .search-icon-img {
            width: 18px;
            height: 18px;
            left: 15px;
        }
    }

    .category-scroll-container {
        display: flex;
        overflow-x: auto;
        gap: 12px;
        padding: 10px;
        scrollbar-width: none;
        /* Firefox */
    }

    .category-scroll-container::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari */
    }

    .category-chip {
        flex: 0 0 auto;
        padding: 8px 16px;
        background: white;
        color: #333;
        font-size: 14px;
        border-radius: 30px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        border: 1px solid #ddd;
        cursor: pointer;
        transition: 0.3s;
        white-space: nowrap;
    }

    .category-chip:hover {
        background: #007bff;
        color: #fff;
        transform: scale(1.05);
        border-color: #007bff;
    }

    @media screen and (max-width: 600px) {
        .category-chip {
            font-size: 13px;
            padding: 6px 14px;
        }
    }
    </style>

    <style>
    .search-container {
        position: relative;
        display: flex;
        align-items: center;
        max-width: 400px;
    }

    .search-icon-img {
        position: absolute;
        left: 10px;
        width: 20px;
        height: 20px;
    }

    #search {
        padding: 8px 90px 8px 35px;
        flex: 1;
    }

    .search-btn {
        position: absolute;
        right: 5px;
        padding: 6px 12px;
        background-color: #28a745;
        border: none;
        color: white;
        cursor: pointer;
        border-radius: 4px;
        margin-right: 10px;
    }
    
    
    
    </style>


</head>

<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>


    <?php $active_page = "home"; include __DIR__ . "/includes/bottom_nav.php"; ?>

    <!-- Header Section -->
    <header class="header">
        <div class="logo"><?php echo htmlspecialchars(isset($basic['city_name'])?$basic['city_name']:'City'); ?> City Care Shop</div><br>
        
        <div class="cart-container">
            <span class="cart-icon-header"><img src="img/add_cart.png" width=30px;>
            </span>
            <span class="cart-count"></span>
        </div>
    </header>

    <span>????? ?????????: ????? ??????? ?????? ?? ????? ?? ??? ???? ??????????�??????�???? 
</span>

    <!-- Tab Navigation -->
    <div class="tabs">
        <div class="tab active" data-tab="shops">Products</div>
        <div class="tab " data-tab="manual-order">Manual Order</div>
        <div class="tab" data-tab="order-list">Order List</div>
    </div>

    <div class="search-container">
        <img src="https://cdn-icons-png.flaticon.com/512/622/622669.png" alt="search" class="search-icon-img" />
        <input type="text" id="search" placeholder=" " required />
        <label for="search">Search products...</label>
        <button class="search-btn" onclick="triggerSearch()">Search</button>
    </div>
    <?php

$selected_category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$selected_vendor_id = isset($_GET['vendor_id']) ? intval($_GET['vendor_id']) : 0;
$search_keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT id,`name` FROM `city_product_categories` WHERE `is_active` = 1 ORDER BY `serial_no` ASC";
$result = $conn->query($sql);


echo '<div class="category-scroll-container">';

echo '<a href="?category_id=-1&search="" class="category-chip" style="background-color:rgb(59, 103, 69); color: white;">City Shops</a>';

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
       // echo '<div class="category-chip">' . htmlspecialchars($row['name']) . '</div>';
        $isActive = ($row['id'] == $selected_category_id) ? ' style="background-color: #28a745; color: white;"' : '';
        echo '<a href="?category_id=' . $row['id'] . '&search="" class="category-chip"'.$isActive.'>' . htmlspecialchars($row['name']) . '</a>';
    }
} else {
    echo '<div class="category-chip">No categories found</div>';
}
echo '</div>';
?>
    <br>

    <?php if($selected_category_id==-1) {  ?>

    <div class="tab-content active" id="shops-tab">
        <div class="row g-4" id="product-list-grid">
            <?php
                include "connection.php";
                
                $sql = "select *from City_Info where is_shop=1";
                $result = $conn->query($sql);
                $index = 0;

function imageExists($url) {
    if (!$url) return false;
    if (strpos($url,'http') === 0) {
        $h = @get_headers($url);
        return is_array($h) && strpos($h[0],'200') !== false;
    }
    return file_exists(__DIR__ . '/' . ltrim($url,'/'));
}
                
                while ($row = $result->fetch_assoc()) {
                    $animationDelay = ($index * 0.1) . 's';
                    $categoryIcon = ""; //getCategoryIcon($row['category_name']);

$imageName = $row["image"];
$primaryUrl = 'uploads/' . $imageName;
$backupUrl = 'img/' . $imageName;

// Check image existence
$imageUrl = imageExists($primaryUrl) ? $primaryUrl : $backupUrl;

                ?>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="product-card" style="animation-delay: <?= $animationDelay ?>;">
                    <!-- Floating Elements -->
                    <div class="floating-element"></div>
                    <div class="floating-element"></div>

                    <!-- Image Section -->
                    <div class="card-image-section">
                        <i class="product-icon <?= $categoryIcon ?>"></i>
                        <img class="product-image" src="<?= htmlspecialchars($imageUrl) ?>"
                            alt="<?= htmlspecialchars($row['shop_name']) ?>"
                            >

                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <button class="action-btn" onclick="showProductDetails(<?= $row['id'] ?>)">
                                <i class="fas fa-info"></i>
                            </button>
                            <button class="action-btn" onclick="addToWishlist(<?= $row['id'] ?>)">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>


                    </div>

                    <!-- Card Content -->
                    <div class="card-content">
                        <div class="product-header">
                            <h4 class="product-name"><?= htmlspecialchars($row['shop_name']) ?></h4>


                            <span class="product-category">City Shop</span>
                        </div>

                        <!-- Bottom Actions -->
                        <div class="card-bottom">

                            <a href="<?= htmlspecialchars(city_url('order.php','vendor_id='.$row['id'])) ?>" class="view-data"
                                data-id="<?= $row['id'] ?>" data-name="<?= htmlspecialchars($row['shop_name']) ?>"
                                data-price="" data-stock=""
                                data-description=""
                                data-image="">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Shop Now</span>
                            </a>


                        </div>
                    </div>
                </div>
            </div>
            <?php 
                    $index++;
                } 
                ?>

            <?php if ($result->num_rows == 0): ?>
            <div class="col-12">
                <div class="no-products-message"
                    style="text-align: center; padding: 60px 20px; color: rgba(255,255,255,0.8);">
                    <i class="fas fa-box-open" style="font-size: 64px; margin-bottom: 20px; opacity: 0.5;"></i>
                    <h3 style="margin-bottom: 10px; font-weight: 600;">No Shops Available</h3>
                    <p style="font-size: 16px; opacity: 0.7;">Please check back later for new shops.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php }else { ?>

    <div class="tab-content active" id="shops-tab">
        <div class="row g-4" id="product-list-grid">
            <?php
                include "connection.php";
                
                // Function to get category icon based on category name
                function getCategoryIcon($categoryName) {
                    $icons = [
                        'Electronics' => 'fas fa-mobile-alt',
                        'Computers' => 'fas fa-laptop',
                        'Audio' => 'fas fa-headphones',
                        'Photography' => 'fas fa-camera',
                        'Gaming' => 'fas fa-gamepad',
                        'Tablets' => 'fas fa-tablet-alt',
                        'Fashion' => 'fas fa-tshirt',
                        'Books' => 'fas fa-book',
                        'Home' => 'fas fa-home',
                        'Sports' => 'fas fa-dumbbell',
                        'Food' => 'fas fa-utensils',
                        'Beauty' => 'fas fa-palette',
                        'Automotive' => 'fas fa-car',
                        'Toys' => 'fas fa-robot',
                        'Health' => 'fas fa-heartbeat'
                    ];
                    
                    return isset($icons[$categoryName]) ? $icons[$categoryName] : 'fas fa-box';
                }
                
                if($selected_category_id==0 and $selected_vendor_id==0 and $search_keyword=='')
                {
                    
                    
                    $sql = "SELECT t.*
FROM (
    SELECT 
        p.id, p.Name AS name, p.description AS product_description,
        p.city_category_id, p.vendor_id, p.price, p.discount_price,
        p.stock, p.image_url, p.tags, p.is_active, p.created_at,
        c.name AS category_name,
        ci.is_shop,
        ci.is_shopname_visible,
        ci.shop_name AS shopname,
        ROW_NUMBER() OVER (PARTITION BY p.city_category_id ORDER BY RAND()) AS row_num
    FROM 
        city_products p
    LEFT JOIN city_product_categories c ON p.city_category_id = c.id
    LEFT JOIN City_Info ci ON ci.id = p.vendor_id
    WHERE 
        p.is_active = 1
    Order By RAND()
) AS t
WHERE t.row_num <= 5;
                        ";
                    
                }
                else{
                
                $sql = "SELECT p.id, p.Name AS name, p.description AS product_description,
                               p.city_category_id, p.vendor_id, p.price, p.discount_price,
                               p.stock, p.image_url, p.tags, p.is_active, p.created_at,
                               c.name as category_name, ci.is_shop, ci.is_shopname_visible,
                               ci.shop_name as shopname
                        FROM city_products p 
                        LEFT JOIN city_product_categories c ON p.city_category_id = c.id 
                        LEFT JOIN City_Info ci ON ci.id = p.vendor_id
                        WHERE p.is_active = 1 
                        AND ($selected_category_id=0 OR city_category_id=$selected_category_id) 
                        AND ($selected_vendor_id=0 OR p.vendor_id=$selected_vendor_id)
                        AND ('$search_keyword'='' OR p.Name like '%$search_keyword%' OR p.tags like '%$search_keyword%') ORDER BY RAND() ";
                }
                        
                $result = $conn->query($sql);
                $index = 0;
                
                while ($row = $result->fetch_assoc()) {
                    $animationDelay = ($index * 0.1) . 's';
                    $categoryIcon = getCategoryIcon($row['category_name']);
                    
$imageName = $row["image_url"];
$primaryUrl = 'uploads/' . $imageName;
//echo  $primaryUrl;      
                ?>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="product-card" style="animation-delay: <?= $animationDelay ?>;">
                    <!-- Floating Elements -->
                    <div class="floating-element"></div>
                    <div class="floating-element"></div>

                    <!-- Image Section -->
                    <div class="card-image-section">
                        <i class="product-icon <?= $categoryIcon ?>"></i>
                        <img class="product-image" src="<?= htmlspecialchars($primaryUrl) ?>"
                            alt="<?= htmlspecialchars($primaryUrl) ?>"
                            >

                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <button class="action-btn" onclick="showProductDetails(<?= $row['id'] ?>)">
                                <i class="fas fa-info"></i>
                            </button>
                            <button class="action-btn" onclick="addToWishlist(<?= $row['id'] ?>)">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>

                        <!-- Stock Badge -->
                        <div class="stock-badge <?= (int)$row['stock'] <= 0 ? 'out-of-stock' : '' ?>">
                            <?= (int)$row['stock'] > 0 ? 'In Stock: ' . (int)$row['stock'] : 'Out of Stock' ?>
                        </div>
                    </div>

                    <!-- Card Content -->
                    <div class="card-content">
                        <div class="product-header">
                            <h4 class="product-name"><?= htmlspecialchars($row['name'] ?? '') ?></h4>

                            <?php if (!empty($row['is_shopname_visible']) && $row['is_shopname_visible']==1) { ?>
                            <span class=""><?= htmlspecialchars($row['shopname'] ?? 'General') ?></span><br>
                            <?php } ?>
                            <span
                                class="product-category"><?= htmlspecialchars($row['category_name'] ?? 'General') ?></span>
                        </div>

                        <div class="price-section">
                            <p class="current-price">? <?= number_format($row['price'], 2) ?> BDT</p>
                        </div>

                        <!-- Bottom Actions -->
                        <div class="card-bottom">
                            <a href="#" class="view-data" data-id="<?= $row['id'] ?>"
                                data-name="<?= htmlspecialchars($row['name'] ?? '') ?>" data-price="<?= $row['price'] ?>"
                                data-stock="<?= $row['stock'] ?>"
                                data-description="<?= htmlspecialchars($row['product_description'] ?? '') ?>"
                                data-image="<?= $primaryUrl ?>" onclick="viewProductData(this)">
                                <i class="fas fa-chart-line"></i>
                                <span>View Details</span>
                            </a>

                            <button class="add-to-cart" data-product-id="<?= $row['id'] ?>"
                                <?= (int)$row['stock'] <= 0 ? 'disabled' : '' ?>>
                                <i class="fas fa-shopping-cart"></i>
                                <?= (int)$row['stock'] > 0 ? 'Buy' : 'Out of Stock' ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                    $index++;
                } 
                ?>

            <?php if ($result->num_rows == 0): ?>
            <div class="col-12">
                <div class="no-products-message"
                    style="text-align: center; padding: 60px 20px; color: rgba(255,255,255,0.8);">
                    <i class="fas fa-box-open" style="font-size: 64px; margin-bottom: 20px; opacity: 0.5;"></i>
                    <h3 style="margin-bottom: 10px; font-weight: 600;">No Products Available</h3>
                    <p style="font-size: 16px; opacity: 0.7;">Please check back later for new products.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php } ?>





    <!-- Manual Order Tab Content -->
    <div class="tab-content" id="manual-order-tab">
        <div class="modern-order">
            <div class="order-header">
                <div class="order-icon">
                    <img src="img/courier_delivery.png" width=100px; alt="Order Icon">
                </div>
                <h2>Create Manual Order</h2>
                <p>????? ?????? ??????? ???? ????????? ???? ?????</p><br>
                <ul style="
      list-style-type: disc;
      padding-left: 22px;
      margin-bottom: 20px;
      text-align: left;
      color: #444;
      font-size: 14px;
      line-height: 1.6;
    ">
                    <li>1. ?????? ???? ?? ?????? ?? ??????? ???? ????? ??????? ??????? ??? ????</li>
                    <li>2. ????????? ???? ????????? ???</li>
                    <li>3. ?????? ??????? ?? ???????? ??????? ?????</li>
                    <li>4. ???????? ????? ?? ???? (??????? ? ?????? ????? ???????? ????? ????? ????)</li>

                </ul>
            </div>

            <form id="manual-order-form">
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-user-circle"></i>
                        <h3>????????? ????</h3>
                    </div>

                    <div class="form-group">
                        <div class="input-field">
                            <i class="fas fa-user"></i>
                            <input type="text" id="customer-name" name="name"
                                value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>"
                                required placeholder="????????? ???">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-field">
                            <i class="fas fa-phone"></i>
                            <input type="tel" id="customer-phone" name="phone"
                                value="<?php echo isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : ''; ?>"
                                required placeholder="??? ?????">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-field">
                            <i class="fas fa-map-marker-alt"></i>
                            <textarea id="customer-address" name="delivery_address" required
                                placeholder="????????? ??????"><?php echo isset($_SESSION['user_address']) ? $_SESSION['user_address'] : ''; ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-box-open"></i>
                        <h3>????? ?????? ????????? ???? ???? ?????</h3>
                    </div>

                    <div class="form-group">
                        <div class="input-field">
                            <i class="fas fa-box"></i>
                            <textarea id="product-name" required placeholder="?????? ??? ??? ?????"></textarea>
                        </div>
                    </div>

                    <div class="payment-section">
                        <div class="payment-method">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>Cash on Delivery</span>
                        </div>
                        <input type="hidden" id="payment-method" value="cash">
                    </div>
                </div>

                <button type="button" class="submit-btn" id="open-confirm-modal">
                    <i class="fas fa-paper-plane"></i>
                    <span>?????? ????</span>
                </button>

            </form>
        </div>
    </div>
    <br><br><br>
    <div class="tab-content" id="order-list-tab">
        <div class="row g-4" id="order-cards">
            <?php 
if (isset($_SESSION['user_id'])) {
    $userid = (int) $_SESSION['user_id'];
} else {
    $userid = 0;
}

$where = $userid != 0 ? "WHERE com.userid = $userid" : "WHERE com.userid = 0";

$sql = "SELECT com.*, cod.product_details, st.name as staff_name, st.mobile_no as staff_mobile_no
        FROM city_order_master com 
        LEFT JOIN city_order_details cod ON com.id = cod.order_id 
        LEFT JOIN city_staff st on st.id=com.staff_id
        $where 
        ORDER BY com.id DESC";

$result = $conn->query($sql);

// Count total orders first for reverse numbering
$total_orders = $result->num_rows;
$order_counter = $total_orders;

$result->data_seek(0); // Reset result pointer

while ($row = $result->fetch_assoc()) {
    // Format the date and time
    $order_datetime = strtotime($row['order_date']);
    $order_date = date('M d, Y', $order_datetime);
    $order_time = date('h:i A', $order_datetime);
?>
            <div class="col-lg-6">
                <div class="card-container">
                    <div class="clean-card">
                        <div class="clean-card-header">
                            <div class="order-info">

                                <div> <img src="img/courier_delivery.png" width=60px;>Order No: #<?= $order_counter-- ?>
                                </div>
                                <h3 class="customer-name"><?= htmlspecialchars($row['customer_name']) ?></h3>
                            </div>
                            <div class="datetime-info">
                                <div class="date-badge"><?= $order_date ?></div>
                                <div class="time-badge"><?= $order_time ?></div>
                            </div>
                        </div>

                        <div class="clean-card-body">
                            <div class="card-left">
                                <div class="info-group">
                                    <div class="info-group-title">
                                        <img src="img/phone_call.png" width=20px;>
                                        Contact
                                    </div>
                                    <div class="info-content"><?= htmlspecialchars($row['customer_phone_no']) ?></div>
                                </div>

                                <div class="info-group">
                                    <div class="info-group-title">
                                        <img src="img/map.png" width=20px;>
                                        Address
                                    </div>
                                    <div class="info-content"><?= htmlspecialchars($row['Delivery_Address']) ?></div>
                                </div>

                                <div class="info-group">
                                    <div class="info-group-title">
                                        <img src="img/courier_delivery.png" width=40px;>
                                        Order Type
                                    </div>
                                    <div class="info-content"><?= htmlspecialchars($row['order_type']) ?></div>
                                </div>
                            </div>

                            <div class="card-right">
                                <div class="info-group">
                                    <div class="info-group-title">
                                        <img src="img/shoppingicon.png" width=20px;>
                                        Products
                                    </div>
                                    <div class="info-content"><?= htmlspecialchars($row['product_details']) ?></div>
                                </div>

                                <div class="info-group">
                                    <div class="info-group-title">
                                        <img src="img/blank_user.png" width=20px;>
                                        Delivery Man
                                    </div>
                                    <div class="info-content"><?= htmlspecialchars($row['staff_name'] ?? 'Not assigned') ?><br>
                                        <small><?= htmlspecialchars($row['staff_mobile_no'] ?? '') ?></small>
                                    </div>
                                </div>

                                <div class="info-group">
                                    <div class="info-group-title">
                                        <img src="img/premium.png" width=30px;>
                                        Status
                                    </div>
                                    <div class="status-group">
                                        <div
                                            class="status-badge <?= $row['payment_status'] == 'Paid' ? 'payment-paid' : 'payment-unpaid' ?>">
                                            <i class="bi bi-cash-coin"></i>
                                            Payment: <?= htmlspecialchars($row['payment_status']) ?>
                                        </div>
                                        <div
                                            class="status-badge <?= $row['delivery_status'] == 'Delivered' ? 'delivery-delivered' : 'delivery-pending' ?>">
                                            <i class="bi bi-check2-circle"></i>
                                            Delivery: <?= htmlspecialchars($row['delivery_status']) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="total-section">
                                <div class="total-label">Total Amount</div>
                                <div class="total-amount">?<?= number_format($row['Total_Price'], 2) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
}
$conn->close();
?>
        </div>
    </div>

    <br><br><br>
    <!-- Order Confirmation Modal -->
    <div id="confirm-modal" style="
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100vw; height: 100vh;
  background: rgba(0,0,0,0.45);
  backdrop-filter: blur(5px);
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeInModal 0.35s ease forwards;
">

        <div style="
    background: #fff;
    padding: 30px 28px;
    max-width: 460px;
    width: 90%;
    border-radius: 16px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.25);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    text-align: center;
  ">

            <!-- Image -->
            <div style="margin-bottom: 20px;">
                <img src="img/delivery.gif" alt="Order Info" style="
        width: 75%;
        max-height: 180px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      ">
            </div>

            <!-- Title -->
            <h2 style="
      font-size: 24px;
      margin-bottom: 12px;
      color: #222;
      font-weight: 700;
    ">?????? ??????? ????</h2>

            <!-- Description -->
            <p style="
      font-size: 14px;
      color: #555;
      margin-bottom: 18px;
      line-height: 1.5;
    ">
                ???? ?? ??????????? ?? ???????? ???? ???? ???? ???? ???????????? ???????? ????? ???:
            </p>

            <!-- Rules List -->
            <ul style="
      list-style-type: disc;
      padding-left: 22px;
      margin-bottom: 20px;
      text-align: left;
      color: #444;
      font-size: 14px;
      line-height: 1.6;
    ">
                <li>1. ?????? ???? ?? ?????? ?? ??????? ???? ????? ??????? ??????? ??? ????</li>
                <li>2. ????????? ???? ????????? ???</li>
                <li>3. ?????? ??????? ?? ???????? ??????? ?????</li>
                <li>4. ???????? ????? ?? ???? (??????? ? ?????? ????? ???????? ????? ????? ????)</li>

            </ul>

            <!-- Buttons Container -->
            <div style="
      display: flex;
      justify-content: center;
      gap: 18px;
      flex-wrap: wrap;
    ">
                <!-- Confirm Button -->
                <button id="confirm-order" style="
        background: linear-gradient(135deg, #00c853 0%, #64dd17 100%);
        color: white;
        border: none;
        padding: 12px 36px;
        font-size: 16px;
        font-weight: 700;
        border-radius: 30px;
        cursor: pointer;
        box-shadow: 0 6px 15px rgba(0, 200, 83, 0.4);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        min-width: 140px;
        user-select: none;
      " onmouseover="this.style.transform='scale(1.07)'; this.style.boxShadow='0 10px 28px rgba(0,200,83,0.6)'"
                    onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 6px 15px rgba(0,200,83,0.4)'">
                    Confirm
                </button>

                <!-- Cancel Button -->
                <button id="cancel-order" style="
        background: linear-gradient(135deg, #ff1744 0%, #d50000 100%);
        color: white;
        border: none;
        padding: 12px 36px;
        font-size: 16px;
        font-weight: 700;
        border-radius: 30px;
        cursor: pointer;
        box-shadow: 0 6px 15px rgba(255, 23, 68, 0.4);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        min-width: 140px;
        user-select: none;
      " onmouseover="this.style.transform='scale(1.07)'; this.style.boxShadow='0 10px 28px rgba(255,23,68,0.6)'"
                    onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 6px 15px rgba(255,23,68,0.4)'">
                    Cancel
                </button>
            </div>

        </div>
    </div>

    <!-- Fade in animation keyframes -->
    <style>
    @keyframes fadeInModal {
        0% {
            opacity: 0;
            transform: translateY(-20px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>

    </div>
    </div>



    <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="max-width: 800px;">
            <div class="modal-content"
                style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background-color: #f8f9fa; border-bottom: 1px solid #ddd;">
                    <h5 class="modal-title" id="modalProductName" style="font-weight: bold; color: #333;"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="filter: brightness(0.5);"></button>
                </div>
                <div class="modal-body"
                    style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start; padding: 20px;">
                    <!-- Left: Image -->
                    <div style="flex: 1; min-width: 250px; text-align: center;">
                        <img id="modalProductImage" src="" alt="Product Image" class="img-fluid"
                            style="width: 100%; border-radius: 10px; object-fit: cover; max-height: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    </div>

                    <!-- Right: Description & Details -->
                    <div style="flex: 2; min-width: 250px;">
                        <p id="modalProductDesc"
                            style="font-size: 1rem; color: #555; margin-bottom: 15px; line-height: 1.6;"></p>
                        <p id="modalProductPrice"
                            style="font-size: 1.25rem; color: #28a745; font-weight: bold; margin-bottom: 10px;">
                            <i class="fas fa-tag" style="color:#28a745;"></i> <span></span>
                        </p>
                        <p id="modalProductStock" style="font-size: 1rem; color: #6c757d; margin-bottom: 0;">
                            <i class="fas fa-boxes" style="color:#6c757d;"></i> <span></span>
                        </p>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ddd;">
                    <button id="addToCartBtn" class="btn btn-success add-to-cart" data-product-id=""
                        style="border-radius: 20px; padding: 8px 20px;">
                        <i class="fas fa-shopping-cart"></i> Buy
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        style="border-radius: 20px; padding: 8px 20px;">Close</button>
                </div>
            </div>
        </div>
    </div>



</body>

<script src="js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set 'manual-order' tab and content active by default
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

    const defaultTab = document.querySelector('.tab[data-tab="shops"]');
    const defaultContent = document.getElementById('shops-tab');


    if (defaultTab && defaultContent) {
        defaultTab.classList.add('active');
        defaultContent.classList.add('active');
    }

    // Tab switching
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Remove active class from all tabs and content
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove(
                'active'));

            // Add active class to clicked tab and corresponding content
            this.classList.add('active');
            const tabId = this.getAttribute('data-tab') + '-tab';
            document.getElementById(tabId).classList.add('active');

            // Hide shop products tab when switching to other tabs
            document.getElementById('shop-products-tab').classList.remove('active');
        });
    });

    // Visit Shop Products button click
    const visitShopButtons = document.querySelectorAll('.visit-shop-btn');
    visitShopButtons.forEach(button => {
        button.addEventListener('click', function() {
            const shopId = this.getAttribute('data-shop-id');
            const shopName = this.closest('.shop-info').querySelector('.shop-name').textContent;

            // Hide all tab content
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove(
                'active'));

            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));

            // Show shop products tab
            document.getElementById('shop-products-tab').classList.add('active');

            // Update shop name in the header
            document.getElementById('current-shop-name').textContent = shopName + ' Products';

            // Load products for the shop
            loadShopProducts(shopId);
        });
    });

    // Back to shops button
    document.getElementById('back-to-shops').addEventListener('click', function() {
        // Hide shop products tab
        document.getElementById('shop-products-tab').classList.remove('active');

        // Show shops tab
        document.getElementById('shops-tab').classList.add('active');

        // Set shops tab as active
        document.querySelector('.tab[data-tab="shops"]').classList.add('active');
    });

    // Function to load shop products using AJAX - Make it globally accessible
    window.loadShopProducts = function(shopId) {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'get_shop_products.php?shop_id=' + shopId, true);

        xhr.onload = function() {
            if (this.status === 200) {
                document.getElementById('shop-products-grid').innerHTML = this.responseText;
                // Dispatch an event to signal that new content has been loaded
                const event = new CustomEvent('shopProductsLoaded');
                document.dispatchEvent(event);
            }
        };

        xhr.send();
    };

    // Listen for the custom event
    document.addEventListener('shopProductsLoaded', function() {
        // If there's custom code that needs to run after products are loaded,
        // you can put it here
    });
});
</script>
<script>
// JavaScript for cart functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize cart from localStorage or create empty cart
    let cart = JSON.parse(localStorage.getItem('citycare_cart')) || [];

    // Update cart count display
    updateCartCount();

    // Function to update cart count in header
    function updateCartCount() {
        let totalItems = 0;

        // Calculate total items in cart
        cart.forEach(item => {
            totalItems += item.quantity;
        });

        // Update the cart count display
        const cartCountElement = document.querySelector('.cart-count');
        if (cartCountElement) {
            cartCountElement.textContent = totalItems;

            // Make count visible if items exist
            if (totalItems > 0) {
                cartCountElement.style.display = '';
            } else {
                cartCountElement.style.display = 'none';
            }
        }
    }

    function addToCart(productId, productCard = null) {
        let productName, productPrice, productImage;

        if (productCard) {
            // Get data from the product card DOM
            productName = productCard.querySelector('.product-name').textContent.trim();
            const productPriceText = productCard.querySelector('.current-price').textContent.trim();
            productPrice = parseFloat(productPriceText.replace(/[^\d.]/g, '')); // remove currency symbols
            productImage = productCard.querySelector('.product-image').getAttribute('src');
        } else {
            // Get data from modal elements
            productName = document.getElementById('modalProductName').textContent.trim();

            // Modal price text example: "<i ...></i> $123.45", so get innerText and parse
            const modalPriceElem = document.getElementById('modalProductPrice');
            const priceText = modalPriceElem.textContent || modalPriceElem.innerText;
            productPrice = parseFloat(priceText.replace(/[^\d.]/g, ''));

            productImage = document.getElementById('modalProductImage').getAttribute('src');
        }

        // Check if product already exists in cart
        const existingProductIndex = cart.findIndex(item => item.id === productId);

        if (existingProductIndex !== -1) {
            // Product exists, increase quantity
            cart[existingProductIndex].quantity += 1;
        } else {
            // Add new product to cart
            cart.push({
                id: productId,
                name: productName,
                price: productPrice,
                image: productImage,
                quantity: 1
            });
        }

        // Save cart to localStorage
        localStorage.setItem('citycare_cart', JSON.stringify(cart));

        // Redirect to cart page immediately
        window.location.href = '<?= htmlspecialchars(city_url("cart.php")) ?>';
    }


    // Function to show notification
    function showNotification(message) {
        // Create notification element if it doesn't exist
        let notification = document.getElementById('cart-notification');
        if (!notification) {
            notification = document.createElement('div');
            notification.id = 'cart-notification';
            notification.className = 'notification';
            document.body.appendChild(notification);
        }

        // Set message and show notification
        notification.textContent = message;
        notification.classList.add('show');

        // Hide notification after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
    }

    // Add click event for cart icon in header to navigate to cart page
    const cartIcon = document.querySelector('.cart-icon-header');
    if (cartIcon) {
        cartIcon.addEventListener('click', function() {
            window.location.href = '<?= htmlspecialchars(city_url("cart.php")) ?>';
        });
    }

    // Add click event listeners to initial "Add to Cart" buttons
    addCartButtonListeners();

    // Function to add event listeners to all "Add to Cart" buttons
    function addCartButtonListeners() {
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        addToCartButtons.forEach(button => {
            // Skip if button already has an event listener
            if (button.getAttribute('data-listener') === 'true') return;

            button.setAttribute('data-listener', 'true');
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const productCard = this.closest('.product-card');
                addToCart(productId, productCard);
            });
        });
    }

    // Add event listener for AJAX loaded content
    // This will run after shop products are loaded
    function setupMutationObserver() {
        // Target the products grid
        const productsGrid = document.getElementById('shop-products-grid');

        if (productsGrid) {
            // Create a MutationObserver to watch for changes
            const observer = new MutationObserver(function(mutations) {
                // When content changes, add event listeners to new buttons
                addCartButtonListeners();
            });

            // Start observing the target node
            observer.observe(productsGrid, {
                childList: true,
                subtree: true
            });
        }
    }

    // Setup the mutation observer
    setupMutationObserver();

    // Modify the loadShopProducts function to add event listeners after loading
    const originalLoadShopProducts = window.loadShopProducts;
    if (typeof originalLoadShopProducts === 'function') {
        window.loadShopProducts = function(shopId) {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'get_shop_products.php?shop_id=' + shopId, true);

            xhr.onload = function() {
                if (this.status === 200) {
                    document.getElementById('shop-products-grid').innerHTML = this.responseText;
                    // Add event listeners to the newly loaded buttons
                    addCartButtonListeners();
                }
            };

            xhr.send();
        };
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('manual-order-form');
    const openModalBtn = document.getElementById('open-confirm-modal');
    let formData = {};

    // ? Only show modal on button click � not on page load
    openModalBtn.addEventListener('click', function() {
        // Get and store form values
        formData = {
            name: document.getElementById('customer-name').value,
            phone: document.getElementById('customer-phone').value,
            address: document.getElementById('customer-address').value,
            product: document.getElementById('product-name').value,
            payment: 'Cash On Delivery - Pending'
        };

        // Validate
        if (!formData.name || !formData.phone || !formData.address || !formData.product) {
            alert('Please fill in all fields before proceeding.');
            return;
        }

        // ? Now show modal
        document.getElementById('confirm-modal').style.display = 'flex';
    });

    // Submit if confirmed
    document.getElementById('confirm-order').onclick = function() {
        document.getElementById('confirm-modal').style.display = 'none';

        fetch('API/AddManualOrder.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    form.reset();
                    window.location.href = window.location.pathname + "?IsOrder=1";
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Something went wrong. Please try again.');
            });
    };

    // Cancel hides modal
    document.getElementById('cancel-order').onclick = function() {
        document.getElementById('confirm-modal').style.display = 'none';
    };

    // ? Make sure modal is hidden even when IsOrder=1
    document.getElementById('confirm-modal').style.display = 'none';

    // Handle tab logic if redirected
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('IsOrder') === "1") {
        const orderListTab = document.querySelector('.tab[data-tab="order-list"]');
        if (orderListTab) {
            orderListTab.click();
            orderListTab.classList.add("active");
            orderListTab.style.display = "block";
        }
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
});
</script>

<script>
// Product Details Function
function showProductDetails(productId) {
    console.log('Show details for product:', productId);
    // Implement your details modal here
}

// View Product Data Function
function viewProductData(element) {
    const productId = element.dataset.id;
    const productName = element.dataset.name;
    const productPrice = element.dataset.price;
    const productStock = element.dataset.stock;
    const productDesc = element.dataset.description;
    const productImage = element.dataset.image;

    // Set modal content
    document.getElementById('modalProductName').innerText = productName;
    document.getElementById('modalProductPrice').innerText = "Price: ?" + productPrice;
    document.getElementById('modalProductStock').innerText = "Stock: " + productStock;
    document.getElementById('modalProductDesc').innerText = productDesc;
    document.getElementById('modalProductImage').src = productImage;

    // Update Buy button
    const buyBtn = document.getElementById('addToCartBtn');
    buyBtn.setAttribute('data-product-id', productId);

    if (parseInt(productStock) <= 0) {
        buyBtn.disabled = true;
        buyBtn.innerHTML = '<i class="fas fa-ban"></i> Out of Stock';
        buyBtn.classList.remove('btn-success');
        buyBtn.classList.add('btn-secondary');
    } else {
        buyBtn.disabled = false;
        buyBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Buy';
        buyBtn.classList.remove('btn-secondary');
        buyBtn.classList.add('btn-success');
    }

    // Show modal
    new bootstrap.Modal(document.getElementById('productModal')).show();
    //$('#productModal').modal('show');
    //document.getElementById('productModal').style.display = 'flex';

}


// Add to cart functionality
document.addEventListener('DOMContentLoaded', function() {
    const addToCartBtns = document.querySelectorAll('.add-to-cart');

    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            console.log('Add to cart:', productId);
            // Implement your add to cart functionality here
        });
    });

    // Card entrance animation
    const cards = document.querySelectorAll('.product-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.style.animation = 'fadeInUp 0.6s ease-out forwards';
    });
});

// Entrance animation keyframes
const style = document.createElement('style');
style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
document.head.appendChild(style);

function triggerSearch() {
    const keyword = encodeURIComponent(document.getElementById('search').value.trim());
    const urlParams = new URLSearchParams(window.location.search);
    const categoryId = urlParams.get('category_id') || '';
    window.location.href = `?search=${keyword}&category_id=0`;
}

// Optional: Fill input from URL if present
document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    const searchValue = urlParams.get('search');
    if (searchValue) {
        document.getElementById('search').value = decodeURIComponent(searchValue);
    }
});
</script>

</html>