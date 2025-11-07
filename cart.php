<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - Guardian Pharmacy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        /* Header */
        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 15px 0;
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #008068;
            text-decoration: none;
        }
        .nav-buttons {
            display: flex;
            gap: 15px;
        }
        .nav-button {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            background: #f0f0f0;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .nav-button:hover {
            background: #e0e0e0;
        }
        .nav-button.active {
            background: #00a082;
            color: white;
        }
        /* Cart Container */
        .cart-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .cart-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #008068;
            margin-bottom: 20px;
        }
        .cart-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }
        /* Cart Items */
        .cart-items {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .cart-item {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .item-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }
        .item-details {
            flex: 1;
        }
        .item-name {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #1a1a1a;
        }
        .item-price {
            font-size: 1rem;
            font-weight: 600;
            color: #00a082;
            margin-bottom: 10px;
        }
        .item-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 1px solid #ddd;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .quantity-btn:hover {
            background: #f0f0f0;
        }
        .quantity {
            font-weight: 600;
            min-width: 30px;
            text-align: center;
        }
        .remove-btn {
            background: #ff4757;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .remove-btn:hover {
            background: #ff3742;
        }
        .empty-cart {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }
        .empty-cart-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }
        .empty-cart-message {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        .continue-shopping {
            display: inline-block;
            padding: 10px 20px;
            background: #00a082;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .continue-shopping:hover {
            background: #008068;
        }
        /* Cart Summary */
        .cart-summary {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        .summary-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #1a1a1a;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .summary-row:last-child {
            border-bottom: none;
        }
        .summary-label {
            color: #666;
        }
        .summary-value {
            font-weight: 600;
        }
        .summary-total {
            font-size: 1.1rem;
            color: #00a082;
            font-weight: 700;
        }
        .checkout-btn {
            width: 100%;
            padding: 12px;
            background: #00a082;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
        }
        .checkout-btn:hover {
            background: #008068;
        }
        .checkout-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #00a082;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }
        /* Payment Page Styles */
        .payment-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .payment-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #008068;
            margin-bottom: 20px;
        }
        .payment-content {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .payment-message {
            text-align: center;
            padding: 40px 20px;
        }
        .payment-icon {
            font-size: 4rem;
            color: #00a082;
            margin-bottom: 20px;
        }
        .payment-message h2 {
            color: #008068;
            margin-bottom: 15px;
        }
        .payment-message p {
            color: #666;
            margin-bottom: 25px;
            font-size: 1.1rem;
        }
        .order-summary {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
        }
        .order-summary h3 {
            margin-top: 0;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .back-to-cart {
            display: inline-block;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-right: 10px;
        }
        .back-to-cart:hover {
            background: #5a6268;
            color: white;
        }
        /* Responsive Design */
        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }
            .cart-item {
                flex-direction: column;
            }
            .item-image {
                width: 100%;
                height: 150px;
                margin-right: 0;
                margin-bottom: 10px;
            }
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <a href="index.php" class="logo">Guardian Pharmacy</a>
            <div class="nav-buttons">
                <a href="index.php" class="nav-button">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="pharmacy.php" class="nav-button">
                    <i class="fas fa-pills"></i> Pharmacy
                </a>
                <a href="cart.php" class="nav-button active">
                    <i class="fas fa-shopping-cart"></i> Cart (<span id="cartCount">0</span>)
                </a>
            </div>
        </div>
    </header>

    <?php if(isset($_GET['page']) && $_GET['page'] == 'payment'): ?>
        <!-- Payment Page -->
        <div class="payment-container">
            <h1 class="payment-title">Payment Information</h1>
            
            <div class="payment-content">
                <div class="payment-message">
                    <div class="payment-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h2>Payment Feature Coming Soon</h2>
                    <p>We're working on implementing a secure payment system. Thank you for your patience!</p>
                    
                    <div class="order-summary">
                        <h3>Order Summary</h3>
                        <div class="summary-row">
                            <span class="summary-label">Subtotal:</span>
                            <span class="summary-value" id="paymentSubtotal">$0.00</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Shipping:</span>
                            <span class="summary-value" id="paymentShipping">$2.99</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Tax:</span>
                            <span class="summary-value" id="paymentTax">$0.00</span>
                        </div>
                        <div class="summary-row summary-total">
                            <span>Total:</span>
                            <span id="paymentTotal">$0.00</span>
                        </div>
                    </div>
                    
                    <a href="cart.php" class="back-to-cart">
                        <i class="fas fa-arrow-left"></i> Back to Cart
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Cart Page -->
        <div class="cart-container">
            <h1 class="cart-title">My Shopping Cart</h1>
            
            <div class="cart-content">
                <!-- Cart Items -->
                <div class="cart-items" id="cartItems">
                    <!-- Cart items will be dynamically inserted here -->
                </div>
                
                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3 class="summary-title">Order Summary</h3>
                    <div class="summary-row">
                        <span class="summary-label">Subtotal:</span>
                        <span class="summary-value" id="subtotal">$0.00</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Shipping:</span>
                        <span class="summary-value" id="shipping">$2.99</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Tax:</span>
                        <span class="summary-value" id="tax">$0.00</span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total:</span>
                        <span id="total">$0.00</span>
                    </div>
                    <button class="checkout-btn" id="checkoutBtn" disabled>Proceed to Checkout</button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script>
        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        // Update cart count in header
        function updateCartCount() {
            const cartCount = document.getElementById('cartCount');
            const itemCount = cart.reduce((total, item) => total + (item.quantity || 1), 0);
            cartCount.textContent = itemCount;
        }

        // Update cart display
        function updateCartDisplay() {
            const cartItemsContainer = document.getElementById('cartItems');
            
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = `
                    <div class="empty-cart">
                        <div class="empty-cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="empty-cart-message">Your cart is empty</div>
                        <a href="guardian.php" class="continue-shopping">Continue Shopping</a>
                    </div>
                `;
                document.getElementById('checkoutBtn').disabled = true;
                updateTotals();
                return;
            }

            cartItemsContainer.innerHTML = cart.map(item => `
                <div class="cart-item" data-id="${item.id}">
                    <img src="${item.image}" alt="${item.name}" class="item-image">
                    <div class="item-details">
                        <div class="item-name">${item.name}</div>
                        <div class="item-price">$${item.price.toFixed(2)}</div>
                        <div class="item-actions">
                            <div class="quantity-controls">
                                <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="quantity">${item.quantity || 1}</span>
                                <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <button class="remove-btn" onclick="removeFromCart(${item.id})">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');

            updateTotals();
            document.getElementById('checkoutBtn').disabled = false;
        }

        // Update item quantity
        function updateQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            if (item) {
                item.quantity = (item.quantity || 1) + change;
                
                // Remove item if quantity becomes 0 or less
                if (item.quantity <= 0) {
                    removeFromCart(productId);
                    return;
                }
                
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartDisplay();
                updateCartCount();
                showToast(`Quantity updated`);
            }
        }

        // Remove item from cart
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartDisplay();
            updateCartCount();
            showToast(`Item removed from cart`);
        }

        // Update order totals
        function updateTotals() {
            const subtotal = cart.reduce((total, item) => {
                return total + (item.price * (item.quantity || 1));
            }, 0);
            
            const shipping = subtotal > 0 ? 2.99 : 0;
            const tax = subtotal * 0.08; // 8% tax
            const total = subtotal + shipping + tax;
            
            document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('shipping').textContent = `$${shipping.toFixed(2)}`;
            document.getElementById('tax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('total').textContent = `$${total.toFixed(2)}`;
            
            // Update payment page totals if on payment page
            if (document.getElementById('paymentSubtotal')) {
                document.getElementById('paymentSubtotal').textContent = `$${subtotal.toFixed(2)}`;
                document.getElementById('paymentShipping').textContent = `$${shipping.toFixed(2)}`;
                document.getElementById('paymentTax').textContent = `$${tax.toFixed(2)}`;
                document.getElementById('paymentTotal').textContent = `$${total.toFixed(2)}`;
            }
        }

        // Show toast notification
        function showToast(message) {
            // Remove existing toast if any
            const existingToast = document.querySelector('.toast');
            if (existingToast) {
                existingToast.remove();
            }
            
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.innerHTML = `
                <i class="fas fa-shopping-cart"></i>
                <span>${message}</span>
            `;
            document.body.appendChild(toast);
            
            // Trigger animation
            setTimeout(() => toast.classList.add('show'), 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }, 3000);
        }

        // Checkout functionality
        document.getElementById('checkoutBtn')?.addEventListener('click', function() {
            if (cart.length === 0) return;
            
            // Redirect to payment page
            window.location.href = 'cart.php?page=payment';
        });

        // Initialize cart on page load
        document.addEventListener('DOMContentLoaded', () => {
            updateCartDisplay();
            updateCartCount();
            updateTotals(); // Also update totals for payment page
        });
    </script>
</body>
</html>