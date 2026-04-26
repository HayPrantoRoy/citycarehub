<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Care Shopping Cart</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/cart_org.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>


<div class="cart-page">
    <div class="cart-header">
        <h1 class="cart-title">Your Shopping Cart</h1>
        
        <div class="progress-tracker">
            <div class="progress-step active">
                <div class="step-number">1</div>
                <div class="step-label">Cart</div>
            </div>
            <div class="progress-step">
                <div class="step-number">2</div>
                <div class="step-label">Checkout</div>
            </div>
            <div class="progress-step">
                <div class="step-number">3</div>
                <div class="step-label">Confirmation</div>
            </div>
        </div>
    </div>
    
    <div class="cart-container">
        <div class="cart-items" id="cart-items">
            <!-- Cart content will be dynamically inserted here -->
        </div>
        
        <div class="cart-summary" id="cart-summary">
            <!-- Summary content will be dynamically inserted here -->
        </div>
    </div>
    
    
</div>

<div class="notification" id="notification">
    <div class="notification-icon">
        <i class="fas fa-check"></i>
    </div>
    <div class="notification-content">
        <h4>Item Removed</h4>
        <p>Product has been removed from your cart.</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load cart data from localStorage
    const cart = JSON.parse(localStorage.getItem('citycare_cart')) || [];
    const cartItemsElement = document.getElementById('cart-items');
    const cartSummaryElement = document.getElementById('cart-summary');
    const notificationElement = document.getElementById('notification');
    
    // Sample recommended products data (in a real scenario, this would come from an API)
    
    
    // Initialize shipping method and price
    let shippingMethod = 'standard';
    let shippingPrice = 30; // Default to standard
    
    // Initialize cart subtotal
    let subtotal = 0;
    
    // Render the entire cart
    function renderCart() {
        // If cart is empty, show message
        if (cart.length === 0) {
            cartItemsElement.innerHTML = `
                <div class="cart-empty">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <p>Your Cart is Empty</p>
                    <p>Looks like you haven't added any products to your cart yet.</p>
                    <a href="index.php" class="checkout-btn">
                        <i class="fas fa-shopping-bag"></i>
                        Start Shopping
                    </a>
                </div>
            `;
            cartSummaryElement.style.display = 'none';
            
            // Still show recommended products
            renderRecommendedProducts();
            return;
        }
        
        // Build cart items HTML
        let cartHTML = '';
        
        // Reset subtotal
        subtotal = 0;
        
        // Add items with animation delay
        cart.forEach((item, index) => {
            const itemSubtotal = parseFloat(item.price) * item.quantity;
            subtotal += itemSubtotal;
            
            cartHTML += `
                <div class="cart-item cart-item-animation" data-product-id="${item.id}" style="animation-delay: ${index * 0.1}s">
                    <img src="${item.image}" alt="${item.name}" class="item-image">
                    
                    <div class="item-details">
                        <h3 class="item-name">${item.name}</h3>
                        <div class="item-price">${item.price} BDT</div>
                    </div>
                    
                    <div class="quantity-control">
                        <button class="quantity-btn decrease">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" class="quantity-input" value="${item.quantity}" min="1" max="100" readonly>
                        <button class="quantity-btn increase">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    
                    <div class="item-subtotal">${itemSubtotal.toFixed(2)} BDT</div>
                    
                    <button class="remove-btn">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
        });
        
        cartItemsElement.innerHTML = cartHTML;
        cartSummaryElement.style.display = 'block';
        
        // Render summary
        renderCartSummary();
        
        // Attach event listeners to new elements
        attachEventListeners();
    }
    
    // Render cart summary
    function renderCartSummary() {
        // Calculate total
        const total = subtotal + shippingPrice;
        
        // Build summary HTML
        let summaryHTML = `
            <h2 class="summary-header">Order Summary</h2>
            
            <div class="summary-row">
                <span>Subtotal</span>
                <span>${subtotal.toFixed(2)} BDT</span>
            </div>
            
            <div class="shipping-method">
                <div class="shipping-option ${shippingMethod === 'standard' ? 'selected' : ''}" data-shipping="standard" data-price="30">
                    <input type="radio" name="shipping" id="standard-shipping" class="shipping-radio" ${shippingMethod === 'standard' ? 'checked' : ''}>
                    <div class="shipping-label">
                        <span class="shipping-name">Delivery Charge</span>
                        <span class="shipping-description">15-30 minuite</span><br>
                        <span class="shipping-description">??????? ? ?????? ????? ???????? ????? ????? ????</span>
                    </div>
                    <span class="shipping-price">30 BDT</span>
                </div>
                
                
            </div>
            
            <div class="promo-input">
                <input type="text" class="promo-code" placeholder="Promo code">
                <button class="apply-btn">Apply</button>
            </div>
            
            <div class="summary-total">
                <span>Total</span>
                <span>${total.toFixed(2)} BDT</span>
            </div>
            
            <button class="checkout-btn" id="checkout-btn">
                <i class="fas fa-lock"></i>
                Proceed to Checkout
            </button>
            
            <a href="<?= htmlspecialchars(city_url('order.php')) ?>" class="continue-shopping">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                ??? ???? ????? 
            </a>
        `;
        
        cartSummaryElement.innerHTML = summaryHTML;
        
        // Save the entire cart summary HTML to localStorage
        if (cartSummaryElement) {
            localStorage.setItem('cartSummary', cartSummaryElement.innerHTML);
        }
    }
    
    // Render recommended products
    function renderRecommendedProducts() {
        let productsHTML = '';
        
        recommendedProducts.forEach(product => {
            productsHTML += `
                <div class="product-card">
                    <img src="${product.image}" alt="${product.name}" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">${product.name}</h3>
                        <div class="product-price">${product.price} BDT</div>
                        <button class="add-to-cart" data-product-id="${product.id}">
                            <i class="fas fa-shopping-cart"></i>
                            Add to Cart
                        </button>
                    </div>
                </div>
            `;
        });
        
        recommendedProductsElement.innerHTML = productsHTML;
        
        // Add event listeners to "Add to cart" buttons
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                addRecommendedProductToCart(productId);
            });
        });
    }
    
    // Attach event listeners to cart elements
    function attachEventListeners() {
        // Event listener for quantity increase/decrease
        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function() {
                const cartItem = this.closest('.cart-item');
                const productId = cartItem.getAttribute('data-product-id');
                const quantityInput = cartItem.querySelector('.quantity-input');
                let currentQuantity = parseInt(quantityInput.value);
                
                if (this.classList.contains('increase')) {
                    currentQuantity++;
                } else if (this.classList.contains('decrease') && currentQuantity > 1) {
                    currentQuantity--;
                }
                
                // Update quantity in input
                quantityInput.value = currentQuantity;
                
                // Update quantity in cart array
                const itemIndex = cart.findIndex(item => item.id === productId);
                if (itemIndex !== -1) {
                    cart[itemIndex].quantity = currentQuantity;
                    
                    // Update subtotal display
                    const price = parseFloat(cart[itemIndex].price);
                    const newSubtotal = price * currentQuantity;
                    cartItem.querySelector('.item-subtotal').textContent = `${newSubtotal.toFixed(2)} BDT`;
                    
                    // Save updated cart to localStorage
                    localStorage.setItem('citycare_cart', JSON.stringify(cart));
                    
                    // Update cart summary
                    updateCartSummary();
                }
            });
        });
        
        // Event listener for remove buttons
        document.querySelectorAll('.remove-btn').forEach(button => {
            button.addEventListener('click', function() {
                const cartItem = this.closest('.cart-item');
                const productId = cartItem.getAttribute('data-product-id');
                
                // Add remove animation
                cartItem.style.opacity = '0';
                cartItem.style.transform = 'translateX(50px)';
                
                // Remove item from cart array
                const itemIndex = cart.findIndex(item => item.id === productId);
                if (itemIndex !== -1) {
                    const removedItem = cart[itemIndex];
                    cart.splice(itemIndex, 1);
                    
                    // Save updated cart to localStorage
                    localStorage.setItem('citycare_cart', JSON.stringify(cart));
                    
                    // Show removal notification
                    showNotification('Item Removed', `${removedItem.name} has been removed from your cart.`);
                    
                    // Re-render the cart after a delay
                    setTimeout(() => {
                        renderCart();
                    }, 300);
                }
            });
        });
        
        // Event listener for shipping options
        document.querySelectorAll('.shipping-option').forEach(option => {
            option.addEventListener('click', function() {
                // Update radio button
                this.querySelector('input[type="radio"]').checked = true;
                
                // Update shipping method and price
                shippingMethod = this.getAttribute('data-shipping');
                shippingPrice = parseFloat(this.getAttribute('data-price'));
                
                // Update UI
                document.querySelectorAll('.shipping-option').forEach(opt => {
                    opt.classList.remove('selected');
                });
                this.classList.add('selected');
                
                // Update summary
                renderCartSummary();
            });
        });
        
        // Event listener for checkout button
        document.getElementById('checkout-btn').addEventListener('click', function() {
            window.location.href = '<?= htmlspecialchars(city_url("checkout.php")) ?>';
        });
        
        // Event listener for promo code apply button
        const applyBtn = document.querySelector('.apply-btn');
        if (applyBtn) {
            applyBtn.addEventListener('click', function() {
                const promoCode = document.querySelector('.promo-code').value.trim();
                if (promoCode) {
                    // Here you would typically validate the promo code with your backend
                    // For demo purposes, we'll just show a notification
                    showNotification('Promo Code', 'Invalid promo code. Please try again.');
                }
            });
        }
    }
    
    // Function to add recommended product to cart
    function addRecommendedProductToCart(productId) {
        const product = recommendedProducts.find(p => p.id === productId);
        if (!product) return;
        
        // Check if product already exists in cart
        const existingItemIndex = cart.findIndex(item => item.id === productId);
        
        if (existingItemIndex !== -1) {
            // Update quantity if product exists
            cart[existingItemIndex].quantity += 1;
        } else {
            // Add new product to cart
            cart.push({
                id: product.id,
                name: product.name,
                price: product.price,
                image: product.image,
                quantity: 1
            });
        }
        
        // Save updated cart to localStorage
        localStorage.setItem('citycare_cart', JSON.stringify(cart));
        
        // Show success notification
        showNotification('Added to Cart', `${product.name} has been added to your cart.`);
        
        // Re-render the cart
        renderCart();
    }
    
    // Function to update cart summary (recalculate totals)
    function updateCartSummary() {
        // Recalculate subtotal
        subtotal = 0;
        cart.forEach(item => {
            subtotal += parseFloat(item.price) * item.quantity;
        });
        
        // Calculate total
        const total = subtotal + shippingPrice;
        
        // Update summary display
        const subtotalDisplay = cartSummaryElement.querySelector('.summary-row span:last-child');
        const totalDisplay = cartSummaryElement.querySelector('.summary-total span:last-child');
        
        if (subtotalDisplay && totalDisplay) {
            subtotalDisplay.textContent = `${subtotal.toFixed(2)} BDT`;
            totalDisplay.textContent = `${total.toFixed(2)} BDT`;
        }
        
        // Save the entire cart summary HTML to localStorage
        if (cartSummaryElement) {
            localStorage.setItem('cartSummary', cartSummaryElement.innerHTML);
        }
    }
    
    // Function to show notification
    function showNotification(title, message) {
        const notificationIcon = notificationElement.querySelector('.notification-icon');
        const notificationTitle = notificationElement.querySelector('.notification-content h4');
        const notificationMessage = notificationElement.querySelector('.notification-content p');
        
        // Update notification content
        notificationTitle.textContent = title;
        notificationMessage.textContent = message;
        
        // Show notification
        notificationElement.classList.add('show');
        
        // Hide notification after 3 seconds
        setTimeout(() => {
            notificationElement.classList.remove('show');
        }, 3000);
    }
    
    // Function to update cart counter in header (if exists)
    function updateCartCounter() {
        const cartCountElement = document.querySelector('.cart-count');
        if (cartCountElement) {
            let totalItems = 0;
            cart.forEach(item => {
                totalItems += item.quantity;
            });
            
            cartCountElement.textContent = totalItems;
            cartCountElement.style.display = totalItems > 0 ? 'flex' : 'none';
        }
    }
    
    // Initialize the cart display
    renderCart();
    renderRecommendedProducts();
    updateCartCounter();
    
    // Create a MutationObserver to detect DOM changes
    // This helps when other scripts might update the cart
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList') {
                // Re-attach event listeners when DOM changes
                attachEventListeners();
            }
        });
    });
    
    // Start observing the cart container
    observer.observe(cartItemsElement, { childList: true, subtree: true });
});
    </script>
    </html>