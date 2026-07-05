<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pawfect Care</title>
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

        /* ====== CHECKOUT SECTION ====== */
        .checkout-section {
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .checkout-header {
            margin-bottom: 40px;
            text-align: center;
        }

        .checkout-header h1 {
            font-size: 2.5rem;
            color: var(--brown);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .checkout-header p {
            color: var(--light-brown);
            font-size: 1.1rem;
            margin-top: 10px;
        }

        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }

        @media (max-width: 992px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
        }

        /* ====== CHECKOUT STEPS ====== */
        .checkout-steps {
            display: flex;
            justify-content: center;
            margin-bottom: 40px;
            gap: 30px;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--cream);
            color: var(--light-brown);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .step.active .step-icon {
            background-color: var(--pink);
            color: white;
        }

        .step.completed .step-icon {
            background-color: #28a745;
            color: white;
        }

        .step-label {
            color: var(--light-brown);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .step.active .step-label {
            color: var(--brown);
        }

        /* ====== CHECKOUT FORM ====== */
        .checkout-form-container {
            background-color: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px var(--shadow);
        }

        .form-section {
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 2px solid var(--cream);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .form-section h2 {
            color: var(--brown);
            font-size: 1.5rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 576px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--brown);
            font-weight: 600;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--light-brown);
        }

        .input-with-icon input,
        .input-with-icon select {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: var(--cream);
        }

        .input-with-icon input:focus,
        .input-with-icon select:focus {
            border-color: var(--pink);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 182, 193, 0.2);
        }

        /* ====== PAYMENT METHODS ====== */
        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border: 2px solid var(--cream);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-method:hover {
            border-color: var(--pink);
            background-color: var(--cream);
        }

        .payment-method.selected {
            border-color: var(--pink);
            background-color: rgba(255, 182, 193, 0.1);
        }

        .payment-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background-color: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--brown);
        }

        .payment-details h4 {
            color: var(--brown);
            margin-bottom: 5px;
        }

        .payment-details p {
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        /* ====== ORDER SUMMARY SIDEBAR ====== */
        .order-summary-sidebar {
            background-color: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px var(--shadow);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .order-summary-sidebar h2 {
            color: var(--brown);
            font-size: 1.8rem;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--cream);
        }

        .order-items {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 20px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #eee;
        }

        .order-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .order-item-info h4 {
            color: var(--brown);
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .order-item-info p {
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        .order-item-price {
            color: var(--brown);
            font-weight: 600;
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

        .place-order-btn {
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

        .place-order-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        .place-order-btn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .back-to-cart {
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

        .back-to-cart:hover {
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

        /* ====== ERROR MESSAGES ====== */
        .error-message {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .input-with-icon input.error,
        .input-with-icon select.error {
            border-color: #dc3545;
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
            
            .checkout-steps {
                flex-wrap: wrap;
                gap: 15px;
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
                        <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a></li>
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
            <div class="mascot-talk" id="mascotTalk">Secure checkout!</div>
        </div>
        
        <!-- Checkout Section -->
        <section class="checkout-section">
            <div class="checkout-header">
                <h1><i class="fas fa-lock"></i> Secure Checkout</h1>
                <p>Complete your purchase with confidence</p>
            </div>
            
            <!-- Checkout Steps -->
            <div class="checkout-steps">
                <div class="step completed">
                    <div class="step-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <span class="step-label">Cart</span>
                </div>
                <div class="step active">
                    <div class="step-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="step-label">Information</span>
                </div>
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <span class="step-label">Shipping</span>
                </div>
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <span class="step-label">Payment</span>
                </div>
            </div>
            
            <div class="checkout-container">
                <!-- Checkout Form -->
                <div class="checkout-form-container">
                    <form id="checkoutForm">
                        <!-- Contact Information -->
                        <div class="form-section">
                            <h2><i class="fas fa-user"></i> Contact Information</h2>
                            
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                                </div>
                                <div class="error-message" id="emailError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i> Please enter a valid email address
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" id="phone" name="phone" placeholder="(123) 456-7890" required>
                                </div>
                                <div class="error-message" id="phoneError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i> Please enter a valid phone number
                                </div>
                            </div>
                        </div>
                        
                        <!-- Shipping Address -->
                        <div class="form-section">
                            <h2><i class="fas fa-home"></i> Shipping Address</h2>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstName">First Name *</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-user"></i>
                                        <input type="text" id="firstName" name="firstName" placeholder="John" required>
                                    </div>
                                    <div class="error-message" id="firstNameError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Please enter your first name
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="lastName">Last Name *</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-user"></i>
                                        <input type="text" id="lastName" name="lastName" placeholder="Doe" required>
                                    </div>
                                    <div class="error-message" id="lastNameError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Please enter your last name
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="address">Address *</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <input type="text" id="address" name="address" placeholder="123 Main Street" required>
                                </div>
                                <div class="error-message" id="addressError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i> Please enter your address
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">City *</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-city"></i>
                                        <input type="text" id="city" name="city" placeholder="New York" required>
                                    </div>
                                    <div class="error-message" id="cityError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Please enter your city
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="state">State *</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-map"></i>
                                        <select id="state" name="state" required>
                                            <option value="">Select State</option>
                                            <option value="AL">Alabama</option>
                                            <option value="AK">Alaska</option>
                                            <option value="AZ">Arizona</option>
                                            <option value="AR">Arkansas</option>
                                            <option value="CA">California</option>
                                            <option value="CO">Colorado</option>
                                            <option value="CT">Connecticut</option>
                                            <option value="DE">Delaware</option>
                                            <option value="FL">Florida</option>
                                            <option value="GA">Georgia</option>
                                            <option value="HI">Hawaii</option>
                                            <option value="ID">Idaho</option>
                                            <option value="IL">Illinois</option>
                                            <option value="IN">Indiana</option>
                                            <option value="IA">Iowa</option>
                                            <option value="KS">Kansas</option>
                                            <option value="KY">Kentucky</option>
                                            <option value="LA">Louisiana</option>
                                            <option value="ME">Maine</option>
                                            <option value="MD">Maryland</option>
                                            <option value="MA">Massachusetts</option>
                                            <option value="MI">Michigan</option>
                                            <option value="MN">Minnesota</option>
                                            <option value="MS">Mississippi</option>
                                            <option value="MO">Missouri</option>
                                            <option value="MT">Montana</option>
                                            <option value="NE">Nebraska</option>
                                            <option value="NV">Nevada</option>
                                            <option value="NH">New Hampshire</option>
                                            <option value="NJ">New Jersey</option>
                                            <option value="NM">New Mexico</option>
                                            <option value="NY">New York</option>
                                            <option value="NC">North Carolina</option>
                                            <option value="ND">North Dakota</option>
                                            <option value="OH">Ohio</option>
                                            <option value="OK">Oklahoma</option>
                                            <option value="OR">Oregon</option>
                                            <option value="PA">Pennsylvania</option>
                                            <option value="RI">Rhode Island</option>
                                            <option value="SC">South Carolina</option>
                                            <option value="SD">South Dakota</option>
                                            <option value="TN">Tennessee</option>
                                            <option value="TX">Texas</option>
                                            <option value="UT">Utah</option>
                                            <option value="VT">Vermont</option>
                                            <option value="VA">Virginia</option>
                                            <option value="WA">Washington</option>
                                            <option value="WV">West Virginia</option>
                                            <option value="WI">Wisconsin</option>
                                            <option value="WY">Wyoming</option>
                                        </select>
                                    </div>
                                    <div class="error-message" id="stateError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Please select your state
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="zipCode">ZIP Code *</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-mail-bulk"></i>
                                        <input type="text" id="zipCode" name="zipCode" placeholder="12345" required>
                                    </div>
                                    <div class="error-message" id="zipCodeError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Please enter a valid ZIP code
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="country">Country *</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-globe"></i>
                                        <select id="country" name="country" required>
                                            <option value="">Select Country</option>
                                            <option value="US" selected>United States</option>
                                            <option value="CA">Canada</option>
                                            <option value="UK">United Kingdom</option>
                                            <option value="AU">Australia</option>
                                            <option value="DE">Germany</option>
                                            <option value="FR">France</option>
                                            <option value="JP">Japan</option>
                                        </select>
                                    </div>
                                    <div class="error-message" id="countryError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Please select your country
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Shipping Method -->
                        <div class="form-section">
                            <h2><i class="fas fa-truck"></i> Shipping Method</h2>
                            
                            <div class="payment-methods">
                                <div class="payment-method selected" data-method="standard">
                                    <div class="payment-icon">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <div class="payment-details">
                                        <h4>Standard Shipping</h4>
                                        <p>5-7 business days • $5.99</p>
                                    </div>
                                </div>
                                
                                <div class="payment-method" data-method="express">
                                    <div class="payment-icon">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <div class="payment-details">
                                        <h4>Express Shipping</h4>
                                        <p>2-3 business days • $12.99</p>
                                    </div>
                                </div>
                                
                                <div class="payment-method" data-method="next-day">
                                    <div class="payment-icon">
                                        <i class="fas fa-rocket"></i>
                                    </div>
                                    <div class="payment-details">
                                        <h4>Next Day Delivery</h4>
                                        <p>1 business day • $24.99</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Method -->
                        <div class="form-section">
                            <h2><i class="fas fa-credit-card"></i> Payment Method</h2>
                            
                            <div class="payment-methods">
                                <div class="payment-method selected" data-payment="credit-card">
                                    <div class="payment-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="payment-details">
                                        <h4>Credit/Debit Card</h4>
                                        <p>Pay with Visa, Mastercard, or American Express</p>
                                    </div>
                                </div>
                                
                                <div class="payment-method" data-payment="paypal">
                                    <div class="payment-icon">
                                        <i class="fab fa-paypal"></i>
                                    </div>
                                    <div class="payment-details">
                                        <h4>PayPal</h4>
                                        <p>Secure payment with PayPal account</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Credit Card Form (shown when credit card is selected) -->
                            <div id="creditCardForm" style="margin-top: 20px;">
                                <div class="form-group">
                                    <label for="cardNumber">Card Number *</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-credit-card"></i>
                                        <input type="text" id="cardNumber" name="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19">
                                    </div>
                                    <div class="error-message" id="cardNumberError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Please enter a valid card number
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="expiryDate">Expiry Date *</label>
                                        <div class="input-with-icon">
                                            <i class="fas fa-calendar"></i>
                                            <input type="text" id="expiryDate" name="expiryDate" placeholder="MM/YY" maxlength="5">
                                        </div>
                                        <div class="error-message" id="expiryDateError" style="display: none;">
                                            <i class="fas fa-exclamation-circle"></i> Please enter a valid expiry date
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="cvv">CVV *</label>
                                        <div class="input-with-icon">
                                            <i class="fas fa-lock"></i>
                                            <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="4">
                                        </div>
                                        <div class="error-message" id="cvvError" style="display: none;">
                                            <i class="fas fa-exclamation-circle"></i> Please enter a valid CVV
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="cardName">Name on Card *</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-user"></i>
                                        <input type="text" id="cardName" name="cardName" placeholder="John Doe">
                                    </div>
                                    <div class="error-message" id="cardNameError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i> Please enter the name on card
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Order Summary Sidebar -->
                <div class="order-summary-sidebar">
                    <h2>Order Summary</h2>
                    
                    <div class="order-items" id="orderItemsContainer">
                        <!-- Order items will be loaded here dynamically -->
                    </div>
                    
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
                    
                    <button class="place-order-btn" id="placeOrderBtn">
                        <i class="fas fa-lock"></i> Place Order
                    </button>
                    
                    <a href="cart.php" class="back-to-cart">
                        <i class="fas fa-arrow-left"></i> Back to Cart
                    </a>
                    
                    <p style="color: var(--light-brown); font-size: 0.8rem; text-align: center; margin-top: 20px;">
                        <i class="fas fa-lock"></i> Secure checkout • SSL encrypted
                    </p>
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
        
        // Random mascot messages for checkout page
        function getRandomMascotMessage() {
            const messages = [
                "Secure checkout!",
                "Your pets will love their new treats!",
                "Fast shipping available!",
                "Your order is protected!",
                "Quality products guaranteed!",
                "Thank you for shopping with us!",
                "Your pets appreciate you!",
                "Secure payment processing!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Load order from localStorage
        let order = JSON.parse(localStorage.getItem('pawfectCareOrder')) || {
            items: [],
            subtotal: 0,
            tax: 0,
            shipping: 5.99,
            total: 0
        };
        
        // Shipping methods and their costs
        const shippingMethods = {
            'standard': { name: 'Standard Shipping', cost: 5.99, days: '5-7 business days' },
            'express': { name: 'Express Shipping', cost: 12.99, days: '2-3 business days' },
            'next-day': { name: 'Next Day Delivery', cost: 24.99, days: '1 business day' }
        };
        
        let selectedShippingMethod = 'standard';
        let selectedPaymentMethod = 'credit-card';
        
        // Load order items
        function loadOrderItems() {
            const orderItemsContainer = document.getElementById('orderItemsContainer');
            
            // Clear container
            orderItemsContainer.innerHTML = '';
            
            // Check if order has items
            if (!order.items || order.items.length === 0) {
                // Redirect to cart if no items
                showMessage('Your cart is empty', 'error');
                setTimeout(() => {
                    window.location.href = 'cart.php';
                }, 2000);
                return;
            }
            
            // Add each order item
            order.items.forEach(item => {
                const orderItem = document.createElement('div');
                orderItem.className = 'order-item';
                orderItem.innerHTML = `
                    <div class="order-item-info">
                        <h4>${item.name}</h4>
                        <p>Qty: ${item.quantity}</p>
                    </div>
                    <div class="order-item-price">$${(item.price * item.quantity).toFixed(2)}</div>
                `;
                orderItemsContainer.appendChild(orderItem);
            });
            
            // Update order summary
            updateOrderSummary();
            
            // Update cart count
            const totalItems = order.items.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartCount').textContent = totalItems;
        }
        
        // Update order summary
        function updateOrderSummary() {
            if (!order.items || order.items.length === 0) return;
            
            // Update shipping cost
            order.shipping = shippingMethods[selectedShippingMethod].cost;
            
            // Update display
            document.getElementById('subtotal').textContent = `$${order.subtotal.toFixed(2)}`;
            document.getElementById('shipping').textContent = `$${order.shipping.toFixed(2)}`;
            document.getElementById('tax').textContent = `$${order.tax.toFixed(2)}`;
            document.getElementById('total').textContent = `$${order.total.toFixed(2)}`;
        }
        
        // Shipping method selection
        document.querySelectorAll('.payment-method[data-method]').forEach(method => {
            method.addEventListener('click', function() {
                // Remove selected class from all shipping methods
                document.querySelectorAll('.payment-method[data-method]').forEach(m => {
                    m.classList.remove('selected');
                });
                
                // Add selected class to clicked method
                this.classList.add('selected');
                
                // Update selected shipping method
                selectedShippingMethod = this.getAttribute('data-method');
                
                // Update order summary
                updateOrderSummary();
            });
        });
        
        // Payment method selection
        document.querySelectorAll('.payment-method[data-payment]').forEach(method => {
            method.addEventListener('click', function() {
                // Remove selected class from all payment methods
                document.querySelectorAll('.payment-method[data-payment]').forEach(m => {
                    m.classList.remove('selected');
                });
                
                // Add selected class to clicked method
                this.classList.add('selected');
                
                // Update selected payment method
                selectedPaymentMethod = this.getAttribute('data-payment');
                
                // Show/hide credit card form
                const creditCardForm = document.getElementById('creditCardForm');
                if (selectedPaymentMethod === 'credit-card') {
                    creditCardForm.style.display = 'block';
                } else {
                    creditCardForm.style.display = 'none';
                }
            });
        });
        
        // Card number formatting
        document.getElementById('cardNumber').addEventListener('input', function() {
            let value = this.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formatted = '';
            
            for (let i = 0; i < value.length; i++) {
                if (i > 0 && i % 4 === 0) {
                    formatted += ' ';
                }
                formatted += value[i];
            }
            
            this.value = formatted.substring(0, 19);
        });
        
        // Expiry date formatting
        document.getElementById('expiryDate').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            
            if (value.length >= 2) {
                this.value = value.substring(0, 2) + '/' + value.substring(2, 4);
            } else {
                this.value = value;
            }
        });
        
        // CVV formatting
        document.getElementById('cvv').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').substring(0, 4);
        });
        
        // ZIP code formatting
        document.getElementById('zipCode').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').substring(0, 5);
        });
        
        // Clear all errors
        function clearAllErrors() {
            // Hide all error messages
            document.querySelectorAll('.error-message').forEach(error => {
                error.style.display = 'none';
            });
            
            // Remove error styling from all inputs
            document.querySelectorAll('.input-with-icon input, .input-with-icon select').forEach(input => {
                input.classList.remove('error');
            });
        }
        
        // Show error for specific field
        function showError(fieldId, message) {
            const errorElement = document.getElementById(`${fieldId}Error`);
            const inputElement = document.getElementById(fieldId);
            
            if (errorElement && inputElement) {
                errorElement.textContent = message;
                errorElement.style.display = 'flex';
                inputElement.classList.add('error');
            }
        }
        
        // Validate form
        function validateForm() {
            let isValid = true;
            
            // Clear previous errors
            clearAllErrors();
            
            // Validate required fields
            const requiredFields = [
                'email', 'phone', 'firstName', 'lastName', 'address', 'city', 'state', 'zipCode', 'country'
            ];
            
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (!field.value.trim()) {
                    showError(fieldId, `This field is required`);
                    isValid = false;
                }
            });
            
            // Validate email
            const email = document.getElementById('email').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email && !emailRegex.test(email)) {
                showError('email', 'Please enter a valid email address');
                isValid = false;
            }
            
            // Validate phone (simple validation)
            const phone = document.getElementById('phone').value;
            if (phone && phone.replace(/\D/g, '').length < 10) {
                showError('phone', 'Please enter a valid phone number');
                isValid = false;
            }
            
            // Validate ZIP code
            const zipCode = document.getElementById('zipCode').value;
            if (zipCode && !/^\d{5}$/.test(zipCode)) {
                showError('zipCode', 'Please enter a valid 5-digit ZIP code');
                isValid = false;
            }
            
            // Validate credit card if selected
            if (selectedPaymentMethod === 'credit-card') {
                const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
                const expiryDate = document.getElementById('expiryDate').value;
                const cvv = document.getElementById('cvv').value;
                const cardName = document.getElementById('cardName').value;
                
                // Validate card number (simple Luhn check)
                if (!cardNumber || cardNumber.length < 16) {
                    showError('cardNumber', 'Please enter a valid card number');
                    isValid = false;
                }
                
                // Validate expiry date
                if (!expiryDate || !/^\d{2}\/\d{2}$/.test(expiryDate)) {
                    showError('expiryDate', 'Please enter a valid expiry date (MM/YY)');
                    isValid = false;
                }
                
                // Validate CVV
                if (!cvv || cvv.length < 3) {
                    showError('cvv', 'Please enter a valid CVV');
                    isValid = false;
                }
                
                // Validate card name
                if (!cardName.trim()) {
                    showError('cardName', 'Please enter the name on card');
                    isValid = false;
                }
            }
            
            return isValid;
        }
        
        // Place order button
        document.getElementById('placeOrderBtn').addEventListener('click', function() {
            // Validate form
            if (!validateForm()) {
                showMessage('Please fix the errors in the form', 'error');
                return;
            }
            
            // Disable button and show loading
            const placeOrderBtn = document.getElementById('placeOrderBtn');
            const originalText = placeOrderBtn.textContent;
            placeOrderBtn.textContent = 'Processing Order...';
            placeOrderBtn.disabled = true;
            
            // Simulate order processing
            setTimeout(() => {
                // Create order object
                const orderData = {
                    orderId: 'PC' + Date.now(),
                    items: order.items,
                    customer: {
                        email: document.getElementById('email').value,
                        phone: document.getElementById('phone').value,
                        firstName: document.getElementById('firstName').value,
                        lastName: document.getElementById('lastName').value,
                        address: document.getElementById('address').value,
                        city: document.getElementById('city').value,
                        state: document.getElementById('state').value,
                        zipCode: document.getElementById('zipCode').value,
                        country: document.getElementById('country').value
                    },
                    shipping: {
                        method: shippingMethods[selectedShippingMethod].name,
                        cost: shippingMethods[selectedShippingMethod].cost,
                        estimatedDays: shippingMethods[selectedShippingMethod].days
                    },
                    payment: {
                        method: selectedPaymentMethod === 'credit-card' ? 'Credit Card' : 'PayPal'
                    },
                    totals: {
                        subtotal: order.subtotal,
                        shipping: order.shipping,
                        tax: order.tax,
                        total: order.total
                    },
                    date: new Date().toISOString(),
                    status: 'Processing'
                };
                
                // Save order to localStorage
                localStorage.setItem('pawfectCareLastOrder', JSON.stringify(orderData));
                
                // Clear cart
                localStorage.removeItem('pawfectCareCart');
                localStorage.removeItem('pawfectCareOrder');
                
                // Show success message
                showMessage('Order placed successfully!', 'success');
                
                // Reset button
                placeOrderBtn.textContent = originalText;
                placeOrderBtn.disabled = false;
                
                // Redirect to order confirmation page
                setTimeout(() => {
                    window.location.href = 'order-confirmation.php';
                }, 2000);
                
            }, 2000);
        });
        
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
            
            // Load order items
            loadOrderItems();
            
            // Pre-fill form with user data if available
            const userData = JSON.parse(localStorage.getItem('pawfectCareUser'));
            if (userData) {
                const nameParts = userData.firstName ? userData.firstName.split(' ') : [];
                if (nameParts.length > 0) {
                    document.getElementById('firstName').value = nameParts[0] || '';
                    document.getElementById('lastName').value = nameParts.slice(1).join(' ') || userData.lastName || '';
                }
                document.getElementById('email').value = userData.email || '';
                document.getElementById('phone').value = userData.phone || '';
            }
        });
    </script>
</body>
</html>