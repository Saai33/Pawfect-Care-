<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Pawfect Care</title>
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
            background: linear-gradient(rgba(255, 214, 185, 0.8), rgba(255, 182, 193, 0.7)), url('https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80');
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

        /* ====== SERVICES SECTION ====== */
        .services {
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

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .service-card {
            background-color: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px var(--shadow);
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-icon {
            height: 80px;
            background-color: var(--peach);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--brown);
        }

        .service-content {
            padding: 30px;
        }

        .service-content h3 {
            color: var(--brown);
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .service-content p {
            color: var(--light-brown);
            margin-bottom: 20px;
        }

        .service-features {
            list-style: none;
            margin-top: 20px;
        }

        .service-features li {
            padding: 8px 0;
            color: var(--light-brown);
            border-bottom: 1px dashed var(--peach);
        }

        .service-features li:last-child {
            border-bottom: none;
        }

        .service-features li i {
            color: var(--pink);
            margin-right: 10px;
        }

        .service-button {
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

        .service-button:hover {
            background-color: var(--rose-gold);
        }

        /* ====== SERVICE CATEGORIES ====== */
        .service-categories {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .service-categories-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .category-card {
            background-color: var(--white);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 15px var(--shadow);
            transition: all 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px var(--shadow);
        }

        .category-icon {
            font-size: 2.5rem;
            color: var(--pink);
            margin-bottom: 15px;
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

        .category-card h3 {
            color: var(--brown);
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .category-card p {
            color: var(--light-brown);
            font-size: 0.95rem;
        }

        /* ====== PRICING SECTION ====== */
        .pricing {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .pricing-card {
            background-color: var(--white);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 20px var(--shadow);
            transition: all 0.3s ease;
            position: relative;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
        }

        .pricing-card.popular {
            border: 3px solid var(--pink);
            transform: scale(1.05);
        }

        .pricing-card.popular:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .popular-badge {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--pink);
            color: var(--white);
            padding: 5px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .pricing-header {
            margin-bottom: 25px;
        }

        .pricing-header h3 {
            color: var(--brown);
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .price {
            font-size: 2.5rem;
            color: var(--brown);
            font-weight: 700;
        }

        .price span {
            font-size: 1rem;
            color: var(--light-brown);
            font-weight: normal;
        }

        .pricing-features {
            list-style: none;
            margin: 25px 0;
        }

        .pricing-features li {
            padding: 10px 0;
            color: var(--light-brown);
            border-bottom: 1px dashed var(--peach);
        }

        .pricing-features li i {
            color: var(--pink);
            margin-right: 10px;
        }

        .pricing-features li.disabled {
            color: #ccc;
        }

        .pricing-features li.disabled i {
            color: #ccc;
        }

        .pricing-button {
            display: inline-block;
            width: 100%;
            background-color: var(--pink);
            color: var(--white);
            padding: 12px 0;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .pricing-button:hover {
            background-color: var(--rose-gold);
        }

        /* ====== CTA SECTION ====== */
        .cta-section {
            padding: 60px 20px;
            background: linear-gradient(rgba(139, 115, 85, 0.9), rgba(139, 115, 85, 0.9)), url('https://images.unsplash.com/photo-1518717758536-85ae29035b6d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');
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

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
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

        .cta-button.secondary {
            background-color: transparent;
            border: 2px solid var(--peach);
            color: var(--peach);
        }

        .cta-button:hover {
            background-color: var(--rose-gold);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .cta-button.secondary:hover {
            background-color: var(--peach);
            color: var(--brown);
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
            
            .services-grid, .categories-grid, .pricing-grid {
                grid-template-columns: 1fr;
            }
            
            .mascot-container {
                width: 80px;
                height: 80px;
                bottom: 10px;
                right: 10px;
            }
            
            .pricing-card.popular {
                transform: none;
            }
            
            .pricing-card.popular:hover {
                transform: translateY(-10px);
            }
            
            .cta-buttons {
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
                        <li><a href="services.php" class="active"><i class="fas fa-concierge-bell"></i> Services</a></li>
                        <li><a href="categories.php"><i class="fas fa-th-large"></i> Categories</a></li>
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
            <div class="mascot-talk" id="mascotTalk">We offer amazing services!</div>
        </div>
        
        <!-- Page Hero -->
        <section class="page-hero">
            <div class="page-hero-content">
                <h1>Our Pawfect Services</h1>
                <p>From grooming to veterinary care, we offer a comprehensive range of services to keep your pets healthy, happy, and looking their best.</p>
            </div>
        </section>
        
        <!-- Main Services Section -->
        <section class="services">
            <h2 class="section-title">Comprehensive Pet Care Services</h2>
            <p class="section-subtitle">We provide expert care for all types of pets with our wide range of specialized services.</p>
            
            <div class="services-grid">
                <!-- Service 1 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="service-content">
                        <h3>Veterinary Care</h3>
                        <p>Our certified veterinarians provide comprehensive medical care including routine checkups, vaccinations, dental care, and emergency services.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Routine health checkups</li>
                            <li><i class="fas fa-check"></i> Vaccination programs</li>
                            <li><i class="fas fa-check"></i> Dental care and cleaning</li>
                            <li><i class="fas fa-check"></i> Emergency medical services</li>
                            <li><i class="fas fa-check"></i> Surgical procedures</li>
                        </ul>
                        
                        <a href="pet-care-services.php" class="service-button">Learn More</a>
                    </div>
                </div>
                
                <!-- Service 2 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <div class="service-content">
                        <h3>Professional Grooming</h3>
                        <p>Keep your pet looking and feeling their best with our gentle grooming services using only pet-safe, hypoallergenic products.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Bathing and drying</li>
                            <li><i class="fas fa-check"></i> Haircut and styling</li>
                            <li><i class="fas fa-check"></i> Nail trimming and filing</li>
                            <li><i class="fas fa-check"></i> Ear cleaning</li>
                            <li><i class="fas fa-check"></i> Flea and tick treatment</li>
                        </ul>
                        
                        <a href="pet-care-services.php" class="service-button">Learn More</a>
                    </div>
                </div>
                
                <!-- Service 3 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="service-content">
                        <h3>Pet Boarding & Daycare</h3>
                        <p>Safe and comfortable boarding facilities with daily activities, playtime, and personalized care for when you're away.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Overnight boarding</li>
                            <li><i class="fas fa-check"></i> Daycare services</li>
                            <li><i class="fas fa-check"></i> Supervised play areas</li>
                            <li><i class="fas fa-check"></i> Individualized attention</li>
                            <li><i class="fas fa-check"></i> Regular updates and photos</li>
                        </ul>
                        
                        <a href="pet-care-services.php" class="service-button">Learn More</a>
                    </div>
                </div>
                
                <!-- Service 4 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="service-content">
                        <h3>Training & Behavior</h3>
                        <p>Professional training programs to address behavior issues, obedience training, socialization, and puppy training classes.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Basic obedience training</li>
                            <li><i class="fas fa-check"></i> Behavior modification</li>
                            <li><i class="fas fa-check"></i> Puppy training classes</li>
                            <li><i class="fas fa-check"></i> Socialization sessions</li>
                            <li><i class="fas fa-check"></i> Agility training</li>
                        </ul>
                        
                        <a href="pet-care-services.php" class="service-button">Learn More</a>
                    </div>
                </div>
                
                <!-- Service 5 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="service-content">
                        <h3>Pet Transportation</h3>
                        <p>Safe and comfortable transportation services for vet visits, grooming appointments, or airport transfers.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Vet appointment transport</li>
                            <li><i class="fas fa-check"></i> Airport pickup/dropoff</li>
                            <li><i class="fas fa-check"></i> Climate-controlled vehicles</li>
                            <li><i class="fas fa-check"></i> Emergency transport</li>
                            <li><i class="fas fa-check"></i> Long-distance pet relocation</li>
                        </ul>
                        
                        <a href="pet-care-services.php" class="service-button">Learn More</a>
                    </div>
                </div>
                
                <!-- Service 6 -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="service-content">
                        <h3>Nutrition Counseling</h3>
                        <p>Personalized dietary plans and nutritional counseling to ensure your pet maintains optimal health and weight.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Dietary assessment</li>
                            <li><i class="fas fa-check"></i> Weight management plans</li>
                            <li><i class="fas fa-check"></i> Special diet formulation</li>
                            <li><i class="fas fa-check"></i> Supplement recommendations</li>
                            <li><i class="fas fa-check"></i> Food allergy testing</li>
                        </ul>
                        
                        <a href="pet-care-services.php" class="service-button">Learn More</a>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Service Categories -->
        <section class="service-categories">
            <div class="service-categories-container">
                <h2 class="section-title">Services by Pet Type</h2>
                <p class="section-subtitle">We tailor our services to meet the specific needs of different types of pets.</p>
                
                <div class="categories-grid">
                    <!-- Category 1 -->
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-dog"></i>
                        </div>
                        <h3>For Dogs</h3>
                        <p>Dog walking, obedience training, breed-specific grooming, and specialized veterinary care for all dog breeds.</p>
                    </div>
                    
                    <!-- Category 2 -->
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-cat"></i>
                        </div>
                        <h3>For Cats</h3>
                        <p>Feline grooming, litter training, cat boarding, and veterinary services specifically for cats.</p>
                    </div>
                    
                    <!-- Category 3 -->
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-dove"></i>
                        </div>
                        <h3>For Birds</h3>
                        <p>Avian veterinary care, wing clipping, beak trimming, and specialized boarding for birds.</p>
                    </div>
                    
                    <!-- Category 4 -->
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-fish"></i>
                        </div>
                        <h3>For Small Pets</h3>
                        <p>Care for rabbits, guinea pigs, hamsters, and other small pets including grooming and health checks.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Pricing Section -->
        <section class="pricing">
            <h2 class="section-title">Service Packages</h2>
            <p class="section-subtitle">Choose the package that best fits your pet's needs and your budget.</p>
            
            <div class="pricing-grid">
                <!-- Package 1 -->
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Basic Care</h3>
                        <div class="price">$29<span>/month</span></div>
                    </div>
                    
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Monthly health checkup</li>
                        <li><i class="fas fa-check"></i> Basic grooming session</li>
                        <li><i class="fas fa-check"></i> Nutrition consultation</li>
                        <li><i class="fas fa-check"></i> 10% discount on products</li>
                        <li class="disabled"><i class="fas fa-times"></i> Emergency care access</li>
                        <li class="disabled"><i class="fas fa-times"></i> Training sessions</li>
                    </ul>
                    
                    <button class="pricing-button">Choose Plan</button>
                </div>
                
                <!-- Package 2 -->
                <div class="pricing-card popular">
                    <div class="popular-badge">Most Popular</div>
                    <div class="pricing-header">
                        <h3>Premium Care</h3>
                        <div class="price">$59<span>/month</span></div>
                    </div>
                    
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Bi-weekly health checkup</li>
                        <li><i class="fas fa-check"></i> Premium grooming sessions</li>
                        <li><i class="fas fa-check"></i> Full nutrition plan</li>
                        <li><i class="fas fa-check"></i> 20% discount on products</li>
                        <li><i class="fas fa-check"></i> Emergency care access</li>
                        <li><i class="fas fa-check"></i> 2 training sessions/month</li>
                    </ul>
                    
                    <button class="pricing-button">Choose Plan</button>
                </div>
                
                <!-- Package 3 -->
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Ultimate Care</h3>
                        <div class="price">$99<span>/month</span></div>
                    </div>
                    
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Weekly health checkup</li>
                        <li><i class="fas fa-check"></i> Unlimited grooming sessions</li>
                        <li><i class="fas fa-check"></i> Personalized nutrition plan</li>
                        <li><i class="fas fa-check"></i> 30% discount on products</li>
                        <li><i class="fas fa-check"></i> 24/7 emergency care</li>
                        <li><i class="fas fa-check"></i> Unlimited training sessions</li>
                    </ul>
                    
                    <button class="pricing-button">Choose Plan</button>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Ready to Give Your Pet the Best Care?</h2>
                <p>Book an appointment today or speak with one of our pet care specialists to create a customized care plan for your furry friend.</p>
                
                <div class="cta-buttons">
                    <a href="contact.php" class="cta-button">Book Appointment</a>
                    <a href="contact.php" class="cta-button secondary">Contact Us</a>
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
        
        // Random mascot messages for services page
        function getRandomMascotMessage() {
            const messages = [
                "We offer amazing services!",
                "Your pet deserves the best care!",
                "Check out our grooming services!",
                "We have packages for every budget!",
                "Our vets are the best in town!",
                "Book an appointment today!",
                "We love caring for all pets!",
                "Try our premium care package!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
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
                if (linkPage === currentPage) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
            
            // Add click event to pricing buttons
            const pricingButtons = document.querySelectorAll('.pricing-button');
            pricingButtons.forEach(button => {
                button.addEventListener('click', function() {
                    alert('Thank you for your interest! This is a demo website. In a real implementation, this would redirect to a booking/payment page.');
                });
            });
        });
    </script>
</body>
</html>