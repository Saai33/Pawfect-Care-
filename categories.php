<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Categories - Pawfect Care</title>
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
            background: linear-gradient(rgba(255, 214, 185, 0.8), rgba(255, 182, 193, 0.7)), url('https://images.unsplash.com/photo-1548199973-03cce0bbc87b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80');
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

        /* ====== CATEGORIES SECTION ====== */
        .categories {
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

        .category-filters {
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
        }

        .filter-btn:hover, .filter-btn.active {
            background-color: var(--pink);
            color: var(--white);
            border-color: var(--pink);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .category-card {
            background-color: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px var(--shadow);
            transition: transform 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-10px);
        }

        .category-image {
            height: 250px;
            width: 100%;
            background-size: cover;
            background-position: center;
        }

        .category-content {
            padding: 30px;
        }

        .category-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .category-icon {
            font-size: 2.5rem;
            color: var(--pink);
            margin-right: 15px;
            width: 60px;
            height: 60px;
            background-color: var(--peach);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .category-header h3 {
            color: var(--brown);
            font-size: 1.8rem;
        }

        .category-content p {
            color: var(--light-brown);
            margin-bottom: 20px;
        }

        .category-features {
            list-style: none;
            margin-top: 20px;
        }

        .category-features li {
            padding: 8px 0;
            color: var(--light-brown);
            border-bottom: 1px dashed var(--peach);
        }

        .category-features li:last-child {
            border-bottom: none;
        }

        .category-features li i {
            color: var(--pink);
            margin-right: 10px;
        }

        .category-button {
            display: inline-block;
            background-color: var(--pink);
            color: var(--white);
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .category-button:hover {
            background-color: var(--rose-gold);
        }

        /* ====== BREED SHOWCASE ====== */
        .breed-showcase {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .breed-showcase-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .breeds-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .breed-card {
            background-color: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px var(--shadow);
            transition: all 0.3s ease;
        }

        .breed-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px var(--shadow);
        }

        .breed-image {
            height: 180px;
            width: 100%;
            background-size: cover;
            background-position: center;
        }

        .breed-info {
            padding: 20px;
            text-align: center;
        }

        .breed-info h4 {
            color: var(--brown);
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .breed-info p {
            color: var(--light-brown);
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .breed-tags {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .breed-tag {
            background-color: var(--peach);
            color: var(--brown);
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* ====== PET CARE TIPS ====== */
        .pet-care-tips {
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
        }

        .tip-card:hover {
            transform: translateY(-5px);
        }

        .tip-icon {
            font-size: 2.5rem;
            color: var(--pink);
            margin-bottom: 20px;
            height: 70px;
            width: 70px;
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
            text-align: center;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .tip-card p {
            color: var(--light-brown);
            text-align: center;
        }

        /* ====== CTA SECTION ====== */
        .cta-section {
            padding: 60px 20px;
            background: linear-gradient(rgba(139, 115, 85, 0.9), rgba(139, 115, 85, 0.9)), url('https://images.unsplash.com/photo-1544568100-847a948585b9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80');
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
            
            .categories-grid, .breeds-grid, .tips-grid {
                grid-template-columns: 1fr;
            }
            
            .mascot-container {
                width: 80px;
                height: 80px;
                bottom: 10px;
                right: 10px;
            }
            
            .category-filters {
                flex-direction: column;
                align-items: center;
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
                        <li><a href="categories.php" class="active"><i class="fas fa-th-large"></i> Categories</a></li>
                        <li><a href="pet-care-services.php"><i class="fas fa-heart"></i> Pet Care</a></li>
                        <li><a href="pet-shop.php"><i class="fas fa-shopping-cart"></i> Shop</a></li>
                        <li><a href="adoption.php"><i class="fas fa-dog"></i> Adoption</a></li>
                        <li><a href="blog.php"><i class="fas fa-blog"></i> Blog</a></li>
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
            <div class="mascot-talk" id="mascotTalk">Dogs, cats, and birds - we love them all!</div>
        </div>
        
        <!-- Page Hero -->
        <section class="page-hero">
            <div class="page-hero-content">
                <h1>Pet Categories</h1>
                <p>Discover specialized care and information for different types of pets. Each category has unique needs, and we're here to help you provide the best care for your furry, feathery, or scaly friend.</p>
            </div>
        </section>
        
        <!-- Main Categories Section -->
        <section class="categories">
            <h2 class="section-title">Explore Our Pet Categories</h2>
            <p class="section-subtitle">Click on a category to learn more about specific care requirements, recommended products, and services tailored for each type of pet.</p>
            
            <!-- Category Filters -->
            <div class="category-filters">
                <button class="filter-btn active" data-filter="all">All Pets</button>
                <button class="filter-btn" data-filter="dogs">Dogs</button>
                <button class="filter-btn" data-filter="cats">Cats</button>
                <button class="filter-btn" data-filter="birds">Birds</button>
                <button class="filter-btn" data-filter="small">Small Pets</button>
            </div>
            
            <!-- Categories Grid -->
            <div class="categories-grid">
                <!-- Dogs Category -->
                <div class="category-card" data-category="dogs">
                    <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=962&q=80');"></div>
                    <div class="category-content">
                        <div class="category-header">
                            <div class="category-icon">
                                <i class="fas fa-dog"></i>
                            </div>
                            <h3>Dogs</h3>
                        </div>
                        <p>Man's best friend deserves the best care! Dogs come in all shapes and sizes, each with unique needs. From energetic puppies to senior dogs, we provide comprehensive care for all breeds.</p>
                        
                        <ul class="category-features">
                            <li><i class="fas fa-check"></i> Breed-specific grooming</li>
                            <li><i class="fas fa-check"></i> Obedience and agility training</li>
                            <li><i class="fas fa-check"></i> Specialized veterinary care</li>
                            <li><i class="fas fa-check"></i> Nutritional guidance for all life stages</li>
                            <li><i class="fas fa-check"></i> Behavioral counseling</li>
                        </ul>
                        
                        <button class="category-button">Explore Dog Care</button>
                    </div>
                </div>
                
                <!-- Cats Category -->
                <div class="category-card" data-category="cats">
                    <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1513360371669-4adf3dd7dff8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                    <div class="category-content">
                        <div class="category-header">
                            <div class="category-icon">
                                <i class="fas fa-cat"></i>
                            </div>
                            <h3>Cats</h3>
                        </div>
                        <p>Independent yet affectionate, cats have unique care requirements. From playful kittens to dignified seniors, we provide specialized feline care that respects their distinct personalities.</p>
                        
                        <ul class="category-features">
                            <li><i class="fas fa-check"></i> Gentle feline grooming</li>
                            <li><i class="fas fa-check"></i> Litter training and behavior</li>
                            <li><i class="fas fa-check"></i> Cat-specific veterinary services</li>
                            <li><i class="fas fa-check"></i> Indoor cat enrichment activities</li>
                            <li><i class="fas fa-check"></i> Senior cat care programs</li>
                        </ul>
                        
                        <button class="category-button">Explore Cat Care</button>
                    </div>
                </div>
                
                <!-- Birds Category -->
                <div class="category-card" data-category="birds">
                    <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1551085254-e96b210db58a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1130&q=80');"></div>
                    <div class="category-content">
                        <div class="category-header">
                            <div class="category-icon">
                                <i class="fas fa-dove"></i>
                            </div>
                            <h3>Birds</h3>
                        </div>
                        <p>Colorful, intelligent, and vocal, birds require specialized care. From small finches to large parrots, we provide avian expertise to keep your feathered friends healthy and happy.</p>
                        
                        <ul class="category-features">
                            <li><i class="fas fa-check"></i> Avian veterinary specialists</li>
                            <li><i class="fas fa-check"></i> Wing clipping and beak care</li>
                            <li><i class="fas fa-check"></i> Nutritional counseling for birds</li>
                            <li><i class="fas fa-check"></i> Cage setup and enrichment</li>
                            <li><i class="fas fa-check"></i> Behavioral training for parrots</li>
                        </ul>
                        
                        <button class="category-button">Explore Bird Care</button>
                    </div>
                </div>
                
                <!-- Small Pets Category -->
                <div class="category-card" data-category="small">
                    <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1551020327-0309f5c10c73?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80');"></div>
                    <div class="category-content">
                        <div class="category-header">
                            <div class="category-icon">
                                <i class="fas fa-paw"></i>
                            </div>
                            <h3>Small Pets</h3>
                        </div>
                        <p>Rabbits, guinea pigs, hamsters, and other small pets may be tiny, but they have big care requirements. We provide specialized services for these adorable small companions.</p>
                        
                        <ul class="category-features">
                            <li><i class="fas fa-check"></i> Specialized small animal veterinary care</li>
                            <li><i class="fas fa-check"></i> Habitat setup and maintenance</li>
                            <li><i class="fas fa-check"></i> Diet planning for herbivores</li>
                            <li><i class="fas fa-check"></i> Nail trimming and grooming</li>
                            <li><i class="fas fa-check"></i> Socialization and handling</li>
                        </ul>
                        
                        <button class="category-button">Explore Small Pet Care</button>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Breed Showcase -->
        <section class="breed-showcase">
            <div class="breed-showcase-container">
                <h2 class="section-title">Popular Breeds</h2>
                <p class="section-subtitle">Discover some of the most popular pet breeds and learn about their unique characteristics.</p>
                
                <div class="breeds-grid">
                    <!-- Breed 1 -->
                    <div class="breed-card">
                        <div class="breed-image" style="background-image: url('https://images.unsplash.com/photo-1568572933382-74d440642117?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80');"></div>
                        <div class="breed-info">
                            <h4>Golden Retriever</h4>
                            <p>Friendly, intelligent, and devoted. Great family dogs known for their gentle temperament.</p>
                            <div class="breed-tags">
                                <span class="breed-tag">Family-friendly</span>
                                <span class="breed-tag">Active</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Breed 2 -->
                    <div class="breed-card">
                        <div class="breed-image" style="background-image: url('https://images.unsplash.com/photo-1514888286974-6d03bde4ba42?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80');"></div>
                        <div class="breed-info">
                            <h4>Persian Cat</h4>
                            <p>Sweet, gentle, and quiet. Known for their long, luxurious coats and calm personalities.</p>
                            <div class="breed-tags">
                                <span class="breed-tag">Calm</span>
                                <span class="breed-tag">Indoor</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Breed 3 -->
                    <div class="breed-card">
                        <div class="breed-image" style="background-image: url('https://images.unsplash.com/photo-1552728089-57bdde30beb3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=725&q=80');"></div>
                        <div class="breed-info">
                            <h4>Parakeet</h4>
                            <p>Intelligent, social, and colorful. Easy to train and great for first-time bird owners.</p>
                            <div class="breed-tags">
                                <span class="breed-tag">Social</span>
                                <span class="breed-tag">Colorful</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Breed 4 -->
                    <div class="breed-card">
                        <div class="breed-image" style="background-image: url('https://images.unsplash.com/photo-1556838803-cc94986cb631?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80');"></div>
                        <div class="breed-info">
                            <h4>Rabbit</h4>
                            <p>Gentle, social, and intelligent. Require spacious habitats and a diet rich in hay.</p>
                            <div class="breed-tags">
                                <span class="breed-tag">Gentle</span>
                                <span class="breed-tag">Social</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Pet Care Tips -->
        <section class="pet-care-tips">
            <h2 class="section-title">Essential Care Tips by Category</h2>
            <p class="section-subtitle">Key considerations for keeping your pets healthy and happy, based on their category.</p>
            
            <div class="tips-grid">
                <!-- Tip 1 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-dog"></i>
                    </div>
                    <h3>Dogs Need Exercise</h3>
                    <p>Most dogs require daily exercise - walks, playtime, or running - to maintain physical health and prevent behavioral issues.</p>
                </div>
                
                <!-- Tip 2 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-cat"></i>
                    </div>
                    <h3>Cats Need Vertical Space</h3>
                    <p>Cats feel secure when they have high perches. Provide cat trees or shelves for climbing and observing their territory.</p>
                </div>
                
                <!-- Tip 3 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-dove"></i>
                    </div>
                    <h3>Birds Need Mental Stimulation</h3>
                    <p>Birds are highly intelligent and need toys, puzzles, and interaction to prevent boredom and behavioral problems.</p>
                </div>
                
                <!-- Tip 4 -->
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="fas fa-carrot"></i>
                    </div>
                    <h3>Small Pets Need Proper Diet</h3>
                    <p>Rabbits and guinea pigs require a diet high in hay and fresh vegetables, with limited pellets to prevent digestive issues.</p>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Need Specialized Care for Your Pet?</h2>
                <p>Our experts are trained in species-specific care. Contact us to create a customized care plan for your pet based on their category, breed, age, and individual needs.</p>
                <a href="contact.php" class="cta-button">Get Personalized Advice</a>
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
        
        // Random mascot messages for categories page
        function getRandomMascotMessage() {
            const messages = [
                "Dogs, cats, and birds - we love them all!",
                "Each pet has unique needs!",
                "Golden Retrievers are so friendly!",
                "Cats love vertical spaces!",
                "Birds need mental stimulation!",
                "Small pets have big personalities!",
                "What's your favorite pet?",
                "All pets deserve great care!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Category filtering functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const categoryCards = document.querySelectorAll('.category-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Show/hide cards based on filter
                    categoryCards.forEach(card => {
                        if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
            
            // Add click event to category buttons
            const categoryButtons = document.querySelectorAll('.category-button');
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const categoryCard = this.closest('.category-card');
                    const categoryName = categoryCard.querySelector('h3').textContent;
                    alert(`You selected ${categoryName} care! In a real implementation, this would navigate to a detailed page about ${categoryName} care.`);
                });
            });
            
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