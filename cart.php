<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Pawfect Care</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ====== GLOBAL STYLES ====== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --peach: #FFDAB9;
            --pink: #FFB6C1;
            --white: #FFFFFF;
            --cream: #FFF8F0;
            --rose-gold: #E8B4B8;
            --brown: #8B7355;
            --light-brown: #A88C6C;
            --shadow: rgba(0, 0, 0, 0.1);
        }

        body {
            background-color: var(--cream);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-wrapper {
            flex: 1;
            position: relative;
            overflow-x: hidden;
        }

        /* ====== HEADER STYLES ====== */
        header {
            background-color: var(--white);
            box-shadow: 0 2px 15px var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0 20px;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 20px;
            align-items: center;
            padding: 15px 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            justify-self: start;
        }

        nav {
            justify-self: center;
        }

        .mobile-menu-btn {
            justify-self: end;
        }

        .logo-icon {
            color: var(--rose-gold);
            font-size: 28px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: var(--brown);
        }

        .logo-text span {
            color: var(--pink);
        }

        nav ul {
    display: flex;
    list-style: none;
    gap: 10px; /* Reduced gap for more items */
    align-items: center;
    flex-wrap: nowrap;
    overflow-x: auto; /* Allows horizontal scrolling on mobile */
}

nav a {
    text-decoration: none;
    color: var(--brown);
    font-weight: 600;
    padding: 8px 12px; /* Reduced padding for more items */
    border-radius: 20px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap; /* Prevents text wrapping */
}

        nav a:hover, nav a.active {
            background-color: var(--pink);
            color: var(--white);
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--brown);
            cursor: pointer;
        }

        .cart-icon {
            position: relative;
            color: var(--brown);
            font-size: 1.3rem;
            text-decoration: none;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--pink);
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* ====== CART SECTION ====== */
        .cart-section {
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .cart-header {
            margin-bottom: 40px;
            text-align: center;
        }

        .cart-header h1 {
            font-size: 2.5rem;
            color: var(--brown);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .cart-header p {
            color: var(--light-brown);
            font-size: 1.1rem;
            margin-top: 10px;
        }

        .cart-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }

        @media (max-width: 992px) {
            .cart-container {
                grid-template-columns: 1fr;
            }
        }

        /* ====== CART ITEMS ====== */
        .cart-items {
            background-color: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px var(--shadow);
        }

        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 20px;
            padding: 25px 0;
            border-bottom: 1px solid var(--cream);
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 120px;
            height: 120px;
            border-radius: 15px;
            overflow: hidden;
            background-color: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-details {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .item-details h3 {
            color: var(--brown);
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .item-details p {
            color: var(--light-brown);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .item-price {
            color: var(--brown);
            font-weight: 700;
            font-size: 1.2rem;
        }

        .item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: space-between;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: var(--cream);
            padding: 8px 12px;
            border-radius: 10px;
        }

        .quantity-btn {
            background: none;
            border: none;
            color: var(--brown);
            font-size: 1.2rem;
            cursor: pointer;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .quantity-btn:hover {
            background-color: var(--pink);
            color: white;
        }

        .quantity {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--brown);
            min-width: 30px;
            text-align: center;
        }

        .remove-btn {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            background-color: #f8d7da;
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-cart i {
            font-size: 4rem;
            color: var(--light-brown);
            margin-bottom: 20px;
        }

        .empty-cart h3 {
            color: var(--brown);
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .empty-cart p {
            color: var(--light-brown);
            margin-bottom: 30px;
        }

        .shop-btn {
            display: inline-block;
            background-color: var(--pink);
            color: var(--white);
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .shop-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        /* ====== ORDER SUMMARY ====== */
        .order-summary {
            background-color: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px var(--shadow);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .order-summary h2 {
            color: var(--brown);
            font-size: 1.8rem;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--cream);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #eee;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-row.total {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--brown);
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid var(--cream);
        }

        .summary-label {
            color: var(--light-brown);
        }

        .summary-value {
            color: var(--brown);
            font-weight: 600;
        }

        .checkout-btn {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: var(--pink);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .checkout-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        .checkout-btn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .continue-shopping {
            display: block;
            text-align: center;
            color: var(--brown);
            text-decoration: none;
            margin-top: 20px;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 2px solid var(--cream);
        }

        .continue-shopping:hover {
            background-color: var(--cream);
            border-color: var(--pink);
        }

        /* ====== MASCOT STYLES ====== */
        .mascot-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 999;
            width: 100px;
            height: 100px;
        }

        .mascot {
            width: 100%;
            height: 100%;
            background-color: var(--pink);
            border-radius: 50%;
            position: relative;
            animation: float 6s ease-in-out infinite;
            box-shadow: 0 5px 15px var(--shadow);
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .mascot:hover {
            transform: scale(1.1);
        }

        .mascot::before, .mascot::after {
            content: '';
            position: absolute;
            background-color: var(--white);
            border-radius: 50%;
        }

        .mascot::before {
            width: 30px;
            height: 30px;
            top: 25px;
            left: 20px;
            box-shadow: 25px 0 0 var(--white);
        }

        .mascot::after {
            width: 20px;
            height: 20px;
            top: 30px;
            left: 25px;
            background-color: var(--brown);
            box-shadow: 25px 0 0 var(--brown);
        }

        .mascot-mouth {
            position: absolute;
            width: 25px;
            height: 12px;
            background-color: transparent;
            border-bottom: 4px solid var(--brown);
            border-radius: 0 0 50% 50%;
            bottom: 25px;
            left: 50%;
            transform: translateX(-50%);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .mascot-talk {
            position: absolute;
            bottom: 110px;
            right: 0;
            background-color: var(--white);
            padding: 10px 15px;
            border-radius: 20px;
            box-shadow: 0 5px 15px var(--shadow);
            width: 150px;
            text-align: center;
            font-size: 14px;
            color: var(--brown);
            display: none;
        }

        .mascot-talk::after {
            content: '';
            position: absolute;
            top: 100%;
            right: 20px;
            border-width: 10px;
            border-style: solid;
            border-color: var(--white) transparent transparent transparent;
        }

        /* ====== FOOTER ====== */
        footer {
            background-color: var(--brown);
            color: var(--cream);
            padding: 40px 20px;
            display: block;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer-column h3 {
            color: var(--peach);
            margin-bottom: 20px;
            font-size: 1.5rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: var(--cream);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--pink);
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: var(--light-brown);
            border-radius: 50%;
            color: var(--cream);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background-color: var(--pink);
            transform: translateY(-5px);
        }

        .copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--light-brown);
            color: var(--peach);
        }

        /* ====== MOBILE RESPONSIVE ====== */
        @media (max-width: 768px) {
            .header-container {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            nav {
                width: 100%;
                margin-top: 15px;
                display: none;
            }
            
            nav.active {
                display: block;
            }
            
            nav ul {
                flex-direction: column;
                gap: 10px;
            }
            
            .cart-item {
                grid-template-columns: 80px 1fr;
                grid-template-rows: auto auto;
                gap: 15px;
            }
            
            .item-actions {
                grid-column: 1 / -1;
                flex-direction: row;
                justify-content: space-between;
            }
            
            .mascot-container {
                width: 80px;
                height: 80px;
                bottom: 10px;
                right: 10px;
            }
            
            footer {
                display: none;
            }
        }

        @media (min-width: 769px) {
            footer {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        
        <!-- Header Section -->
        <header>
            <div class="header-container">
                <!-- Logo -->
                <a href="index.php" class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-paw"></i>
                    </div>
                    <div class="logo-text">Paw<span>fect</span> Care</div>
                </a>
                
                <!-- Mobile Menu Button -->
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                
                <!-- Navigation -->
                <nav id="mainNav">
                    <ul>
                        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="services.php"><i class="fas fa-concierge-bell"></i> Services</a></li>
                        <li><a href="categories.php"><i class="fas fa-th-large"></i> Categories</a></li>
                        <li><a href="pet-care-services.php"><i class="fas fa-heart"></i> PetCare</a></li>
                        <li><a href="pet-shop.php" class="active"><i class="fas fa-shopping-cart"></i> Shop</a></li>
                        <li><a href="adoption.php"><i class="fas fa-dog"></i> Adoption</a></li>
                        <li><a href="blog.php"><i class="fas fa-blog"></i> Blog</a></li>
                        <li><a href="about.php"><i class="fas fa-users"></i> About</a></li>
                        <li><a href="contact.php"><i class="fas fa-address-book"></i> Contact</a></li>
                        <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a href="cart.php" class="active"><i class="fas fa-shopping-cart"></i> Cart</a></li>
                    </ul>
                </nav>
                
                <!-- Cart Icon -->
                <a href="cart.php" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cartCount">3</span>
                </a>
            </div>
        </header>
        
        <!-- Interactive Mascot -->
        <div class="mascot-container">
            <div class="mascot" id="mascot">
                <div class="mascot-mouth"></div>
            </div>
            <div class="mascot-talk" id="mascotTalk">Ready to checkout?</div>
        </div>
        
        <!-- Cart Section -->
        <section class="cart-section">
            <div class="cart-header">
                <h1><i class="fas fa-shopping-cart"></i> Your Cart</h1>
                <p>Review your items before checkout</p>
            </div>
            
            <div class="cart-container">
                <!-- Cart Items -->
                <div class="cart-items">
                    <div id="cartItemsContainer">
                        <!-- Cart items will be loaded here dynamically -->
                    </div>
                    
                    <div id="emptyCartMessage" class="empty-cart" style="display: none;">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Your cart is empty</h3>
                        <p>Looks like you haven't added any products to your cart yet.</p>
                        <a href="pet-shop.php" class="shop-btn">Start Shopping</a>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value" id="subtotal">$0.00</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Shipping</span>
                        <span class="summary-value" id="shipping">$5.99</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Tax</span>
                        <span class="summary-value" id="tax">$0.00</span>
                    </div>
                    
                    <div class="summary-row total">
                        <span class="summary-label">Total</span>
                        <span class="summary-value" id="total">$0.00</span>
                    </div>
                    
                    <button class="checkout-btn" id="checkoutBtn" disabled>
                        <i class="fas fa-lock"></i> Proceed to Checkout
                    </button>
                    
                    <a href="pet-shop.php" class="continue-shopping">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </section>
        
        <!-- Footer Section (Desktop Only) -->
        <footer>
            <div class="footer-container">
                <!-- Column 1 -->
                <div class="footer-column">
                    <h3>Pawfect Care</h3>
                    <p>Your one-stop destination for all pet care needs. We're committed to providing the best care for your furry, feathery, and scaly friends.</p>
                    <div class="social-icons">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
                
                <!-- Column 2 -->
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="categories.php">Pet Categories</a></li>
                        <li><a href="pet-care-services.php">Pet Care Services</a></li>
                        <li><a href="pet-shop.php">Pet Shop</a></li>
                    </ul>
                </div>
                
                <!-- Column 3 -->
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i> 123 Pet Street, Animal City</li>
                        <li><i class="fas fa-phone"></i> (123) 456-7890</li>
                        <li><i class="fas fa-envelope"></i> info@pawfectcare.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Sat: 8AM-8PM, Sun: 10AM-6PM</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 Pawfect Care. All rights reserved. | Designed with <i class="fas fa-heart" style="color: var(--pink);"></i> for pets</p>
            </div>
        </footer>
    </div>
    
    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const nav = document.getElementById('mainNav');
            nav.classList.toggle('active');
            this.innerHTML = nav.classList.contains('active') ? 
                '<i class="fas fa-times"></i>' : 
                '<i class="fas fa-bars"></i>';
        });
        
        // Mascot interaction
        const mascot = document.getElementById('mascot');
        const mascotTalk = document.getElementById('mascotTalk');
        let talkTimeout;
        
        mascot.addEventListener('click', function() {
            // Show talk bubble
            mascotTalk.style.display = 'block';
            mascotTalk.textContent = getRandomMascotMessage();
            
            // Clear any existing timeout
            if (talkTimeout) clearTimeout(talkTimeout);
            
            // Hide talk bubble after 3 seconds
            talkTimeout = setTimeout(() => {
                mascotTalk.style.display = 'none';
            }, 3000);
            
            // Add bounce animation
            mascot.style.animation = 'none';
            setTimeout(() => {
                mascot.style.animation = 'float 6s ease-in-out infinite';
            }, 10);
        });
        
        // Random mascot messages for cart page
        function getRandomMascotMessage() {
            const messages = [
                "Ready to checkout?",
                "Your pets will love these!",
                "Don't forget pet treats!",
                "Free shipping over $50!",
                "Check out our new arrivals!",
                "Your cart is looking good!",
                "Treat your pets today!",
                "Quality products for your pets!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Cart data - In a real app, this would come from localStorage or an API
        let cartItems = [
            {
                id: 1,
                name: "Premium Dog Food",
                description: "Grain-free, high-protein formula for adult dogs",
                price: 34.99,
                quantity: 1,
                image: "https://images.unsplash.com/photo-1589924691995-400dc9ecc119?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80"
            },
            {
                id: 2,
                name: "Cat Toy Set",
                description: "Interactive toys to keep your cat entertained",
                price: 19.99,
                quantity: 2,
                image: "https://images.unsplash.com/photo-1592194996308-7b43878e84a6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1174&q=80"
            },
            {
                id: 3,
                name: "Pet Grooming Kit",
                description: "Complete grooming kit for dogs and cats",
                price: 45.50,
                quantity: 1,
                image: "https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80"
            }
        ];
        
        // Load cart items
        function loadCartItems() {
            const cartItemsContainer = document.getElementById('cartItemsContainer');
            const emptyCartMessage = document.getElementById('emptyCartMessage');
            
            // Check if cart is empty
            if (cartItems.length === 0) {
                cartItemsContainer.innerHTML = '';
                emptyCartMessage.style.display = 'block';
                document.getElementById('checkoutBtn').disabled = true;
                document.getElementById('cartCount').textContent = '0';
                updateOrderSummary();
                return;
            }
            
            // Clear container
            cartItemsContainer.innerHTML = '';
            emptyCartMessage.style.display = 'none';
            
            // Add each cart item
            cartItems.forEach(item => {
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.setAttribute('data-id', item.id);
                cartItem.innerHTML = `
                    <div class="item-image">
                        <img src="${item.image}" alt="${item.name}">
                    </div>
                    <div class="item-details">
                        <div>
                            <h3>${item.name}</h3>
                            <p>${item.description}</p>
                        </div>
                        <div class="item-price">$${item.price.toFixed(2)}</div>
                    </div>
                    <div class="item-actions">
                        <div class="quantity-controls">
                            <button class="quantity-btn minus" data-id="${item.id}">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="quantity">${item.quantity}</span>
                            <button class="quantity-btn plus" data-id="${item.id}">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <button class="remove-btn" data-id="${item.id}">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </div>
                `;
                cartItemsContainer.appendChild(cartItem);
            });
            
            // Update cart count
            const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartCount').textContent = totalItems;
            
            // Update order summary
            updateOrderSummary();
            
            // Enable checkout button
            document.getElementById('checkoutBtn').disabled = false;
            
            // Add event listeners to buttons
            addEventListeners();
        }
        
        // Update order summary
        function updateOrderSummary() {
            if (cartItems.length === 0) {
                document.getElementById('subtotal').textContent = '$0.00';
                document.getElementById('tax').textContent = '$0.00';
                document.getElementById('total').textContent = '$0.00';
                return;
            }
            
            // Calculate subtotal
            const subtotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            // Calculate tax (8%)
            const tax = subtotal * 0.08;
            
            // Calculate total
            const shipping = 5.99;
            const total = subtotal + tax + shipping;
            
            // Update display
            document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('tax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('total').textContent = `$${total.toFixed(2)}`;
        }
        
        // Add event listeners to cart buttons
        function addEventListeners() {
            // Quantity minus buttons
            document.querySelectorAll('.quantity-btn.minus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    updateQuantity(id, -1);
                });
            });
            
            // Quantity plus buttons
            document.querySelectorAll('.quantity-btn.plus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    updateQuantity(id, 1);
                });
            });
            
            // Remove buttons
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    removeItem(id);
                });
            });
        }
        
        // Update item quantity
        function updateQuantity(id, change) {
            const itemIndex = cartItems.findIndex(item => item.id === id);
            
            if (itemIndex !== -1) {
                cartItems[itemIndex].quantity += change;
                
                // Remove item if quantity is 0 or less
                if (cartItems[itemIndex].quantity <= 0) {
                    cartItems.splice(itemIndex, 1);
                    showMessage('Item removed from cart', 'info');
                } else {
                    showMessage('Cart updated', 'success');
                }
                
                // Save to localStorage (in a real app)
                saveCartToStorage();
                
                // Reload cart
                loadCartItems();
            }
        }
        
        // Remove item from cart
        function removeItem(id) {
            if (confirm('Are you sure you want to remove this item from your cart?')) {
                const itemIndex = cartItems.findIndex(item => item.id === id);
                
                if (itemIndex !== -1) {
                    cartItems.splice(itemIndex, 1);
                    showMessage('Item removed from cart', 'success');
                    
                    // Save to localStorage (in a real app)
                    saveCartToStorage();
                    
                    // Reload cart
                    loadCartItems();
                }
            }
        }
        
        // Save cart to localStorage
        function saveCartToStorage() {
            localStorage.setItem('pawfectCareCart', JSON.stringify(cartItems));
        }
        
        // Load cart from localStorage
        function loadCartFromStorage() {
            const savedCart = localStorage.getItem('pawfectCareCart');
            if (savedCart) {
                cartItems = JSON.parse(savedCart);
            }
        }
        
        // Checkout button
        document.getElementById('checkoutBtn').addEventListener('click', function() {
            if (cartItems.length === 0) {
                showMessage('Your cart is empty', 'error');
                return;
            }
            
            // Save order details before redirecting
            const orderDetails = {
                items: cartItems,
                subtotal: calculateSubtotal(),
                tax: calculateTax(),
                shipping: 5.99,
                total: calculateTotal(),
                timestamp: new Date().toISOString()
            };
            
            localStorage.setItem('pawfectCareOrder', JSON.stringify(orderDetails));
            
            // Redirect to checkout page
            window.location.href = 'checkout.php';
        });
        
        // Calculate subtotal
        function calculateSubtotal() {
            return cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        }
        
        // Calculate tax
        function calculateTax() {
            return calculateSubtotal() * 0.08;
        }
        
        // Calculate total
        function calculateTotal() {
            return calculateSubtotal() + calculateTax() + 5.99;
        }
        
        // Show message function
        function showMessage(message, type) {
            // Remove any existing message
            const existingMessage = document.querySelector('.message-alert');
            if (existingMessage) {
                existingMessage.remove();
            }
            
            // Create message element
            const messageDiv = document.createElement('div');
            messageDiv.className = `message-alert message-${type}`;
            messageDiv.innerHTML = `
                <div style="position: fixed; top: 100px; right: 20px; 
                           background-color: ${type === 'error' ? '#f8d7da' : type === 'success' ? '#d1e7dd' : '#cff4fc'}; 
                           color: ${type === 'error' ? '#721c24' : type === 'success' ? '#0f5132' : '#055160'}; 
                           padding: 15px 25px; border-radius: 10px; 
                           border: 1px solid ${type === 'error' ? '#f5c6cb' : type === 'success' ? '#badbcc' : '#b6effb'};
                           box-shadow: 0 5px 15px rgba(0,0,0,0.1); z-index: 3000; font-weight: 600; max-width: 300px;">
                    <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}"></i>
                    ${message}
                </div>
            `;
            
            document.body.appendChild(messageDiv);
            
            // Remove message after 3 seconds
            setTimeout(() => {
                messageDiv.remove();
            }, 3000);
        }
        
        // Make mascot move to different positions on scroll
        window.addEventListener('scroll', function() {
            const scrollPosition = window.scrollY;
            const mascotContainer = document.querySelector('.mascot-container');
            
            // Move mascot based on scroll position
            const newBottom = 20 + (scrollPosition * 0.05);
            const newRight = 20 + (scrollPosition * 0.03);
            
            mascotContainer.style.bottom = `${Math.min(newBottom, 100)}px`;
            mascotContainer.style.right = `${Math.min(newRight, 50)}px`;
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const nav = document.getElementById('mainNav');
            const menuBtn = document.getElementById('mobileMenuBtn');
            
            if (!nav.contains(event.target) && !menuBtn.contains(event.target) && nav.classList.contains('active')) {
                nav.classList.remove('active');
                menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            }
        });
        
        // Highlight current page in navigation
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('nav a');
            
            navLinks.forEach(link => {
                const linkPage = link.getAttribute('href');
                if (linkPage === currentPage || (currentPage === '' && linkPage === 'index.php')) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
            
            // Load cart from storage and display
            loadCartFromStorage();
            loadCartItems();
        });
    </script>
</body>
</html>