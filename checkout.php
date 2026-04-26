<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Complete Your Order</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/checkout.php">
    <style>
    :root {
        --primary: #6C63FF;
        --secondary: #FFC107;
        --dark: #2A2A2A;
        --light: #FAFAFA;
        --danger: #FF4757;
        --success: #42B883;
        --gray: #ECECEC;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background-color: #f5f7fa;
        color: var(--dark);
        line-height: 1.6;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .checkout-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding: 40px 20px;
    }

    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 30px;
    }

    .checkout-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    .checkout-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 20px;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        position: relative;
        display: inline-block;
    }

    .checkout-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
        border-radius: 2px;
    }

    .checkout-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 40px;
        position: relative;
    }

    .checkout-steps::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: var(--gray);
        z-index: 1;
    }

    .step {
        position: relative;
        z-index: 2;
        background-color: #f5f7fa;
        padding: 0 15px;
    }

    .step.active {
        color: var(--primary);
        font-weight: 600;
    }

    .step-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: var(--gray);
        color: var(--dark);
        margin: 0 auto 8px;
        transition: all 0.3s ease;
    }

    .step.active .step-number {
        background-color: var(--primary);
        color: white;
    }

    .step.completed .step-number {
        background-color: var(--success);
        color: white;
    }

    .step.completed .step-number::after {
        content: '?';
        font-size: 16px;
    }

    .step-label {
        font-size: 0.9rem;
        color: var(--dark);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .checkout-form {
        background-color: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }

    .checkout-form::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
    }

    .form-section {
        margin-bottom: 30px;
        position: relative;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 15px;
        color: var(--dark);
    }

    .section-title i {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .form-group {
        margin-bottom: 25px;
        position: relative;
    }

    .form-label {
        display: block;
        margin-bottom: 10px;
        font-size: 0.95rem;
        color: #666;
        font-weight: 500;
    }

    .form-input {
        width: 100%;
        padding: 15px;
        border: 2px solid var(--gray);
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #f9f9f9;
    }

    .form-input:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.1);
        background-color: white;
    }

    .form-input::placeholder {
        color: #aaa;
    }

    .payment-method {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        border: 2px solid var(--gray);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        background-color: #f9f9f9;
    }

    .payment-method:hover {
        border-color: var(--primary);
        background-color: white;
    }

    .payment-method input[type="radio"] {
        width: 20px;
        height: 20px;
        accent-color: var(--primary);
    }

    .payment-method label {
        font-size: 1rem;
        font-weight: 500;
        color: var(--dark);
        cursor: pointer;
    }

    .order-summary {
        background-color: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 20px;
        height: fit-content;
    }

    .summary-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px dashed var(--gray);
        color: var(--dark);
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        font-size: 1.1rem;
        flex-wrap: wrap;
    }

    .summary-item span:first-child {
        color: #666;
        margin-right: 10px;
    }

    .summary-item span:last-child {
        font-weight: 600;
        color: var(--dark);
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        margin: 30px 0;
        padding-top: 20px;
        border-top: 2px solid var(--gray);
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--primary);
        flex-wrap: wrap;
    }

    .place-order-btn {
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
        color: white;
        border: none;
        padding: 18px;
        width: 100%;
        font-size: 1.2rem;
        font-weight: 600;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 20px;
    }

    .place-order-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(108, 99, 255, 0.3);
    }

    .back-to-cart {
        display: inline-flex;
        align-items: center;
        margin-top: 20px;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        gap: 8px;
    }

    .back-to-cart:hover {
        color: #5551d3;
        transform: translateX(-5px);
    }

    .login-required {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .login-popup {
        background-color: white;
        padding: 40px;
        border-radius: 20px;
        text-align: center;
        max-width: 400px;
        width: 90%;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .login-popup::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
    }

    .login-popup h2 {
        color: var(--primary);
        margin-bottom: 20px;
        font-size: 2rem;
    }

    .login-popup p {
        color: var(--dark);
        margin-bottom: 30px;
        font-size: 1.1rem;
    }

    .login-popup .btn {
        display: inline-block;
        padding: 15px 30px;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .login-popup .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(108, 99, 255, 0.3);
    }

    @media (max-width: 992px) {
        .checkout-container {
            grid-template-columns: 1fr;
        }

        .order-summary {
            position: static;
            margin-top: 30px;
        }
    }

    @media (max-width: 768px) {
        .checkout-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 100%;
            margin: 0 auto 20px;
        }

        .checkout-steps::before {
            top: 15px;
            width: 100%;
        }

        .step {
            flex: 1;
            text-align: center;
            padding: 0 5px;
        }

        .step-number {
            width: 28px;
            height: 28px;
            margin: 0 auto 5px;
            font-size: 14px;
        }

        .step-label {
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .checkout-form {
            padding: 30px;
        }

        .order-summary {
            padding: 30px;
        }

        .summary-item {
            flex-direction: row;
            align-items: center;
            margin-bottom: 15px;
        }

        .summary-item span {
            white-space: nowrap;
        }

        .summary-total {
            flex-direction: row;
            align-items: center;
            margin: 20px 0;
            padding-top: 15px;
        }

        .summary-total span {
            white-space: nowrap;
        }
    }
    </style>
</head>

<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>

    <div class="checkout-wrapper">
        <div class="checkout-container">
            <div class="checkout-main">
                <div class="checkout-header">
                    <h1 class="checkout-title">Checkout</h1>
                    <div class="checkout-steps">
                        <div class="step completed">
                            <div class="step-number">1</div>
                            <div class="step-label">Cart</div>
                        </div>
                        <div class="step active">
                            <div class="step-number">2</div>
                            <div class="step-label">Delivery</div>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-label">Confirm</div>
                        </div>
                    </div>
                </div>

                <form class="checkout-form" id="checkoutForm">
                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-truck"></i>
                            ???????? ????
                        </h2>
                        <div class="form-group">
                            <label class="form-label">???? ???</label>
                            <input type="text" class="form-input" id="user-name" name="name"
                                value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>"
                                required>
                        </div>
                        <div class="form-group" style="display:none;">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" id="user-email" name="email"
                                value="<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>"
                                >
                        </div>
                        <div class="form-group">
                            <label class="form-label">??? ?????</label>
                            <input type="tel" class="form-input" id="user-phone" name="phone"
                                value="<?php echo isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : ''; ?>"
                                required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">????????? ??????</label>
                            <textarea class="form-input" id="delivery-address" name="delivery_address" rows="3"
                                required><?php echo isset($_SESSION['user_address']) ? $_SESSION['user_address'] : ''; ?></textarea>
                        </div>
                        <div class="form-group" style="display:none;">
                            <label class="form-label">Delivery Instructions (Optional)</label>
                            <textarea class="form-input" id="delivery-instructions" name="delivery_instructions"
                                rows="2" placeholder="Any specific instructions for delivery..."></textarea>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-money-bill-wave"></i>
                            Payment Method
                        </h2>
                        <div class="form-group">
                            <div class="payment-method">
                                <input type="radio" id="cod" name="payment" value="cod" checked>
                                <label for="cod">Cash on Delivery</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="order-summary" id="order-summary">
                <h2 class="summary-title">Order Summary</h2>
                <div class="summary-items">
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span id="subtotal">0.00 BDT</span>
                    </div>
                    <div class="summary-item">
                        <span>Delivery Charge</span>
                        <span>30.00 BDT</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span id="total">0.00 BDT</span>
                    </div>
                </div>
                <button type="button" id="place-order-btn" class="place-order-btn" onclick="submitOrder()">
                    <i class="fas fa-shopping-bag"></i>
                    Confirm Order
                </button>
                <a href="<?= htmlspecialchars(city_url('cart.php')) ?>" class="back-to-cart">
                    <i class="fas fa-arrow-left"></i>
                    Back to Cart
                </a>
            </div>
        </div>
    </div>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the cart data from localStorage
        const cartData = JSON.parse(localStorage.getItem('citycare_cart') || '[]');

        // Calculate subtotal
        let subtotal = 0;
        cartData.forEach(item => {
            subtotal += parseFloat(item.price) * parseInt(item.quantity);
        });

        const deliveryCharge = 30.00;
        const total = subtotal + deliveryCharge;

        // Update the order summary
        document.getElementById('subtotal').textContent = `${subtotal.toFixed(2)} BDT`;
        document.getElementById('total').textContent = `${total.toFixed(2)} BDT`;
    });

    function submitOrder() {
        const name = document.getElementById('user-name').value;
        const phone = document.getElementById('user-phone').value;
        const email = document.getElementById('user-email').value;
        const address = document.getElementById('delivery-address').value;
        const payment = document.querySelector('input[name="payment"]:checked')?.value;
        const cart = JSON.parse(localStorage.getItem('citycare_cart') || '[]');

        // Basic validation
        if (!name || !phone || !address || !payment) {
            alert("Please fill in all required fields.");
            return;
        }

        if (!cart || cart.length === 0) {
            alert("Your cart is empty.");
            return;
        }

        // Construct payload exactly matching the API
        const payload = {
            name: name,
            phone: phone,
            email: email,
            address: address,
            payment_method: payment,
            cart_items: cart
        };

        // Disable submit button
        document.getElementById('place-order-btn').disabled = true;

        fetch('API/AddShopOrder.php', { // replace with actual URL
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(response => {
                if (response.status === 'success') {
                    // Save to localStorage if needed
                    localStorage.setItem('checkout_name', name);
                    localStorage.setItem('checkout_phone', phone);
                    localStorage.setItem('checkout_email', email);
                    localStorage.setItem('checkout_address', address);
                    localStorage.setItem('checkout_payment', payment);

                    // Clear cart
                    //localStorage.removeItem('citycare_cart');

                    // Redirect
                    window.location.href = '<?= htmlspecialchars(city_url("confirm.php")) ?>';
                } else {
                    alert("Order failed: " + response.message);
                }
            })
            .catch(err => {
                console.error("Error submitting order:", err);
                alert("Something went wrong. Please try again.");
            })
            .finally(() => {
                document.getElementById('submit-button').disabled = false;
            });
    }
    </script>
</body>

</html>