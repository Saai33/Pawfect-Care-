<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Shop - Pawfect Care</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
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

        /* ====== CART ICON ====== */
        .cart-icon {
            position: relative;
            margin-left: 20px;
            cursor: pointer;
        }

        .cart-icon i {
            font-size: 1.5rem;
            color: var(--brown);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--pink);
            color: var(--white);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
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

        /* ====== PAGE HERO ====== */
        .page-hero {
            background: linear-gradient(rgba(255, 214, 185, 0.8), rgba(255, 182, 193, 0.7)), url('https://images.unsplash.com/photo-1589924691995-400dc9ecc119?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80');
            background-size: cover;
            background-position: center;
            min-height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 20px;
        }

        .page-hero-content {
            max-width: 800px;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px var(--shadow);
        }

        .page-hero h1 {
            font-size: 3rem;
            color: var(--brown);
            margin-bottom: 15px;
        }

        .page-hero p {
            font-size: 1.2rem;
            color: var(--light-brown);
        }

        /* ====== SHOP SECTION ====== */
        .shop {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            color: var(--brown);
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--light-brown);
            font-size: 1.2rem;
            margin-bottom: 50px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .shop-filters {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 40px;
        }

        .filter-btn {
            background-color: var(--white);
            border: 2px solid var(--peach);
            color: var(--brown);
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-btn:hover, .filter-btn.active {
            background-color: var(--pink);
            color: var(--white);
            border-color: var(--pink);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .product-card {
            background-color: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px var(--shadow);
            transition: transform 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: var(--pink);
            color: var(--white);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }

        .product-image {
            height: 200px;
            width: 100%;
            background-size: cover;
            background-position: center;
            background-color: var(--peach);
        }

        .product-content {
            padding: 25px;
        }

        .product-category {
            color: var(--pink);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
        }

        .product-title {
            color: var(--brown);
            font-size: 1.3rem;
            margin-bottom: 10px;
            height: 60px;
        }

        .product-description {
            color: var(--light-brown);
            font-size: 0.95rem;
            margin-bottom: 20px;
            height: 60px;
            overflow: hidden;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            color: var(--brown);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .product-price span {
            font-size: 1rem;
            color: var(--light-brown);
            text-decoration: line-through;
            margin-left: 5px;
        }

        .add-to-cart {
            background-color: var(--pink);
            color: var(--white);
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .add-to-cart:hover {
            background-color: var(--rose-gold);
            transform: scale(1.1);
        }

        /* ====== SHOP BY CATEGORY ====== */
        .shop-categories {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .categories-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .category-item {
            background-color: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px var(--shadow);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .category-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px var(--shadow);
        }

        .category-image {
            height: 150px;
            width: 100%;
            background-size: cover;
            background-position: center;
        }

        .category-info {
            padding: 20px;
            text-align: center;
        }

        .category-info h3 {
            color: var(--brown);
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .category-info p {
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        /* ====== FEATURED PRODUCTS ====== */
        .featured-products {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .featured-slider {
            position: relative;
            margin-top: 40px;
            overflow: hidden;
        }

        .slider-container {
            display: flex;
            transition: transform 0.5s ease;
            gap: 30px;
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: var(--white);
            color: var(--brown);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 5px 15px var(--shadow);
            z-index: 10;
            border: none;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .slider-btn:hover {
            background-color: var(--pink);
            color: var(--white);
        }

        .slider-btn.prev {
            left: -25px;
        }

        .slider-btn.next {
            right: -25px;
        }

        /* ====== CART MODAL ====== */
        .cart-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1001;
            justify-content: flex-end;
        }

        .cart-modal.active {
            display: flex;
        }

        .cart-content {
            width: 400px;
            background-color: var(--white);
            height: 100%;
            padding: 30px;
            overflow-y: auto;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        .cart-modal.active .cart-content {
            transform: translateX(0);
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--peach);
        }

        .cart-header h3 {
            color: var(--brown);
            font-size: 1.8rem;
        }

        .close-cart {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--brown);
            cursor: pointer;
        }

        .cart-items {
            margin-bottom: 30px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--peach);
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            background-size: cover;
            background-position: center;
            margin-right: 15px;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-title {
            color: var(--brown);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .cart-item-price {
            color: var(--pink);
            font-weight: 700;
        }

        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            background-color: var(--peach);
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--brown);
            font-weight: 700;
        }

        .quantity {
            color: var(--brown);
            font-weight: 600;
            min-width: 30px;
            text-align: center;
        }

        .remove-item {
            background: none;
            border: none;
            color: var(--light-brown);
            cursor: pointer;
            font-size: 1.2rem;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-top: 20px;
            border-top: 2px solid var(--peach);
        }

        .cart-total h4 {
            color: var(--brown);
            font-size: 1.3rem;
        }

        .cart-total-price {
            color: var(--brown);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .cart-actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .cart-btn {
            padding: 15px;
            border-radius: 25px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cart-btn.checkout {
            background-color: var(--pink);
            color: var(--white);
        }

        .cart-btn.checkout:hover {
            background-color: var(--rose-gold);
        }

        .cart-btn.continue {
            background-color: transparent;
            border: 2px solid var(--pink);
            color: var(--pink);
        }

        .cart-btn.continue:hover {
            background-color: var(--pink);
            color: var(--white);
        }

        .empty-cart {
            text-align: center;
            padding: 40px 20px;
            color: var(--light-brown);
        }

        .empty-cart i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--peach);
        }

        /* ====== CTA SECTION ====== */
        .cta-section {
            padding: 60px 20px;
            background: linear-gradient(rgba(139, 115, 85, 0.9), rgba(139, 115, 85, 0.9)), url('https://images.unsplash.com/photo-1591946614720-90a587da4a36?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80');
            background-size: cover;
            background-position: center;
            text-align: center;
            color: var(--white);
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .cta-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--peach);
        }

        .cta-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: var(--cream);
        }

        .cta-button {
            display: inline-block;
            background-color: var(--pink);
            color: var(--white);
            padding: 15px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .cta-button:hover {
            background-color: var(--rose-gold);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* ====== FOOTER ====== */
        footer {
            background-color: var(--brown);
            color: var(--cream);
            padding: 40px 20px;
            display: block;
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
                flex-wrap: wrap;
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
            
            .page-hero h1 {
                font-size: 2.5rem;
            }
            
            .page-hero-content {
                padding: 30px 20px;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .shop-filters {
                flex-direction: column;
                align-items: center;
            }
            
            .products-grid, .categories-grid {
                grid-template-columns: 1fr;
            }
            
            .mascot-container {
                width: 80px;
                height: 80px;
                bottom: 10px;
                right: 10px;
            }
            
            .slider-btn {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }
            
            .slider-btn.prev {
                left: 10px;
            }
            
            .slider-btn.next {
                right: 10px;
            }
            
            .cart-content {
                width: 100%;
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
                        <li><a href="pet-care-services.php"><i class="fas fa-heart"></i> Pet Care</a></li>
                        <li><a href="pet-shop.php" class="active"><i class="fas fa-shopping-cart"></i> Shop</a></li>
                        <li><a href="adoption.php"><i class="fas fa-dog"></i> Adoption</a></li>
                        <li><a href="blog.php"><i class="fas fa-blog"></i> Blog</a></li>
                        <li><a href="about.php"><i class="fas fa-users"></i> About</a></li>
                        <li><a href="contact.php"><i class="fas fa-address-book"></i> Contact</a></li>
                        <li><a href="profile.php" class="profile-btn"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    </ul>
                </nav>
                
                <!-- Cart Icon -->
                <div class="cart-icon" id="cartIcon">
                    <i class="fas fa-shopping-cart"></i>
                    <div class="cart-count" id="cartCount">0</div>
                </div>
            </div>
        </header>
        
        <!-- Interactive Mascot -->
        <div class="mascot-container">
            <div class="mascot" id="mascot">
                <div class="mascot-mouth"></div>
            </div>
            <div class="mascot-talk" id="mascotTalk">Check out our premium pet products!</div>
        </div>
        
        <!-- Page Hero -->
        <section class="page-hero">
            <div class="page-hero-content">
                <h1>Pet Shop</h1>
                <p>Discover premium pet food, toys, accessories, and health products for your furry, feathery, and scaly friends. Quality products for happy, healthy pets.</p>
            </div>
        </section>
        
        <!-- Shop Section -->
        <section class="shop">
            <h2 class="section-title">Premium Pet Products</h2>
            <p class="section-subtitle">Browse our carefully curated selection of high-quality pet products. Filter by category to find exactly what you need for your pet.</p>
            
            <!-- Shop Filters -->
            <div class="shop-filters">
                <button class="filter-btn active" data-filter="all">All Products</button>
                <button class="filter-btn" data-filter="food"><i class="fas fa-utensils"></i> Food</button>
                <button class="filter-btn" data-filter="toys"><i class="fas fa-baseball-ball"></i> Toys</button>
                <button class="filter-btn" data-filter="accessories"><i class="fas fa-tshirt"></i> Accessories</button>
                <button class="filter-btn" data-filter="health"><i class="fas fa-heartbeat"></i> Health</button>
            </div>
            
            <!-- Products Grid -->
            <div class="products-grid">
                <!-- Product 1 -->
                <div class="product-card" data-category="food">
                    <div class="product-badge">Bestseller</div>
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1591946614720-90a587da4a36?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80');"></div>
                    <div class="product-content">
                        <span class="product-category">Food</span>
                        <h3 class="product-title">Premium Dog Food - Chicken & Rice</h3>
                        <p class="product-description">High-protein formula with real chicken, brown rice, and essential vitamins for optimal canine health.</p>
                        <div class="product-footer">
                            <div class="product-price">$24.99 <span>$29.99</span></div>
                            <button class="add-to-cart" data-id="1" data-name="Premium Dog Food" data-price="24.99" data-image="https://images.unsplash.com/photo-1591946614720-90a587da4a36?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 2 -->
                <div class="product-card" data-category="toys">
                    <div class="product-badge">New</div>
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                    <div class="product-content">
                        <span class="product-category">Toys</span>
                        <h3 class="product-title">Interactive Puzzle Toy for Dogs</h3>
                        <p class="product-description">Mental stimulation toy that challenges your dog's problem-solving skills with treat compartments.</p>
                        <div class="product-footer">
                            <div class="product-price">$18.50</div>
                            <button class="add-to-cart" data-id="2" data-name="Interactive Puzzle Toy" data-price="18.50" data-image="https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 3 -->
                <div class="product-card" data-category="accessories">
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1554456854-55a089fd4cb2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                    <div class="product-content">
                        <span class="product-category">Accessories</span>
                        <h3 class="product-title">Comfortable Dog Harness</h3>
                        <p class="product-description">Padded harness with reflective strips for safety during evening walks. Adjustable for perfect fit.</p>
                        <div class="product-footer">
                            <div class="product-price">$32.99</div>
                            <button class="add-to-cart" data-id="3" data-name="Comfortable Dog Harness" data-price="32.99" data-image="https://images.unsplash.com/photo-1554456854-55a089fd4cb2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 4 -->
                <div class="product-card" data-category="health">
                    <div class="product-badge">Sale</div>
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=764&q=80');"></div>
                    <div class="product-content">
                        <span class="product-category">Health</span>
                        <h3 class="product-title">Dental Care Kit for Pets</h3>
                        <p class="product-description">Complete dental care set including toothbrush, toothpaste, and dental chews for oral health.</p>
                        <div class="product-footer">
                            <div class="product-price">$22.99 <span>$28.99</span></div>
                            <button class="add-to-cart" data-id="4" data-name="Dental Care Kit" data-price="22.99" data-image="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=764&q=80">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 5 -->
                <div class="product-card" data-category="food">
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1596273315327-5f059f3f0f8d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80');"></div>
                    <div class="product-content">
                        <span class="product-category">Food</span>
                        <h3 class="product-title">Grain-Free Cat Food - Salmon</h3>
                        <p class="product-description">Natural salmon recipe with omega fatty acids for healthy skin and coat. Grain-free formula.</p>
                        <div class="product-footer">
                            <div class="product-price">$26.50</div>
                            <button class="add-to-cart" data-id="5" data-name="Grain-Free Cat Food" data-price="26.50" data-image="https://images.unsplash.com/photo-1596273315327-5f059f3f0f8d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 6 -->
                <div class="product-card" data-category="toys">
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1533738363-b7f9aef128ce?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80');"></div>
                    <div class="product-content">
                        <span class="product-category">Toys</span>
                        <h3 class="product-title">Catnip Toys Set (3 Pack)</h3>
                        <p class="product-description">Set of three catnip-infused toys to stimulate your cat's natural hunting instincts and provide hours of fun.</p>
                        <div class="product-footer">
                            <div class="product-price">$14.99</div>
                            <button class="add-to-cart" data-id="6" data-name="Catnip Toys Set" data-price="14.99" data-image="https://images.unsplash.com/photo-1533738363-b7f9aef128ce?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 7 -->
                <div class="product-card" data-category="accessories">
                    <div class="product-badge">New</div>
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1559131397-f94da358a5d5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80');"></div>
                    <div class="product-content">
                        <span class="product-category">Accessories</span>
                        <h3 class="product-title">Comfort Pet Bed - Memory Foam</h3>
                        <p class="product-description">Orthopedic memory foam bed with removable washable cover. Supports joints for older pets.</p>
                        <div class="product-footer">
                            <div class="product-price">$49.99</div>
                            <button class="add-to-cart" data-id="7" data-name="Comfort Pet Bed" data-price="49.99" data-image="https://images.unsplash.com/photo-1559131397-f94da358a5d5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 8 -->
                <div class="product-card" data-category="health">
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80');"></div>
                    <div class="product-content">
                        <span class="product-category">Health</span>
                        <h3 class="product-title">Flea & Tick Prevention Treatment</h3>
                        <p class="product-description">Monthly topical treatment that protects against fleas, ticks, and mosquitoes for up to 30 days.</p>
                        <div class="product-footer">
                            <div class="product-price">$28.75</div>
                            <button class="add-to-cart" data-id="8" data-name="Flea & Tick Prevention" data-price="28.75" data-image="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Shop by Category -->
        <section class="shop-categories">
            <div class="categories-container">
                <h2 class="section-title">Shop by Category</h2>
                <p class="section-subtitle">Find the perfect products for your pet's specific needs by browsing our specialized categories.</p>
                
                <div class="categories-grid">
                    <!-- Category 1 -->
                    <a href="#" class="category-item">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1541364983171-a8ba01e95cfc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80');"></div>
                        <div class="category-info">
                            <h3>Dog Supplies</h3>
                            <p>Food, toys, beds, leashes, and everything else your canine companion needs.</p>
                        </div>
                    </a>
                    
                    <!-- Category 2 -->
                    <a href="#" class="category-item">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1513360371669-4adf3dd7dff8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                        <div class="category-info">
                            <h3>Cat Supplies</h3>
                            <p>Litter, scratching posts, toys, food, and accessories for your feline friends.</p>
                        </div>
                    </a>
                    
                    <!-- Category 3 -->
                    <a href="#" class="category-item">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1551085254-e96b210db58a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1130&q=80');"></div>
                        <div class="category-info">
                            <h3>Bird Supplies</h3>
                            <p>Cages, food, toys, and accessories for feathered companions of all sizes.</p>
                        </div>
                    </a>
                    
                    <!-- Category 4 -->
                    <a href="#" class="category-item">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1551020327-0309f5c10c73?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80');"></div>
                        <div class="category-info">
                            <h3>Small Pet Supplies</h3>
                            <p>Habitats, food, bedding, and toys for rabbits, guinea pigs, hamsters, and more.</p>
                        </div>
                    </a>
                </div>
            </div>
        </section>
        
        <!-- Featured Products -->
        <section class="featured-products">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Check out our most popular and highly-rated products loved by pets and pet parents alike.</p>
            
            <div class="featured-slider">
                <button class="slider-btn prev" id="prevBtn">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="slider-btn next" id="nextBtn">
                    <i class="fas fa-chevron-right"></i>
                </button>
                
                <div class="slider-container" id="sliderContainer">
                    <!-- Slider items will be populated by JavaScript -->
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Need Help Choosing Products?</h2>
                <p>Our pet care experts can help you select the right products for your pet's specific needs, age, and health requirements.</p>
                <button class="cta-button" id="consultationBtn">Get Personalized Recommendations</button>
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
    
    <!-- Cart Modal -->
    <div class="cart-modal" id="cartModal">
        <div class="cart-content">
            <div class="cart-header">
                <h3>Your Cart</h3>
                <button class="close-cart" id="closeCart">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="cart-items" id="cartItems">
                <!-- Cart items will be populated by JavaScript -->
                <div class="empty-cart" id="emptyCart">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Your cart is empty</p>
                    <p>Add some products to get started!</p>
                </div>
            </div>
            
            <div class="cart-total" id="cartTotal" style="display: none;">
                <h4>Total:</h4>
                <div class="cart-total-price" id="cartTotalPrice">$0.00</div>
            </div>
            
            <div class="cart-actions" id="cartActions" style="display: none;">
                <button class="cart-btn checkout">Proceed to Checkout</button>
                <button class="cart-btn continue">Continue Shopping</button>
            </div>
        </div>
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
        
        // Random mascot messages for shop page
        function getRandomMascotMessage() {
            const messages = [
                "Check out our premium pet products!",
                "New toys just arrived!",
                "Healthy food for happy pets!",
                "Don't forget dental care products!",
                "We have comfortable pet beds!",
                "Sale on selected items!",
                "Quality products for your pets!",
                "Free shipping on orders over $50!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Cart functionality
        let cart = [];
        const cartIcon = document.getElementById('cartIcon');
        const cartCount = document.getElementById('cartCount');
        const cartModal = document.getElementById('cartModal');
        const closeCart = document.getElementById('closeCart');
        const cartItems = document.getElementById('cartItems');
        const emptyCart = document.getElementById('emptyCart');
        const cartTotal = document.getElementById('cartTotal');
        const cartTotalPrice = document.getElementById('cartTotalPrice');
        const cartActions = document.getElementById('cartActions');
        
        // Open cart modal
        cartIcon.addEventListener('click', () => {
            cartModal.classList.add('active');
            updateCartDisplay();
        });
        
        // Close cart modal
        closeCart.addEventListener('click', () => {
            cartModal.classList.remove('active');
        });
        
        // Close cart modal when clicking outside
        cartModal.addEventListener('click', (e) => {
            if (e.target === cartModal) {
                cartModal.classList.remove('active');
            }
        });
        
        // Add to cart functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners to all "Add to Cart" buttons
            const addToCartButtons = document.querySelectorAll('.add-to-cart');
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const price = parseFloat(this.getAttribute('data-price'));
                    const image = this.getAttribute('data-image');
                    
                    addToCart(id, name, price, image);
                    
                    // Visual feedback
                    this.innerHTML = '<i class="fas fa-check"></i>';
                    this.style.backgroundColor = '#4CAF50';
                    
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-cart-plus"></i>';
                        this.style.backgroundColor = '';
                    }, 1000);
                });
            });
            
            // Filter products
            const filterButtons = document.querySelectorAll('.filter-btn');
            const productCards = document.querySelectorAll('.product-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Show/hide cards based on filter
                    productCards.forEach(card => {
                        if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
            
            // Initialize featured products slider
            initializeSlider();
            
            // Consultation button
            document.getElementById('consultationBtn').addEventListener('click', function() {
                alert('Thank you for your interest! Our pet care specialists will contact you within 24 hours to provide personalized product recommendations.');
            });
            
            // Highlight current page in navigation
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('nav a');
            
            navLinks.forEach(link => {
                const linkPage = link.getAttribute('href');
                if (linkPage === currentPage) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
        
        // Cart functions
        function addToCart(id, name, price, image) {
            // Check if item already exists in cart
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    image: image,
                    quantity: 1
                });
            }
            
            updateCartCount();
            updateCartDisplay();
        }
        
        function updateCartCount() {
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = totalItems;
        }
        
        function updateCartDisplay() {
            // Clear cart items
            cartItems.innerHTML = '';
            
            if (cart.length === 0) {
                emptyCart.style.display = 'block';
                cartTotal.style.display = 'none';
                cartActions.style.display = 'none';
                return;
            }
            
            emptyCart.style.display = 'none';
            cartTotal.style.display = 'flex';
            cartActions.style.display = 'flex';
            
            let total = 0;
            
            // Add each cart item
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <div class="cart-item-image" style="background-image: url('${item.image}')"></div>
                    <div class="cart-item-info">
                        <div class="cart-item-title">${item.name}</div>
                        <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                    </div>
                    <div class="cart-item-actions">
                        <button class="quantity-btn decrease" data-id="${item.id}">-</button>
                        <span class="quantity">${item.quantity}</span>
                        <button class="quantity-btn increase" data-id="${item.id}">+</button>
                        <button class="remove-item" data-id="${item.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
                
                cartItems.appendChild(cartItem);
            });
            
            // Update total
            cartTotalPrice.textContent = `$${total.toFixed(2)}`;
            
            // Add event listeners to cart buttons
            document.querySelectorAll('.decrease').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    decreaseQuantity(id);
                });
            });
            
            document.querySelectorAll('.increase').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    increaseQuantity(id);
                });
            });
            
            document.querySelectorAll('.remove-item').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    removeFromCart(id);
                });
            });
            
            // Add event listeners to cart action buttons
            document.querySelector('.cart-btn.checkout').addEventListener('click', function() {
                alert('Thank you for your order! This is a demo website. In a real implementation, this would redirect to a checkout page.');
                cart = [];
                updateCartCount();
                updateCartDisplay();
                cartModal.classList.remove('active');
            });
            
            document.querySelector('.cart-btn.continue').addEventListener('click', function() {
                cartModal.classList.remove('active');
            });
        }
        
        function increaseQuantity(id) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.quantity += 1;
                updateCartCount();
                updateCartDisplay();
            }
        }
        
        function decreaseQuantity(id) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.quantity -= 1;
                
                if (item.quantity === 0) {
                    removeFromCart(id);
                } else {
                    updateCartCount();
                    updateCartDisplay();
                }
            }
        }
        
        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            updateCartCount();
            updateCartDisplay();
        }
        
        // Featured products slider
        function initializeSlider() {
            const sliderContainer = document.getElementById('sliderContainer');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            
            // Get featured products (first 4 products)
            const featuredProducts = Array.from(document.querySelectorAll('.product-card')).slice(0, 4);
            
            // Clone products for infinite scroll effect
            featuredProducts.forEach(product => {
                const clone = product.cloneNode(true);
                sliderContainer.appendChild(clone);
            });
            
            let currentPosition = 0;
            const cardWidth = 280 + 30; // card width + gap
            const maxPosition = -(cardWidth * (featuredProducts.length - 1));
            
            nextBtn.addEventListener('click', () => {
                if (currentPosition > maxPosition) {
                    currentPosition -= cardWidth;
                    sliderContainer.style.transform = `translateX(${currentPosition}px)`;
                }
            });
            
            prevBtn.addEventListener('click', () => {
                if (currentPosition < 0) {
                    currentPosition += cardWidth;
                    sliderContainer.style.transform = `translateX(${currentPosition}px)`;
                }
            });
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
    </script>
</body>
</html>