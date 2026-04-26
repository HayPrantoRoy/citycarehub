<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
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

    .confirm-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding: 40px 20px;
    }

    .confirm-container {
        max-width: 800px;
        margin: 0 auto;
        width: 100%;
    }

    .confirm-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    .confirm-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 20px;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        position: relative;
        display: inline-block;
    }

    .confirm-title::after {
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

    .confirm-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 40px;
        position: relative;
    }

    .confirm-steps::before {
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

    .order-details {
        background-color: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .order-details::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
    }

    .receipt-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px dashed var(--gray);
    }

    .receipt-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 10px;
    }

    .receipt-subtitle {
        font-size: 1.1rem;
        color: #666;
        margin-bottom: 5px;
    }

    .receipt-date {
        font-size: 0.9rem;
        color: #999;
    }

    .receipt-number {
        background-color: var(--light);
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        color: var(--primary);
        font-weight: 600;
        display: inline-block;
        margin-top: 10px;
    }

    .section-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        color: var(--dark);
        position: relative;
        padding-left: 15px;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background: linear-gradient(to bottom, var(--primary), #8E2DE2);
        border-radius: 2px;
    }

    .section-title i {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    .info-group {
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .info-label {
        font-size: 0.9rem;
        color: #666;
        width: 120px;
        flex-shrink: 0;
    }

    .info-value {
        font-size: 1rem;
        font-weight: 500;
        color: var(--dark);
        flex: 1;
    }

    .product-list {
        margin: 20px 0;
        border: 1px solid var(--gray);
        border-radius: 10px;
        overflow: hidden;
    }

    .product-header {
        display: flex;
        background-color: var(--light);
        padding: 15px;
        font-weight: 600;
        color: var(--dark);
        border-bottom: 1px solid var(--gray);
    }

    .product-header>div {
        flex: 1;
        text-align: center;
    }

    .product-item {
        display: flex;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid var(--gray);
    }

    .product-item:last-child {
        border-bottom: none;
    }

    .product-item>div {
        flex: 1;
        text-align: center;
    }

    .product-name {
        font-weight: 500;
        text-align: left;
        padding-left: 20px;
    }

    .product-quantity {
        color: #666;
    }

    .product-price {
        font-weight: 600;
        color: var(--primary);
    }

    .order-summary {
        margin-top: 30px;
        padding: 20px;
        background-color: var(--light);
        border-radius: 10px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 1.1rem;
        padding: 10px 0;
        border-bottom: 1px dashed var(--gray);
    }

    .summary-row:last-child {
        margin-bottom: 0;
        font-weight: 700;
        font-size: 1.3rem;
        color: var(--primary);
        border-bottom: none;
        padding-top: 20px;
        border-top: 2px solid var(--gray);
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .download-btn {
        flex: 1;
        background: linear-gradient(135deg, var(--primary), #8E2DE2);
        color: white;
        border: none;
        padding: 15px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        position: relative;
        overflow: hidden;
    }

    .download-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent);
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }

    .download-btn:hover::before {
        transform: translateX(100%);
    }

    .download-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(108, 99, 255, 0.3);
    }

    .back-btn {
        background-color: white;
        color: var(--primary);
        border: 2px solid var(--primary);
        padding: 15px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
    }

    .back-btn:hover {
        background-color: var(--primary);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(108, 99, 255, 0.3);
    }

    @media (max-width: 768px) {
        .confirm-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 100%;
            margin: 0 auto 20px;
        }

        .confirm-steps::before {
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

        .order-details {
            padding: 20px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .download-btn,
        .back-btn {
            width: 100%;
        }
    }

    .bkash-container {
        width: 100%;
        max-width: 200px;
        margin: 0 auto;
    }
    </style>
</head>

<body>
<?php include __DIR__ . '/includes/city_switcher_icon.php'; ?>


    <div class="confirm-wrapper">
        <div class="confirm-container">
            <div class="confirm-header">
                <h1 class="confirm-title">Order Confirmation</h1>
                <div class="confirm-steps">
                    <div class="step completed">
                        <div class="step-number">1</div>
                        <div class="step-label">Cart</div>
                    </div>
                    <div class="step completed">
                        <div class="step-number">2</div>
                        <div class="step-label">Delivery</div>
                    </div>
                    <div class="step active">
                        <div class="step-number">3</div>
                        <div class="step-label">Confirm</div>
                    </div>
                </div>
            </div>

            <div class="order-details" id="orderDetails">
                <div class="receipt-header">
                    <h2 class="receipt-title"><?php echo htmlspecialchars(isset($basic['city_name'])?$basic['city_name']:'City'); ?> City Care</h2>
                    <div class="receipt-subtitle">Thank you for your purchase!</div>
                    <div class="receipt-date"><?php echo date('F j, Y'); ?></div>
                    <div class="receipt-number">Order #<?php echo strtoupper(uniqid()); ?></div>
                </div>

                <div class="section-title">
                    <i class="fas fa-user"></i>
                    Customer Information
                </div>
                <div class="info-group">
                    <div class="info-label">Name</div>
                    <div class="info-value" id="customer-name"></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Phone</div>
                    <div class="info-value" id="customer-phone"></div>
                </div>
                <div class="info-group" style="display:none;">
                    <div class="info-label">Email</div>
                    <div class="info-value" id="customer-email"></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Address</div>
                    <div class="info-value" id="customer-address"></div>
                </div>

                <div class="section-title" style="margin-top: 40px;">
                    <i class="fas fa-shopping-bag"></i>
                    Order Items
                </div>
                <div class="product-list">
                    <div class="product-header">
                        <div class="product-name">Item</div>
                        <div class="product-quantity">Quantity</div>
                        <div class="product-price">Price</div>
                    </div>
                    <div id="productList">
                        <!-- Products will be dynamically inserted here -->
                    </div>
                </div>

                <div class="order-summary">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal">0.00 BDT</span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Charge</span>
                        <span>30.00 BDT</span>
                    </div>
                    <div class="summary-row">
                        <span>Total</span>
                        <span id="total">0.00 BDT</span>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <button class="download-btn" onclick="downloadAsImage()">
                    <i class="fas fa-download"></i>
                    Download Image
                </button>
                <button class="download-btn" onclick="downloadAsPDF()">
                    <i class="fas fa-file-pdf"></i>
                    Download PDF
                </button>
                <a href="index.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Home
                </a>
            </div>
        </div>
    </div>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the cart data from localStorage
        const cartData = JSON.parse(localStorage.getItem('citycare_cart') || '[]');
        console.log(cartData);
        const productList = document.getElementById('productList');

        // Get customer information from checkout form
        const customerName = localStorage.getItem('checkout_name') || '';
        const customerPhone = localStorage.getItem('checkout_phone') || '';
        const customerEmail = localStorage.getItem('checkout_email') || '';
        const customerAddress = localStorage.getItem('checkout_address') || '';

        // Update customer information
        document.getElementById('customer-name').textContent = customerName;
        document.getElementById('customer-phone').textContent = customerPhone;
        document.getElementById('customer-email').textContent = customerEmail;
        document.getElementById('customer-address').textContent = customerAddress;

        // Calculate subtotal
        let subtotal = 0;

        // Build product list HTML
        let productHTML = '';

        if (cartData && cartData.length > 0) {
            cartData.forEach(item => {
                const itemTotal = parseFloat(item.price) * parseInt(item.quantity);
                subtotal += itemTotal;

                productHTML += `
                <div class="product-item">
                    <div class="product-name">${item.name}</div>
                    <div class="product-quantity">x${item.quantity}</div>
                    <div class="product-price">${itemTotal.toFixed(2)} BDT</div>
                </div>
            `;
            });

            localStorage.removeItem('citycare_cart');

        } else {
            productHTML = '<div class="product-item"><div class="product-name">No items in cart</div></div>';
        }

        productList.innerHTML = productHTML;

        // Calculate total
        const deliveryCharge = 30.00;
        const total = subtotal + deliveryCharge;

        // Update the order summary
        document.getElementById('subtotal').textContent = `${subtotal.toFixed(2)} BDT`;
        document.getElementById('total').textContent = `${total.toFixed(2)} BDT`;

        // Clear the cart data from localStorage after displaying the order
        setTimeout(() => {
            localStorage.removeItem('citycare_cart');
        }, 1000);
    });

    function downloadAsImage() {
        const element = document.getElementById('orderDetails');
        html2canvas(element).then(canvas => {
            const link = document.createElement('a');
            link.download = 'order-confirmation.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        });
    }

    function downloadAsPDF() {
        const element = document.getElementById('orderDetails');
        html2canvas(element).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jspdf.jsPDF();
            const imgProps = pdf.getImageProperties(imgData);
            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
            pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
            pdf.save('order-confirmation.pdf');
        });
    }
    </script>
</body>

</html>