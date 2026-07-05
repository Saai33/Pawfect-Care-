<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Care Blog & Tips - Pawfect Care</title>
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
            background: linear-gradient(rgba(255, 214, 185, 0.8), rgba(255, 182, 193, 0.7)), url('https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');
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

        /* ====== BLOG SECTION ====== */
        .blog {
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

        .blog-filters {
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

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .blog-card {
            background-color: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px var(--shadow);
            transition: transform 0.3s ease;
        }

        .blog-card:hover {
            transform: translateY(-10px);
        }

        .blog-image {
            height: 220px;
            width: 100%;
            background-size: cover;
            background-position: center;
            background-color: var(--peach);
        }

        .blog-content {
            padding: 25px;
        }

        .blog-category {
            color: var(--pink);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
        }

        .blog-title {
            color: var(--brown);
            font-size: 1.5rem;
            margin-bottom: 15px;
            line-height: 1.4;
            height: 70px;
            overflow: hidden;
        }

        .blog-excerpt {
            color: var(--light-brown);
            margin-bottom: 20px;
            font-size: 0.95rem;
            height: 90px;
            overflow: hidden;
        }

        .blog-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--peach);
        }

        .blog-date {
            color: var(--light-brown);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .blog-read-time {
            color: var(--light-brown);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .blog-btn {
            display: inline-block;
            background-color: var(--pink);
            color: var(--white);
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            width: 100%;
            text-align: center;
        }

        .blog-btn:hover {
            background-color: var(--rose-gold);
        }

        /* ====== FEATURED ARTICLE ====== */
        .featured-article {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .featured-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .featured-card {
            background-color: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px var(--shadow);
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .featured-image {
            height: 100%;
            min-height: 350px;
            background-size: cover;
            background-position: center;
        }

        .featured-content {
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .featured-badge {
            display: inline-block;
            background-color: var(--pink);
            color: var(--white);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .featured-title {
            color: var(--brown);
            font-size: 2rem;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .featured-excerpt {
            color: var(--light-brown);
            margin-bottom: 25px;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .featured-btn {
            display: inline-block;
            background-color: var(--pink);
            color: var(--white);
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            align-self: flex-start;
            border: none;
            cursor: pointer;
        }

        .featured-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
        }

        /* ====== TIPS SECTION ====== */
        .tips {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .tip-card {
            background-color: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 20px var(--shadow);
            transition: transform 0.3s ease;
            text-align: center;
        }

        .tip-card:hover {
            transform: translateY(-10px);
        }

        .tip-icon {
            font-size: 3rem;
            color: var(--pink);
            margin-bottom: 20px;
            height: 80px;
            width: 80px;
            background-color: var(--peach);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
        }

        .tip-card h3 {
            color: var(--brown);
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .tip-card p {
            color: var(--light-brown);
        }

        /* ====== NEWSLETTER ====== */
        .newsletter {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .newsletter-container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .newsletter-form {
            background-color: var(--white);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 20px var(--shadow);
            margin-top: 30px;
        }

        .newsletter-form h3 {
            color: var(--brown);
            margin-bottom: 20px;
            font-size: 1.8rem;
        }

        .newsletter-form p {
            color: var(--light-brown);
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-input {
            flex: 1;
            padding: 15px;
            border: 2px solid var(--peach);
            border-radius: 10px;
            font-size: 1rem;
            color: var(--light-brown);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--pink);
        }

        .form-submit {
            background-color: var(--pink);
            color: var(--white);
            padding: 15px 30px;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-submit:hover {
            background-color: var(--rose-gold);
        }

        .form-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 20px;
        }

        .form-checkbox input {
            margin-top: 5px;
        }

        .form-checkbox label {
            color: var(--light-brown);
            font-size: 0.9rem;
            text-align: left;
        }

        .form-checkbox label a {
            color: var(--pink);
            text-decoration: none;
        }

        .form-checkbox label a:hover {
            text-decoration: underline;
        }

        /* ====== PAGINATION ====== */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 50px;
        }

        .page-btn {
            background-color: var(--white);
            border: 2px solid var(--peach);
            color: var(--brown);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .page-btn:hover, .page-btn.active {
            background-color: var(--pink);
            color: var(--white);
            border-color: var(--pink);
        }

        .page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* ====== CTA SECTION ====== */
        .cta-section {
            padding: 60px 20px;
            background: linear-gradient(rgba(139, 115, 85, 0.9), rgba(139, 115, 85, 0.9)), url('https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');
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

        /* ====== ARTICLE MODAL ====== */
        .article-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1001;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .article-modal.active {
            display: flex;
        }

        .article-modal-content {
            background-color: var(--white);
            border-radius: 20px;
            max-width: 800px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .article-modal-header {
            padding: 30px 30px 20px;
            border-bottom: 2px solid var(--peach);
        }

        .article-modal-category {
            color: var(--pink);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
        }

        .article-modal-title {
            color: var(--brown);
            font-size: 2rem;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .article-modal-meta {
            display: flex;
            gap: 20px;
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        .article-modal-body {
            padding: 30px;
        }

        .article-modal-image {
            width: 100%;
            height: 300px;
            border-radius: 15px;
            background-size: cover;
            background-position: center;
            margin-bottom: 25px;
        }

        .article-modal-content h3 {
            color: var(--brown);
            margin: 25px 0 15px;
            font-size: 1.5rem;
        }

        .article-modal-content p {
            color: var(--light-brown);
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .article-modal-content ul, .article-modal-content ol {
            color: var(--light-brown);
            margin-bottom: 15px;
            padding-left: 20px;
        }

        .article-modal-content li {
            margin-bottom: 10px;
        }

        .article-modal-footer {
            padding: 20px 30px;
            border-top: 2px solid var(--peach);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .close-article-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--brown);
            cursor: pointer;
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
            
            .blog-filters {
                flex-direction: column;
                align-items: center;
            }
            
            .blog-grid, .tips-grid {
                grid-template-columns: 1fr;
            }
            
            .featured-card {
                grid-template-columns: 1fr;
            }
            
            .featured-image {
                min-height: 250px;
            }
            
            .form-group {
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
                        <li><a href="pet-care-services.php"><i class="fas fa-heart"></i> Pet Care</a></li>
                        <li><a href="pet-shop.php"><i class="fas fa-shopping-cart"></i> Shop</a></li>
                        <li><a href="adoption.php"><i class="fas fa-dog"></i> Adoption</a></li>
                        <li><a href="blog.php" class="active"><i class="fas fa-blog"></i> Blog</a></li>
                        <li><a href="about.php"><i class="fas fa-users"></i> About</a></li>
                        <li><a href="contact.php"><i class="fas fa-address-book"></i> Contact</a></li>
                        <li><a href="profile.php" class="profile-btn"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    </ul>
                </nav>
            </div>
        </header>
        
        <!-- Interactive Mascot -->
        <div class="mascot-container">
            <div class="mascot" id="mascot">
                <div class="mascot-mouth"></div>
            </div>
            <div class="mascot-talk" id="mascotTalk">Check out our latest pet care tips!</div>
        </div>
        
        <!-- Page Hero -->
        <section class="page-hero">
            <div class="page-hero-content">
                <h1>Pet Care Blog & Tips</h1>
                <p>Expert advice, helpful tips, and insightful articles to help you provide the best care for your furry, feathery, and scaly friends.</p>
            </div>
        </section>
        
        <!-- Blog Section -->
        <section class="blog">
            <h2 class="section-title">Latest Articles</h2>
            <p class="section-subtitle">Stay informed with our latest pet care articles written by veterinarians and pet care experts.</p>
            
            <!-- Blog Filters -->
            <div class="blog-filters">
                <button class="filter-btn active" data-filter="all">All Topics</button>
                <button class="filter-btn" data-filter="health"><i class="fas fa-heartbeat"></i> Health</button>
                <button class="filter-btn" data-filter="nutrition"><i class="fas fa-utensils"></i> Nutrition</button>
                <button class="filter-btn" data-filter="training"><i class="fas fa-graduation-cap"></i> Training</button>
                <button class="filter-btn" data-filter="grooming"><i class="fas fa-spa"></i> Grooming</button>
                <button class="filter-btn" data-filter="behavior"><i class="fas fa-brain"></i> Behavior</button>
            </div>
            
            <!-- Blog Grid -->
            <div class="blog-grid">
                <!-- Article 1 -->
                <div class="blog-card" data-category="health">
                    <div class="blog-image" style="background-image: url('https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=764&q=80');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Health</span>
                        <h3 class="blog-title">Essential Vaccinations Every Pet Needs</h3>
                        <p class="blog-excerpt">Learn about core vaccinations for dogs and cats, recommended schedules, and why they're crucial for your pet's long-term health and wellbeing.</p>
                        
                        <div class="blog-meta">
                            <div class="blog-date">
                                <i class="far fa-calendar"></i> Oct 15, 2023
                            </div>
                            <div class="blog-read-time">
                                <i class="far fa-clock"></i> 5 min read
                            </div>
                        </div>
                        
                        <button class="blog-btn" data-article="vaccinations">Read Article</button>
                    </div>
                </div>
                
                <!-- Article 2 -->
                <div class="blog-card" data-category="nutrition">
                    <div class="blog-image" style="background-image: url('https://images.unsplash.com/photo-1596273315327-5f059f3f0f8d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Nutrition</span>
                        <h3 class="blog-title">Choosing the Right Food for Your Pet's Life Stage</h3>
                        <p class="blog-excerpt">From puppy/kitten formulas to senior diets, understand how nutritional needs change throughout your pet's life and how to choose the best food.</p>
                        
                        <div class="blog-meta">
                            <div class="blog-date">
                                <i class="far fa-calendar"></i> Oct 8, 2023
                            </div>
                            <div class="blog-read-time">
                                <i class="far fa-clock"></i> 7 min read
                            </div>
                        </div>
                        
                        <button class="blog-btn" data-article="nutrition">Read Article</button>
                    </div>
                </div>
                
                <!-- Article 3 -->
                <div class="blog-card" data-category="training">
                    <div class="blog-image" style="background-image: url('https://images.unsplash.com/photo-1554232456-8727aae0cfa4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Training</span>
                        <h3 class="blog-title">Positive Reinforcement Training Techniques</h3>
                        <p class="blog-excerpt">Discover effective positive reinforcement methods to teach your pet commands, discourage unwanted behaviors, and strengthen your bond.</p>
                        
                        <div class="blog-meta">
                            <div class="blog-date">
                                <i class="far fa-calendar"></i> Oct 1, 2023
                            </div>
                            <div class="blog-read-time">
                                <i class="far fa-clock"></i> 6 min read
                            </div>
                        </div>
                        
                        <button class="blog-btn" data-article="training">Read Article</button>
                    </div>
                </div>
                
                <!-- Article 4 -->
                <div class="blog-card" data-category="grooming">
                    <div class="blog-image" style="background-image: url('https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Grooming</span>
                        <h3 class="blog-title">At-Home Grooming Tips Between Professional Sessions</h3>
                        <p class="blog-excerpt">Learn how to maintain your pet's coat, nails, ears, and teeth at home to keep them comfortable and healthy between grooming appointments.</p>
                        
                        <div class="blog-meta">
                            <div class="blog-date">
                                <i class="far fa-calendar"></i> Sep 24, 2023
                            </div>
                            <div class="blog-read-time">
                                <i class="far fa-clock"></i> 8 min read
                            </div>
                        </div>
                        
                        <button class="blog-btn" data-article="grooming">Read Article</button>
                    </div>
                </div>
                
                <!-- Article 5 -->
                <div class="blog-card" data-category="behavior">
                    <div class="blog-image" style="background-image: url('https://images.unsplash.com/photo-1543466835-00a7907e9de1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Behavior</span>
                        <h3 class="blog-title">Understanding Separation Anxiety in Pets</h3>
                        <p class="blog-excerpt">Learn to recognize signs of separation anxiety, understand its causes, and discover strategies to help your pet feel more secure when alone.</p>
                        
                        <div class="blog-meta">
                            <div class="blog-date">
                                <i class="far fa-calendar"></i> Sep 17, 2023
                            </div>
                            <div class="blog-read-time">
                                <i class="far fa-clock"></i> 9 min read
                            </div>
                        </div>
                        
                        <button class="blog-btn" data-article="anxiety">Read Article</button>
                    </div>
                </div>
                
                <!-- Article 6 -->
                <div class="blog-card" data-category="health">
                    <div class="blog-image" style="background-image: url('https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80');"></div>
                    <div class="blog-content">
                        <span class="blog-category">Health</span>
                        <h3 class="blog-title">Flea & Tick Prevention: A Complete Guide</h3>
                        <p class="blog-excerpt">Everything you need to know about protecting your pet from fleas, ticks, and the diseases they carry, including prevention methods and treatment options.</p>
                        
                        <div class="blog-meta">
                            <div class="blog-date">
                                <i class="far fa-calendar"></i> Sep 10, 2023
                            </div>
                            <div class="blog-read-time">
                                <i class="far fa-clock"></i> 6 min read
                            </div>
                        </div>
                        
                        <button class="blog-btn" data-article="fleas">Read Article</button>
                    </div>
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="pagination">
                <button class="page-btn disabled">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="page-btn active">1</button>
                <button class="page-btn">2</button>
                <button class="page-btn">3</button>
                <button class="page-btn">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </section>
        
        <!-- Featured Article -->
        <section class="featured-article">
            <div class="featured-container">
                <h2 class="section-title">Featured Article</h2>
                <p class="section-subtitle">Our most popular and comprehensive guide to pet care essentials.</p>
                
                <div class="featured-card">
                    <div class="featured-image" style="background-image: url('https://images.unsplash.com/photo-1568572933382-74d440642117?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80');"></div>
                    <div class="featured-content">
                        <span class="featured-badge">Featured</span>
                        <h2 class="featured-title">The Complete Guide to First-Year Puppy Care</h2>
                        <p class="featured-excerpt">From bringing your puppy home to their first birthday, this comprehensive guide covers everything you need to know about vaccinations, training, socialization, nutrition, and health care during your puppy's critical first year.</p>
                        <button class="featured-btn" data-article="puppy-care">Read Full Guide</button>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Tips Section -->
        <section class="tips">
            <h2 class="section-title">Quick Pet Care Tips</h2>
            <p class="section-subtitle">Simple, actionable tips to improve your pet's health and happiness.</p>
            
            <div class="tips-grid">
                <!-- Tip 1 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-tooth"></i>
                    </div>
                    <h3>Dental Health</h3>
                    <p>Brush your pet's teeth regularly with pet-safe toothpaste to prevent dental disease and bad breath.</p>
                </div>
                
                <!-- Tip 2 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-weight"></i>
                    </div>
                    <h3>Weight Management</h3>
                    <p>Monitor your pet's weight and adjust food portions accordingly to prevent obesity-related health issues.</p>
                </div>
                
                <!-- Tip 3 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-water"></i>
                    </div>
                    <h3>Hydration</h3>
                    <p>Ensure fresh water is always available. Consider a pet fountain to encourage drinking, especially for cats.</p>
                </div>
                
                <!-- Tip 4 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3>Mental Stimulation</h3>
                    <p>Provide puzzle toys and training sessions to keep your pet mentally engaged and prevent boredom.</p>
                </div>
                
                <!-- Tip 5 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-paw"></i>
                    </div>
                    <h3>Nail Care</h3>
                    <p>Trim your pet's nails regularly to prevent overgrowth, which can cause discomfort and affect their gait.</p>
                </div>
                
                <!-- Tip 6 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Safe Environment</h3>
                    <p>Pet-proof your home by removing toxic plants, securing chemicals, and covering electrical cords.</p>
                </div>
            </div>
        </section>
        
        <!-- Newsletter -->
        <section class="newsletter">
            <div class="newsletter-container">
                <h2 class="section-title">Stay Updated</h2>
                <p class="section-subtitle">Subscribe to our newsletter for the latest pet care tips, articles, and exclusive offers.</p>
                
                <div class="newsletter-form">
                    <h3>Pet Care Newsletter</h3>
                    <p>Join our community of pet lovers and receive monthly updates with expert advice and special promotions.</p>
                    
                    <form id="newsletterForm">
                        <div class="form-group">
                            <input type="text" class="form-input" placeholder="Your Name" required>
                            <input type="email" class="form-input" placeholder="Your Email" required>
                        </div>
                        
                        <div class="form-checkbox">
                            <input type="checkbox" id="newsletterTerms" required>
                            <label for="newsletterTerms">I agree to receive pet care tips, articles, and promotional emails from Pawfect Care. I can unsubscribe at any time.</label>
                        </div>
                        
                        <button type="submit" class="form-submit">Subscribe Now</button>
                    </form>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Have a Pet Care Question?</h2>
                <p>Our team of veterinary experts is ready to answer your questions and provide personalized advice for your pet's unique needs.</p>
                <a href="contact.php" class="cta-button">Ask Our Experts</a>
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
    
    <!-- Article Modal -->
    <div class="article-modal" id="articleModal">
        <div class="article-modal-content">
            <div class="article-modal-header">
                <span class="article-modal-category" id="modalCategory">Category</span>
                <h2 class="article-modal-title" id="modalTitle">Article Title</h2>
                <div class="article-modal-meta">
                    <span><i class="far fa-calendar"></i> <span id="modalDate">Date</span></span>
                    <span><i class="far fa-clock"></i> <span id="modalReadTime">Read Time</span></span>
                    <span><i class="far fa-user"></i> <span id="modalAuthor">Author</span></span>
                </div>
            </div>
            <div class="article-modal-body">
                <div class="article-modal-image" id="modalImage"></div>
                
                <div id="modalContent">
                    <!-- Article content will be inserted here -->
                </div>
            </div>
            <div class="article-modal-footer">
                <button class="blog-btn" id="shareArticle">Share This Article</button>
                <button class="close-article-modal" id="closeArticleModal">
                    <i class="fas fa-times"></i>
                </button>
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
        
        // Random mascot messages for blog page
        function getRandomMascotMessage() {
            const messages = [
                "Check out our latest pet care tips!",
                "New article on puppy training!",
                "Learn about pet nutrition!",
                "Dental health is important!",
                "Read our featured guide!",
                "Subscribe to our newsletter!",
                "We have grooming tips!",
                "Expert advice for pet parents!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Article data
        const articlesData = {
            vaccinations: {
                category: "Health",
                title: "Essential Vaccinations Every Pet Needs",
                date: "October 15, 2023",
                readTime: "5 min read",
                author: "Dr. Sarah Johnson, DVM",
                image: "https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=764&q=80",
                content: `
                    <p>Vaccinations are a crucial part of preventive healthcare for pets. They protect against serious diseases that can be costly to treat, cause long-term health issues, or even be fatal. Understanding which vaccines your pet needs and when they need them is essential for responsible pet ownership.</p>
                    
                    <h3>Core Vaccinations for Dogs</h3>
                    <p>Core vaccines are recommended for all dogs regardless of lifestyle or location:</p>
                    <ul>
                        <li><strong>Rabies:</strong> Required by law in most areas. Protects against the rabies virus, which is fatal and transmissible to humans.</li>
                        <li><strong>DHPP (Distemper, Hepatitis, Parainfluenza, Parvovirus):</strong> Protects against four serious diseases. Puppies need a series of shots, followed by boosters.</li>
                    </ul>
                    
                    <h3>Core Vaccinations for Cats</h3>
                    <p>Essential vaccines for all cats include:</p>
                    <ul>
                        <li><strong>Rabies:</strong> Important for indoor and outdoor cats, required by law in many areas.</li>
                        <li><strong>FVRCP (Feline Viral Rhinotracheitis, Calicivirus, Panleukopenia):</strong> Protects against upper respiratory infections and panleukopenia (feline distemper).</li>
                    </ul>
                    
                    <h3>Non-Core Vaccinations</h3>
                    <p>These are recommended based on your pet's lifestyle and risk factors:</p>
                    <ul>
                        <li><strong>Bordetella (Kennel Cough):</strong> Recommended for dogs who board, go to daycare, or visit dog parks.</li>
                        <li><strong>Leptospirosis:</strong> Important for dogs exposed to wildlife or standing water.</li>
                        <li><strong>Lyme Disease:</strong> Recommended in tick-endemic areas.</li>
                        <li><strong>Feline Leukemia (FeLV):</strong> Recommended for outdoor cats or cats exposed to FeLV-positive cats.</li>
                    </ul>
                    
                    <h3>Vaccination Schedule</h3>
                    <p>Puppies and kittens typically start their vaccination series at 6-8 weeks of age, with boosters every 3-4 weeks until 16 weeks old. Adult pets need regular boosters as recommended by your veterinarian, typically every 1-3 years depending on the vaccine and your pet's risk factors.</p>
                    
                    <h3>Talk to Your Veterinarian</h3>
                    <p>Your veterinarian is the best resource for determining the right vaccination protocol for your pet based on their age, health status, lifestyle, and local disease risks. Regular wellness exams provide the perfect opportunity to discuss and update your pet's vaccinations.</p>
                `
            },
            nutrition: {
                category: "Nutrition",
                title: "Choosing the Right Food for Your Pet's Life Stage",
                date: "October 8, 2023",
                readTime: "7 min read",
                author: "Dr. Michael Chen, Veterinary Nutritionist",
                image: "https://images.unsplash.com/photo-1596273315327-5f059f3f0f8d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80",
                content: `
                    <p>Proper nutrition is fundamental to your pet's health, longevity, and quality of life. Different life stages have different nutritional requirements, and feeding the appropriate diet can help prevent health issues and support optimal development and aging.</p>
                    
                    <h3>Puppy/Kitten Nutrition (Birth to 1 Year)</h3>
                    <p>Growing pets have higher energy and protein requirements:</p>
                    <ul>
                        <li><strong>Higher Calories:</strong> Puppies and kittens need about twice as many calories per pound as adult pets.</li>
                        <li><strong>Protein-Rich:</strong> Look for diets with at least 22% protein for puppies and 30% for kittens.</li>
                        <li><strong>DHA:</strong> Supports brain and eye development; found in mother's milk and quality puppy/kitten foods.</li>
                        <li><strong>Feeding Frequency:</strong> Feed 3-4 times daily for young puppies/kittens, reducing to 2-3 times as they grow.</li>
                    </ul>
                    
                    <h3>Adult Maintenance (1-7 Years)</h3>
                    <p>Once pets reach maturity, they need balanced maintenance diets:</p>
                    <ul>
                        <li><strong>Balanced Nutrients:</strong> Look for foods labeled "complete and balanced" for adult maintenance.</li>
                        <li><strong>Weight Management:</strong> Monitor body condition and adjust portions to prevent obesity.</li>
                        <li><strong>Life Stage Specific:</strong> Large breed dogs may need joint support; active pets may need higher protein.</li>
                    </ul>
                    
                    <h3>Senior Pets (7+ Years)</h3>
                    <p>As pets age, their nutritional needs change:</p>
                    <ul>
                        <li><strong>Lower Calories:</strong> Senior pets are often less active and need fewer calories to prevent weight gain.</li>
                        <li><strong>Joint Support:</strong> Look for foods with glucosamine, chondroitin, and omega-3 fatty acids.</li>
                        <li><strong>Easier Digestion:</strong> Senior pets may benefit from highly digestible proteins and fibers.</li>
                        <li><strong>Dental Health:</strong> Dental-formula foods or dental treats can help maintain oral health.</li>
                    </ul>
                    
                    <h3>Special Considerations</h3>
                    <p>Some pets have specific nutritional needs:</p>
                    <ul>
                        <li><strong>Pregnant/Nursing:</strong> Require high-calorie, nutrient-dense diets similar to puppy/kitten food.</li>
                        <li><strong>Health Conditions:</strong> Pets with kidney disease, diabetes, or allergies may need prescription diets.</li>
                        <li><strong>Activity Level:</strong> Working dogs or highly active pets need more calories and protein.</li>
                    </ul>
                    
                    <h3>Reading Pet Food Labels</h3>
                    <p>Learn to read and understand pet food labels:</p>
                    <ul>
                        <li><strong>AAFCO Statement:</strong> Ensures the food meets nutritional standards.</li>
                        <li><strong>Ingredient List:</strong> Ingredients are listed by weight; look for named protein sources first.</li>
                        <li><strong>Guaranteed Analysis:</strong> Shows minimum percentages of protein and fat, maximum percentages of fiber and moisture.</li>
                    </ul>
                    
                    <p>Always consult with your veterinarian before making significant changes to your pet's diet, especially if they have health conditions.</p>
                `
            },
            training: {
                category: "Training",
                title: "Positive Reinforcement Training Techniques",
                date: "October 1, 2023",
                readTime: "6 min read",
                author: "Jessica Williams, Certified Dog Trainer",
                image: "https://images.unsplash.com/photo-1554232456-8727aae0cfa4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80",
                content: `
                    <p>Positive reinforcement training is a scientifically-proven method that focuses on rewarding desired behaviors rather than punishing unwanted ones. This approach creates a stronger bond between you and your pet and makes training a positive experience for both of you.</p>
                    
                    <h3>What is Positive Reinforcement?</h3>
                    <p>Positive reinforcement involves adding something pleasant immediately after a desired behavior occurs, making that behavior more likely to happen again. This could be treats, praise, toys, or affection.</p>
                    
                    <h3>Basic Principles</h3>
                    <ul>
                        <li><strong>Timing is Crucial:</strong> Rewards must be given within seconds of the desired behavior.</li>
                        <li><strong>Consistency is Key:</strong> Everyone in the household should use the same commands and rewards.</li>
                        <li><strong>Start Simple:</strong> Begin with easy commands before progressing to more complex behaviors.</li>
                        <li><strong>Keep Sessions Short:</strong> 5-15 minute sessions are more effective than long, drawn-out ones.</li>
                    </ul>
                    
                    <h3>Essential Tools</h3>
                    <ul>
                        <li><strong>High-Value Treats:</strong> Small, soft treats that your pet loves.</li>
                        <li><strong>Clicker (Optional):</strong> A small device that makes a consistent sound to mark desired behaviors.</li>
                        <li><strong>Patience:</strong> Training takes time and repetition.</li>
                    </ul>
                    
                    <h3>Basic Commands to Start With</h3>
                    <p>Here are some fundamental commands to teach using positive reinforcement:</p>
                    <ul>
                        <li><strong>Sit:</strong> Hold a treat above your pet's nose and slowly move it backward over their head.</li>
                        <li><strong>Stay:</strong> Ask your pet to sit, then take a step back while saying "stay."</li>
                        <li><strong>Come:</strong> Use an enthusiastic tone and reward generously when your pet comes to you.</li>
                        <li><strong>Leave It:</strong> Place a treat on the floor and cover it with your hand until your pet stops trying to get it.</li>
                    </ul>
                    
                    <p>Remember that every pet learns at their own pace. Be patient, consistent, and always end training sessions on a positive note with a success that you can reward.</p>
                `
            },
            grooming: {
                category: "Grooming",
                title: "At-Home Grooming Tips Between Professional Sessions",
                date: "September 24, 2023",
                readTime: "8 min read",
                author: "Maria Rodriguez, Professional Groomer",
                image: "https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80",
                content: `
                    <p>Regular grooming between professional sessions is essential for your pet's health and comfort. These tips will help you maintain your pet's coat, nails, ears, and teeth at home.</p>
                    
                    <h3>Brushing and Coat Care</h3>
                    <p>Regular brushing removes dirt, prevents mats, and distributes natural oils:</p>
                    <ul>
                        <li><strong>Short-haired breeds:</strong> Brush once a week with a rubber brush or grooming mitt.</li>
                        <li><strong>Long-haired breeds:</strong> Brush daily with a slicker brush and comb to prevent mats.</li>
                        <li><strong>Double-coated breeds:</strong> Use an undercoat rake during shedding seasons.</li>
                        <li><strong>Always brush in the direction of hair growth and be gentle around sensitive areas.</strong></li>
                    </ul>
                    
                    <h3>Bathing Tips</h3>
                    <p>Most dogs need baths every 4-6 weeks, while cats typically groom themselves:</p>
                    <ul>
                        <li><strong>Use pet-specific shampoo:</strong> Human shampoo can irritate pet skin.</li>
                        <li><strong>Protect ears:</strong> Place cotton balls in ears to prevent water entry.</li>
                        <li><strong>Thorough rinsing:</strong> Residual shampoo can cause skin irritation.</li>
                        <li><strong>Drying:</strong> Use a towel or low-heat dryer, never high heat.</li>
                    </ul>
                    
                    <h3>Nail Trimming</h3>
                    <p>Trim nails every 3-4 weeks to prevent overgrowth:</p>
                    <ul>
                        <li><strong>Use proper clippers:</strong> Guillotine or scissor-style clippers for most pets.</li>
                        <li><strong>Avoid the quick:</strong> The pink area containing blood vessels and nerves.</li>
                        <li><strong>If you cut the quick:</strong> Apply styptic powder or cornstarch to stop bleeding.</li>
                        <li><strong>Alternative:</strong> Use a nail grinder if your pet is afraid of clippers.</li>
                    </ul>
                    
                    <h3>Dental Care</h3>
                    <p>Dental disease is common but preventable with regular care:</p>
                    <ul>
                        <li><strong>Tooth brushing:</strong> Use pet-specific toothpaste and brush several times weekly.</li>
                        <li><strong>Dental chews:</strong> Help reduce plaque and tartar buildup.</li>
                        <li><strong>Water additives:</strong> Can help reduce bacteria in the mouth.</li>
                        <li><strong>Regular checkups:</strong> Include dental exams in veterinary visits.</li>
                    </ul>
                    
                    <p>Always make grooming a positive experience with plenty of praise and treats. If your pet becomes overly stressed, take a break and try again later.</p>
                `
            },
            anxiety: {
                category: "Behavior",
                title: "Understanding Separation Anxiety in Pets",
                date: "September 17, 2023",
                readTime: "9 min read",
                author: "Dr. Robert Kim, Animal Behaviorist",
                image: "https://images.unsplash.com/photo-1543466835-00a7907e9de1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80",
                content: `
                    <p>Separation anxiety is a common behavioral issue where pets become distressed when left alone. Understanding and addressing this condition is crucial for your pet's wellbeing and your peace of mind.</p>
                    
                    <h3>Signs of Separation Anxiety</h3>
                    <p>Recognizing the symptoms is the first step to helping your pet:</p>
                    <ul>
                        <li><strong>Excessive vocalization:</strong> Barking, howling, or meowing when alone.</li>
                        <li><strong>Destructive behavior:</strong> Chewing, digging, or scratching at doors and windows.</li>
                        <li><strong>House soiling:</strong> Urinating or defecating indoors when otherwise house trained.</li>
                        <li><strong>Pacing:</strong> Repetitive walking in patterns when alone.</li>
                        <li><strong>Escape attempts:</strong> Trying to break out of crates or rooms.</li>
                        <li><strong>Drooling or panting:</strong> Excessive salivation or rapid breathing when left alone.</li>
                    </ul>
                    
                    <h3>Causes of Separation Anxiety</h3>
                    <p>Several factors can contribute to separation anxiety:</p>
                    <ul>
                        <li><strong>Change in routine:</strong> Sudden changes in schedule or family dynamics.</li>
                        <li><strong>Previous trauma:</strong> Pets from shelters or with unstable early lives.</li>
                        <li><strong>Over-attachment:</strong> Pets who haven't learned to be independent.</li>
                        <li><strong>Genetics:</strong> Some breeds are more prone to anxiety.</li>
                        <li><strong>Age-related changes:</strong> Cognitive decline in senior pets.</li>
                    </ul>
                    
                    <h3>Management Strategies</h3>
                    <p>These techniques can help reduce separation anxiety:</p>
                    <ul>
                        <li><strong>Desensitization:</strong> Gradually increase time apart, starting with just seconds.</li>
                        <li><strong>Create positive associations:</strong> Give special treats or toys only when leaving.</li>
                        <li><strong>Exercise before departure:</strong> A tired pet is less likely to be anxious.</li>
                        <li><strong>Calming aids:</strong> Pheromone diffusers, calming supplements, or anxiety wraps.</li>
                        <li><strong>Background noise:</strong> Leave on soft music or TV to mask outside sounds.</li>
                    </ul>
                    
                    <h3>When to Seek Professional Help</h3>
                    <p>Consult a veterinarian or certified behaviorist if:</p>
                    <ul>
                        <li>Your pet is causing injury to themselves.</li>
                        <li>Behavioral strategies aren't working after several weeks.</li>
                        <li>The anxiety is severe or worsening.</li>
                        <li>Your pet shows signs of depression or stops eating.</li>
                    </ul>
                    
                    <p>With patience and consistency, most pets with separation anxiety can learn to feel more secure when alone. Never punish anxious behaviors, as this will only increase your pet's distress.</p>
                `
            },
            fleas: {
                category: "Health",
                title: "Flea & Tick Prevention: A Complete Guide",
                date: "September 10, 2023",
                readTime: "6 min read",
                author: "Dr. Sarah Johnson, DVM",
                image: "https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80",
                content: `
                    <p>Fleas and ticks are more than just nuisances—they can transmit serious diseases to both pets and humans. A comprehensive prevention plan is essential for your pet's health and your family's wellbeing.</p>
                    
                    <h3>Understanding the Threat</h3>
                    <p>Fleas and ticks pose several risks:</p>
                    <ul>
                        <li><strong>Fleas:</strong> Can cause anemia, tapeworms, and flea allergy dermatitis.</li>
                        <li><strong>Ticks:</strong> Transmit Lyme disease, Ehrlichiosis, Anaplasmosis, and Rocky Mountain Spotted Fever.</li>
                        <li><strong>Year-round threat:</strong> In many areas, fleas and ticks are active throughout the year.</li>
                        <li><strong>Rapid reproduction:</strong> A single female flea can lay up to 50 eggs per day.</li>
                    </ul>
                    
                    <h3>Prevention Methods</h3>
                    <p>Several effective options are available:</p>
                    <ul>
                        <li><strong>Topical treatments:</strong> Applied monthly to the skin between shoulder blades.</li>
                        <li><strong>Oral medications:</strong> Monthly chewable tablets that kill fleas and ticks.</li>
                        <li><strong>Collars:</strong> Long-lasting protection (some last up to 8 months).</li>
                        <li><strong>Sprays and shampoos:</strong> Useful for immediate relief but short-term protection.</li>
                    </ul>
                    
                    <h3>Choosing the Right Product</h3>
                    <p>Consider these factors when selecting prevention:</p>
                    <ul>
                        <li><strong>Pet's age and weight:</strong> Products are formulated for specific life stages and sizes.</li>
                        <li><strong>Lifestyle:</strong> Outdoor pets may need more robust protection.</li>
                        <li><strong>Local risks:</strong> Prevalence of specific tick-borne diseases in your area.</li>
                        <li><strong>Multiple pets:</strong> Some products can't be used if pets groom each other.</li>
                        <li><strong>Other medications:</strong> Discuss with your vet to avoid interactions.</li>
                    </ul>
                    
                    <h3>Environmental Control</h3>
                    <p>Treating your home and yard is often necessary:</p>
                    <ul>
                        <li><strong>Vacuum regularly:</strong> Removes eggs and larvae from carpets and furniture.</li>
                        <li><strong>Wash bedding:</strong> Hot water kills fleas at all life stages.</li>
                        <li><strong>Yard maintenance:</strong> Keep grass trimmed and remove leaf litter.</li>
                        <li><strong>Professional treatment:</strong> Severe infestations may require exterminators.</li>
                    </ul>
                    
                    <h3>Regular Checks</h3>
                    <p>Even with prevention, regular inspections are important:</p>
                    <ul>
                        <li><strong>Check after outdoor activities:</strong> Especially in wooded or grassy areas.</li>
                        <li><strong>Common hiding spots:</strong> Ears, armpits, groin, and between toes.</li>
                        <li><strong>Proper tick removal:</strong> Use tweezers, grasp close to skin, pull straight out.</li>
                        <li><strong>Monitor for symptoms:</strong> Lethargy, lameness, or unusual behavior after tick exposure.</li>
                    </ul>
                    
                    <p>Always consult with your veterinarian to create a personalized flea and tick prevention plan for your pet based on their specific needs and local risks.</p>
                `
            },
            "puppy-care": {
                category: "Featured Guide",
                title: "The Complete Guide to First-Year Puppy Care",
                date: "September 1, 2023",
                readTime: "15 min read",
                author: "Pawfect Care Veterinary Team",
                image: "https://images.unsplash.com/photo-1568572933382-74d440642117?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80",
                content: `
                    <p>Bringing home a new puppy is an exciting time, but it also comes with great responsibility. Your puppy's first year is critical for their development and sets the foundation for a long, healthy, and happy life. This comprehensive guide covers everything you need to know.</p>
                    
                    <h3>Preparing for Your Puppy</h3>
                    <p>Before bringing your puppy home, make sure you're prepared:</p>
                    <ul>
                        <li><strong>Puppy-Proof Your Home:</strong> Remove hazards, secure electrical cords, and block off unsafe areas.</li>
                        <li><strong>Essential Supplies:</strong> Food and water bowls, collar and leash, ID tag, crate, bed, toys, grooming supplies.</li>
                        <li><strong>Choose a Veterinarian:</strong> Schedule a wellness exam within the first week.</li>
                        <li><strong>Puppy Food:</strong> Have the same food the breeder or shelter was feeding to ease transition.</li>
                    </ul>
                    
                    <h3>First Week Home</h3>
                    <p>The transition to your home can be overwhelming for a puppy:</p>
                    <ul>
                        <li><strong>Establish Routine:</strong> Consistent feeding, potty, and sleep schedules help puppies feel secure.</li>
                        <li><strong>Potty Training:</strong> Take your puppy out frequently (after eating, drinking, playing, waking) and reward successes.</li>
                        <li><strong>Crate Training:</strong> Make the crate a positive space with treats and comfort items.</li>
                        <li><strong>Socialization:</strong> Expose your puppy to different people, sounds, and surfaces in a positive way.</li>
                    </ul>
                    
                    <h3>Veterinary Care in the First Year</h3>
                    <p>Regular veterinary visits are essential:</p>
                    <ul>
                        <li><strong>Initial Exam:</strong> Comprehensive health check, deworming, and discussion of vaccination schedule.</li>
                        <li><strong>Vaccination Series:</strong> Typically at 8, 12, and 16 weeks, with boosters as needed.</li>
                        <li><strong>Spaying/Neutering:</strong> Usually recommended between 6-9 months, depending on breed and veterinarian advice.</li>
                        <li><strong>Microchipping:</strong> Permanent identification in case your puppy gets lost.</li>
                    </ul>
                    
                    <h3>Training and Socialization</h3>
                    <p>The first 16 weeks are the critical socialization period:</p>
                    <ul>
                        <li><strong>Basic Commands:</strong> Start with sit, stay, come, and leave it using positive reinforcement.</li>
                        <li><strong>Leash Training:</strong> Introduce the leash gradually with positive associations.</li>
                        <li><strong>Puppy Classes:</strong> Great for socialization and basic training in a controlled environment.</li>
                        <li><strong>Exposure:</strong> Safely introduce your puppy to different people, animals, environments, and experiences.</li>
                    </ul>
                    
                    <h3>Nutrition for Growing Puppies</h3>
                    <p>Puppies have specific nutritional needs:</p>
                    <ul>
                        <li><strong>Puppy Formula:</strong> Feed food specifically formulated for puppies or "all life stages."</li>
                        <li><strong>Large Breed Puppies:</strong> May need special formulas to support controlled growth and joint health.</li>
                        <li><strong>Feeding Schedule:</strong> 3-4 meals daily for young puppies, reducing to 2-3 meals by 6 months.</li>
                        <li><strong>Monitor Growth:</strong> Regular weigh-ins to ensure proper growth rate.</li>
                    </ul>
                    
                    <h3>Common First-Year Health Concerns</h3>
                    <p>Be aware of potential health issues:</p>
                    <ul>
                        <li><strong>Parasites:</strong> Regular deworming and flea/tick prevention as recommended by your vet.</li>
                        <li><strong>Teething:</strong> Provide appropriate chew toys; expect baby teeth to fall out around 4-6 months.</li>
                        <li><strong>Growth Plates:</strong> Avoid excessive jumping or strenuous exercise until growth plates close (around 1 year).</li>
                        <li><strong>Behavioral Issues:</strong> Address chewing, jumping, and barking with positive training methods.</li>
                    </ul>
                    
                    <p>Remember that every puppy is unique. Be patient, consistent, and loving, and don't hesitate to seek professional advice from your veterinarian or a certified trainer when needed. The first year with your puppy will be challenging at times, but it's also incredibly rewarding as you watch your furry friend grow into a well-adjusted adult dog.</p>
                `
            }
        };
        
        // Modal elements
        const articleModal = document.getElementById('articleModal');
        const closeArticleModal = document.getElementById('closeArticleModal');
        
        document.addEventListener('DOMContentLoaded', function() {
            // Filter articles
            const filterButtons = document.querySelectorAll('.filter-btn');
            const blogCards = document.querySelectorAll('.blog-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Show/hide cards based on filter
                    blogCards.forEach(card => {
                        const category = card.getAttribute('data-category');
                        
                        if (filterValue === 'all' || category === filterValue) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
            
            // Blog card button click events
            const blogButtons = document.querySelectorAll('.blog-btn');
            const featuredBtn = document.querySelector('.featured-btn');
            
            blogButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const articleId = this.getAttribute('data-article');
                    openArticleModal(articleId);
                });
            });
            
            if (featuredBtn) {
                featuredBtn.addEventListener('click', function() {
                    const articleId = this.getAttribute('data-article');
                    openArticleModal(articleId);
                });
            }
            
            // Pagination
            const pageButtons = document.querySelectorAll('.page-btn');
            pageButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.classList.contains('disabled')) return;
                    
                    // Remove active class from all buttons
                    pageButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button (if it's a number)
                    if (!this.querySelector('i')) {
                        this.classList.add('active');
                    }
                    
                    // In a real implementation, this would load the corresponding page
                    alert('In a real implementation, this would load page ' + this.textContent.trim());
                });
            });
            
            // Newsletter form submission
            document.getElementById('newsletterForm').addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you for subscribing to our newsletter! You\'ll receive our next edition soon.');
                this.reset();
            });
            
            // Modal close button
            closeArticleModal.addEventListener('click', () => {
                articleModal.classList.remove('active');
            });
            
            // Share article button
            document.getElementById('shareArticle').addEventListener('click', function() {
                alert('In a real implementation, this would open share options for the current article.');
            });
            
            // Close modal when clicking outside
            articleModal.addEventListener('click', (e) => {
                if (e.target === articleModal) {
                    articleModal.classList.remove('active');
                }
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
        
        function openArticleModal(articleId) {
            const article = articlesData[articleId];
            
            if (!article) {
                // Default article if specific one not found
                article = articlesData.vaccinations;
            }
            
            // Set modal content
            document.getElementById('modalCategory').textContent = article.category;
            document.getElementById('modalTitle').textContent = article.title;
            document.getElementById('modalDate').textContent = article.date;
            document.getElementById('modalReadTime').textContent = article.readTime;
            document.getElementById('modalAuthor').textContent = article.author;
            
            // Set image
            const modalImage = document.getElementById('modalImage');
            modalImage.style.backgroundImage = `url('${article.image}')`;
            
            // Set content
            document.getElementById('modalContent').innerHTML = article.content;
            
            // Show modal
            articleModal.classList.add('active');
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