<?php
// Include database connection
include 'connection.php';

// Check if shop_id is provided
if(isset($_GET['shop_id'])) {
    $shopId = $_GET['shop_id'];
    
    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM city_care_shop_products WHERE shop_id = ?");
    $stmt->bind_param("i", $shopId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Check if there are products
    if ($result->num_rows > 0) {
        // Output data for each product
        while($row = $result->fetch_assoc()) {
            // Generate product card HTML
            ?>
            <div class="product-card">
                <div class="product-image-container">
                    <img src="<?php echo !empty($row['img_url']) ? htmlspecialchars($row['img_url']) : 'img/grocery-store.png'; ?>" alt="Product Image" class="product-image">
                    <?php if($row['product_tag']): ?>
                    <span class="product-badge badge-new"><?php echo htmlspecialchars($row['product_tag']); ?></span>
                    <?php endif; ?>
                    <button class="wishlist-btn">
                        <span class="wishlist-icon">❤️</span>
                    </button>
                    <div class="quick-view">Quick View</div>
                </div>
                <div class="product-info">
                    <h3 class="product-name"><?php echo htmlspecialchars($row['product_name']); ?></h3>
                    <div class="product-price">
                        <span class="current-price"><?php echo htmlspecialchars($row['product_price']); ?> BDT</span>
                    </div>
                    <?php if($row['product_rating'] > 0): ?>
                    <div class="rating">
                        <div class="stars">
                            <?php 
                            $rating = $row['product_rating'];
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $rating) {
                                    echo '★';
                                } else {
                                    echo '☆';
                                }
                            }
                            ?>
                        </div>
                        <span class="review-count">(<?php echo round($rating, 1); ?>)</span>
                    </div>
                    <?php endif; ?>
                    <button class="add-to-cart" data-product-id="<?php echo $row['id']; ?>">
                        <span class="cart-icon"><img src="img/add_cart.png" width="20px"></span>
                        Add to Cart
                    </button>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<div class='no-products'>No products found for this shop</div>";
    }
    
    // Close the statement
    $stmt->close();
} else {
    echo "<div class='error'>Shop ID is required</div>";
}

// Close the database connection
$conn->close();
?>