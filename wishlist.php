<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist - Pawfect Care</title>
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
            margin-right: 15px;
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

        .wishlist-icon {
            position: relative;
            color: var(--brown);
            font-size: 1.3rem;
            text-decoration: none;
        }

        .wishlist-count {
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

        .header-icons {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* ====== WISHLIST SECTION ====== */
        .wishlist-section {
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .wishlist-header {
            margin-bottom: 40px;
            text-align: center;
        }

        .wishlist-header h1 {
            font-size: 2.5rem;
            color: var(--brown);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .wishlist-header p {
            color: var(--light-brown);
            font-size: 1.1rem;
            margin-top: 10px;
        }

        .wishlist-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: 0 3px 10px var(--shadow);
        }

        .wishlist-stats {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--pink);
        }

        .stat-label {
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .share-btn {
            background-color: var(--peach);
            color: var(--brown);
        }

        .share-btn:hover {
            background-color: #ffccaa;
        }

        .clear-btn {
            background-color: #f8d7da;
            color: #721c24;
        }

        .clear-btn:hover {
            background-color: #f5c6cb;
        }

        /* ====== WISHLIST GRID ====== */
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .wishlist-item {
            background-color: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px var(--shadow);
            transition: all 0.3s ease;
            position: relative;
        }

        .wishlist-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .item-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .wishlist-item:hover .item-image img {
            transform: scale(1.05);
        }

        .item-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: var(--pink);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .wishlist-actions-top {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .wishlist-item:hover .wishlist-actions-top {
            opacity: 1;
        }

        .item-action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--white);
            border: none;
            color: var(--brown);
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px var(--shadow);
        }

        .item-action-btn:hover {
            background-color: var(--pink);
            color: white;
            transform: scale(1.1);
        }

        .remove-btn:hover {
            background-color: #dc3545;
            color: white;
        }

        .item-details {
            padding: 20px;
        }

        .item-category {
            color: var(--light-brown);
            font-size: 0.9rem;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .item-title {
            color: var(--brown);
            font-size: 1.3rem;
            margin-bottom: 10px;
            font-weight: 600;
            line-height: 1.3;
        }

        .item-description {
            color: var(--light-brown);
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .item-price {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .price-current {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--brown);
        }

        .price-original {
            font-size: 1rem;
            color: var(--light-brown);
            text-decoration: line-through;
            margin-left: 5px;
        }

        .price-sale {
            background-color: #d4edda;
            color: #155724;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .item-stock {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .in-stock {
            color: #28a745;
            font-weight: 600;
        }

        .low-stock {
            color: #ffc107;
            font-weight: 600;
        }

        .out-of-stock {
            color: #dc3545;
            font-weight: 600;
        }

        .item-actions {
            display: flex;
            gap: 10px;
        }

        .add-to-cart-btn {
            flex: 1;
            padding: 12px;
            background-color: var(--pink);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .add-to-cart-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-2px);
        }

        .add-to-cart-btn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .view-details-btn {
            padding: 12px 15px;
            background-color: var(--cream);
            color: var(--brown);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .view-details-btn:hover {
            background-color: var(--peach);
        }

        /* ====== EMPTY WISHLIST ====== */
        .empty-wishlist {
            text-align: center;
            padding: 60px 20px;
            background-color: var(--white);
            border-radius: 20px;
            box-shadow: 0 5px 15px var(--shadow);
            margin-top: 30px;
        }

        .empty-wishlist i {
            font-size: 5rem;
            color: var(--peach);
            margin-bottom: 20px;
        }

        .empty-wishlist h3 {
            color: var(--brown);
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .empty-wishlist p {
            color: var(--light-brown);
            margin-bottom: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .browse-btn {
            display: inline-block;
            background-color: var(--pink);
            color: var(--white);
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin: 5px;
        }

        .browse-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        .secondary-btn {
            background-color: var(--cream);
            color: var(--brown);
        }

        .secondary-btn:hover {
            background-color: var(--peach);
        }

        /* ====== WISHLIST SHARING ====== */
        .sharing-options {
            display: none;
            margin-top: 20px;
            padding: 20px;
            background-color: var(--cream);
            border-radius: 15px;
            text-align: center;
        }

        .sharing-options.active {
            display: block;
        }

        .sharing-options h3 {
            color: var(--brown);
            margin-bottom: 15px;
        }

        .share-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .share-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .share-icon:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }

        .facebook {
            background-color: #3b5998;
        }

        .twitter {
            background-color: #1da1f2;
        }

        .pinterest {
            background-color: #bd081c;
        }

        .email {
            background-color: var(--brown);
        }

        .copy-link {
            margin-top: 15px;
        }

        .copy-link-btn {
            background-color: var(--white);
            color: var(--brown);
            border: 2px solid var(--pink);
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 auto;
            transition: all 0.3s ease;
        }

        .copy-link-btn:hover {
            background-color: var(--pink);
            color: white;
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
            
            .wishlist-actions {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .wishlist-stats {
                flex-direction: column;
                gap: 10px;
            }
            
            .wishlist-grid {
                grid-template-columns: 1fr;
            }
            
            .item-actions {
                flex-direction: column;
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
                        <li><a href="wishlist.php" class="active"><i class="fas fa-heart"></i> Wishlist</a></li>
                    </ul>
                </nav>
                
                <!-- Header Icons -->
                <div class="header-icons">
                    <a href="cart.php" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">3</span>
                    </a>
                    
                    <a href="wishlist.php" class="wishlist-icon">
                        <i class="fas fa-heart"></i>
                        <span class="wishlist-count" id="wishlistCount">5</span>
                    </a>
                </div>
            </div>
        </header>
        
        <!-- Interactive Mascot -->
        <div class="mascot-container">
            <div class="mascot" id="mascot">
                <div class="mascot-mouth"></div>
            </div>
            <div class="mascot-talk" id="mascotTalk">Save your favorite products!</div>
        </div>
        
        <!-- Wishlist Section -->
        <section class="wishlist-section">
            <div class="wishlist-header">
                <h1><i class="fas fa-heart"></i> My Wishlist</h1>
                <p>Save products you love for later purchase</p>
            </div>
            
            <!-- Wishlist Actions -->
            <div class="wishlist-actions">
                <div class="wishlist-stats">
                    <div class="stat-item">
                        <div class="stat-number" id="wishlistTotal">5</div>
                        <div class="stat-label">Items</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" id="wishlistValue">$245.95</div>
                        <div class="stat-label">Total Value</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" id="onSaleItems">2</div>
                        <div class="stat-label">On Sale</div>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button class="action-btn share-btn" id="shareWishlistBtn">
                        <i class="fas fa-share-alt"></i> Share Wishlist
                    </button>
                    <button class="action-btn clear-btn" id="clearWishlistBtn">
                        <i class="fas fa-trash"></i> Clear All
                    </button>
                </div>
            </div>
            
            <!-- Sharing Options -->
            <div class="sharing-options" id="sharingOptions">
                <h3>Share Your Wishlist</h3>
                <p>Share your wishlist with friends and family</p>
                <div class="share-icons">
                    <a href="#" class="share-icon facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="share-icon twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="share-icon pinterest">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                    <a href="#" class="share-icon email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
                <div class="copy-link">
                    <button class="copy-link-btn" id="copyLinkBtn">
                        <i class="fas fa-copy"></i> Copy Wishlist Link
                    </button>
                </div>
            </div>
            
            <!-- Wishlist Grid -->
            <div class="wishlist-grid" id="wishlistGrid">
                <!-- Wishlist items will be loaded here dynamically -->
            </div>
            
            <!-- Empty Wishlist Message -->
            <div class="empty-wishlist" id="emptyWishlistMessage" style="display: none;">
                <i class="fas fa-heart"></i>
                <h3>Your Wishlist is Empty</h3>
                <p>You haven't added any products to your wishlist yet. Start browsing our collection of premium pet products and save your favorites for later!</p>
                <div>
                    <a href="pet-shop.php" class="browse-btn">Browse Products</a>
                    <a href="categories.php" class="browse-btn secondary-btn">View Categories</a>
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
                        <li><a href="wishlist.php">My Wishlist</a></li>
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
        
        // Random mascot messages for wishlist page
        function getRandomMascotMessage() {
            const messages = [
                "Save your favorite products!",
                "Your pets will love these!",
                "Don't forget to check sales!",
                "Share your wishlist with friends!",
                "Great choices for your pets!",
                "Treat your pets to the best!",
                "Quality products for happy pets!",
                "Your wishlist is looking good!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Wishlist data
        let wishlistItems = [
            {
                id: 1,
                name: "Premium Dog Food",
                description: "Grain-free, high-protein formula for adult dogs",
                category: "Dog Food",
                price: 34.99,
                originalPrice: 39.99,
                image: "https://images.unsplash.com/photo-1589924691995-400dc9ecc119?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80",
                inStock: true,
                stockLevel: "high",
                addedDate: "2023-10-15"
            },
            {
                id: 2,
                name: "Cat Toy Set",
                description: "Interactive toys to keep your cat entertained",
                category: "Cat Toys",
                price: 19.99,
                originalPrice: null,
                image: "https://images.unsplash.com/photo-1592194996308-7b43878e84a6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1174&q=80",
                inStock: true,
                stockLevel: "medium",
                addedDate: "2023-10-14"
            },
            {
                id: 3,
                name: "Pet Grooming Kit",
                description: "Complete grooming kit for dogs and cats",
                category: "Grooming",
                price: 45.50,
                originalPrice: 55.00,
                image: "https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80",
                inStock: true,
                stockLevel: "low",
                addedDate: "2023-10-12"
            },
            {
                id: 4,
                name: "Bird Cage & Accessories",
                description: "Spacious cage with perches and toys",
                category: "Bird Supplies",
                price: 89.99,
                originalPrice: null,
                image: "https://images.unsplash.com/photo-1552728089-57bdde30beb3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1250&q=80",
                inStock: false,
                stockLevel: "out",
                addedDate: "2023-10-10"
            },
            {
                id: 5,
                name: "Aquarium Starter Kit",
                description: "Complete setup for freshwater fish",
                category: "Fish Supplies",
                price: 120.00,
                originalPrice: 150.00,
                image: "https://images.unsplash.com/photo-1524704654690-b56c05c78a00?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80",
                inStock: true,
                stockLevel: "high",
                addedDate: "2023-10-08"
            }
        ];
        
        // Load wishlist items
        function loadWishlistItems() {
            const wishlistGrid = document.getElementById('wishlistGrid');
            const emptyWishlistMessage = document.getElementById('emptyWishlistMessage');
            
            // Check if wishlist is empty
            if (wishlistItems.length === 0) {
                wishlistGrid.innerHTML = '';
                emptyWishlistMessage.style.display = 'block';
                updateWishlistStats();
                updateHeaderCounts();
                return;
            }
            
            // Clear container
            wishlistGrid.innerHTML = '';
            emptyWishlistMessage.style.display = 'none';
            
            // Add each wishlist item
            wishlistItems.forEach(item => {
                const wishlistItem = document.createElement('div');
                wishlistItem.className = 'wishlist-item';
                wishlistItem.setAttribute('data-id', item.id);
                
                // Calculate discount if on sale
                const discount = item.originalPrice ? 
                    Math.round(((item.originalPrice - item.price) / item.originalPrice) * 100) : 0;
                
                // Determine stock status
                let stockText = '';
                let stockClass = '';
                if (!item.inStock) {
                    stockText = 'Out of Stock';
                    stockClass = 'out-of-stock';
                } else if (item.stockLevel === 'low') {
                    stockText = 'Low Stock';
                    stockClass = 'low-stock';
                } else {
                    stockText = 'In Stock';
                    stockClass = 'in-stock';
                }
                
                wishlistItem.innerHTML = `
                    <div class="item-image">
                        <img src="${item.image}" alt="${item.name}">
                        ${discount > 0 ? `<div class="item-badge">${discount}% OFF</div>` : ''}
                        <div class="wishlist-actions-top">
                            <button class="item-action-btn remove-btn" data-id="${item.id}">
                                <i class="fas fa-times"></i>
                            </button>
                            <button class="item-action-btn move-to-cart-btn" data-id="${item.id}">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                    <div class="item-details">
                        <div class="item-category">
                            <i class="fas fa-tag"></i> ${item.category}
                        </div>
                        <h3 class="item-title">${item.name}</h3>
                        <p class="item-description">${item.description}</p>
                        
                        <div class="item-price">
                            <div>
                                <span class="price-current">$${item.price.toFixed(2)}</span>
                                ${item.originalPrice ? 
                                    `<span class="price-original">$${item.originalPrice.toFixed(2)}</span>` : ''}
                            </div>
                            ${discount > 0 ? `<span class="price-sale">SAVE ${discount}%</span>` : ''}
                        </div>
                        
                        <div class="item-stock">
                            <i class="fas fa-box"></i>
                            <span class="${stockClass}">${stockText}</span>
                        </div>
                        
                        <div class="item-actions">
                            <button class="add-to-cart-btn" data-id="${item.id}" ${!item.inStock ? 'disabled' : ''}>
                                <i class="fas fa-shopping-cart"></i>
                                ${!item.inStock ? 'Out of Stock' : 'Add to Cart'}
                            </button>
                            <button class="view-details-btn" data-id="${item.id}">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </div>
                    </div>
                `;
                wishlistGrid.appendChild(wishlistItem);
            });
            
            // Update stats
            updateWishlistStats();
            
            // Update header counts
            updateHeaderCounts();
            
            // Add event listeners to buttons
            addEventListeners();
        }
        
        // Update wishlist statistics
        function updateWishlistStats() {
            // Calculate total items
            const totalItems = wishlistItems.length;
            document.getElementById('wishlistTotal').textContent = totalItems;
            
            // Calculate total value
            const totalValue = wishlistItems.reduce((sum, item) => sum + item.price, 0);
            document.getElementById('wishlistValue').textContent = `$${totalValue.toFixed(2)}`;
            
            // Count items on sale
            const onSaleItems = wishlistItems.filter(item => item.originalPrice !== null).length;
            document.getElementById('onSaleItems').textContent = onSaleItems;
        }
        
        // Update header counts
        function updateHeaderCounts() {
            // Update wishlist count
            document.getElementById('wishlistCount').textContent = wishlistItems.length;
            
            // Update cart count (you would load this from localStorage)
            const cartItems = JSON.parse(localStorage.getItem('pawfectCareCart')) || [];
            const cartItemCount = cartItems.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartCount').textContent = cartItemCount;
        }
        
        // Add event listeners to wishlist buttons
        function addEventListeners() {
            // Remove buttons
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    removeFromWishlist(id);
                });
            });
            
            // Move to cart buttons
            document.querySelectorAll('.move-to-cart-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    moveToCart(id);
                });
            });
            
            // Add to cart buttons
            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    addToCart(id);
                });
            });
            
            // View details buttons
            document.querySelectorAll('.view-details-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    viewProductDetails(id);
                });
            });
        }
        
        // Remove item from wishlist
        function removeFromWishlist(id) {
            const itemIndex = wishlistItems.findIndex(item => item.id === id);
            
            if (itemIndex !== -1) {
                const itemName = wishlistItems[itemIndex].name;
                wishlistItems.splice(itemIndex, 1);
                
                // Save to localStorage
                saveWishlistToStorage();
                
                // Reload wishlist
                loadWishlistItems();
                
                showMessage(`"${itemName}" removed from wishlist`, 'success');
            }
        }
        
        // Move item to cart
        function moveToCart(id) {
            const itemIndex = wishlistItems.findIndex(item => item.id === id);
            
            if (itemIndex !== -1) {
                const item = wishlistItems[itemIndex];
                
                // Check if item is in stock
                if (!item.inStock) {
                    showMessage('This item is currently out of stock', 'error');
                    return;
                }
                
                // Add to cart
                addToCart(id);
                
                // Remove from wishlist
                wishlistItems.splice(itemIndex, 1);
                
                // Save to localStorage
                saveWishlistToStorage();
                
                // Reload wishlist
                loadWishlistItems();
                
                showMessage(`"${item.name}" moved to cart`, 'success');
            }
        }
        
        // Add item to cart
        function addToCart(id) {
            const item = wishlistItems.find(item => item.id === id);
            
            if (!item) return;
            
            // Check if item is in stock
            if (!item.inStock) {
                showMessage('This item is currently out of stock', 'error');
                return;
            }
            
            // Load existing cart from localStorage
            let cartItems = JSON.parse(localStorage.getItem('pawfectCareCart')) || [];
            
            // Check if item already exists in cart
            const existingItemIndex = cartItems.findIndex(cartItem => cartItem.id === id);
            
            if (existingItemIndex !== -1) {
                // Update quantity
                cartItems[existingItemIndex].quantity += 1;
            } else {
                // Add new item to cart
                cartItems.push({
                    id: item.id,
                    name: item.name,
                    description: item.description,
                    price: item.price,
                    quantity: 1,
                    image: item.image
                });
            }
            
            // Save cart to localStorage
            localStorage.setItem('pawfectCareCart', JSON.stringify(cartItems));
            
            // Update cart count
            updateHeaderCounts();
            
            showMessage(`"${item.name}" added to cart`, 'success');
        }
        
        // View product details (would redirect to product page in real app)
        function viewProductDetails(id) {
            const item = wishlistItems.find(item => item.id === id);
            
            if (item) {
                showMessage(`Redirecting to ${item.name} details...`, 'info');
                // In a real app: window.location.href = `product-details.php?id=${id}`;
            }
        }
        
        // Save wishlist to localStorage
        function saveWishlistToStorage() {
            localStorage.setItem('pawfectCareWishlist', JSON.stringify(wishlistItems));
        }
        
        // Load wishlist from localStorage
        function loadWishlistFromStorage() {
            const savedWishlist = localStorage.getItem('pawfectCareWishlist');
            if (savedWishlist) {
                wishlistItems = JSON.parse(savedWishlist);
            }
        }
        
        // Share wishlist button
        document.getElementById('shareWishlistBtn').addEventListener('click', function() {
            const sharingOptions = document.getElementById('sharingOptions');
            sharingOptions.classList.toggle('active');
        });
        
        // Copy wishlist link
        document.getElementById('copyLinkBtn').addEventListener('click', function() {
            const wishlistLink = `${window.location.origin}/wishlist.php?shared=true`;
            
            // Create temporary input element
            const tempInput = document.createElement('input');
            tempInput.value = wishlistLink;
            document.body.appendChild(tempInput);
            
            // Select and copy text
            tempInput.select();
            tempInput.setSelectionRange(0, 99999); // For mobile devices
            
            try {
                document.execCommand('copy');
                showMessage('Wishlist link copied to clipboard!', 'success');
            } catch (err) {
                showMessage('Failed to copy link', 'error');
            }
            
            // Remove temporary input
            document.body.removeChild(tempInput);
        });
        
        // Clear wishlist button
        document.getElementById('clearWishlistBtn').addEventListener('click', function() {
            if (wishlistItems.length === 0) {
                showMessage('Your wishlist is already empty', 'info');
                return;
            }
            
            if (confirm('Are you sure you want to clear your entire wishlist? This action cannot be undone.')) {
                wishlistItems = [];
                saveWishlistToStorage();
                loadWishlistItems();
                showMessage('Wishlist cleared', 'success');
            }
        });
        
        // Share icons
        document.querySelectorAll('.share-icon').forEach(icon => {
            icon.addEventListener('click', function(e) {
                e.preventDefault();
                const platform = this.classList.contains('facebook') ? 'Facebook' :
                                this.classList.contains('twitter') ? 'Twitter' :
                                this.classList.contains('pinterest') ? 'Pinterest' : 'Email';
                showMessage(`Sharing wishlist on ${platform}...`, 'info');
            });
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
            
            // Load wishlist from storage and display
            loadWishlistFromStorage();
            loadWishlistItems();
            
            // Check for shared wishlist parameter
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('shared') === 'true') {
                showMessage('You are viewing a shared wishlist', 'info');
            }
        });
    </script>
</body>
</html>