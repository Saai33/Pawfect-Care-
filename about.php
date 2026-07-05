<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Pawfect Care</title>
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
            background: linear-gradient(rgba(255, 214, 185, 0.8), rgba(255, 182, 193, 0.7)), url('https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');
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

        /* ====== ABOUT SECTION ====== */
        .about {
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

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            margin-bottom: 80px;
        }

        .about-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px var(--shadow);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .about-text h2 {
            color: var(--brown);
            font-size: 2.2rem;
            margin-bottom: 25px;
        }

        .about-text p {
            color: var(--light-brown);
            margin-bottom: 20px;
            font-size: 1.1rem;
            line-height: 1.7;
        }

        .mission-values {
            background-color: var(--peach);
            padding: 80px 20px;
            border-radius: 20px;
            margin-bottom: 80px;
        }

        .mission-values-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .value-card {
            background-color: var(--white);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 20px var(--shadow);
            transition: transform 0.3s ease;
        }

        .value-card:hover {
            transform: translateY(-10px);
        }

        .value-icon {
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

        .value-card h3 {
            color: var(--brown);
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .value-card p {
            color: var(--light-brown);
        }

        /* ====== TEAM SECTION ====== */
        .team {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .team-card {
            background-color: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px var(--shadow);
            transition: transform 0.3s ease;
            text-align: center;
        }

        .team-card:hover {
            transform: translateY(-10px);
        }

        .team-image {
            height: 250px;
            width: 100%;
            background-size: cover;
            background-position: center;
        }

        .team-info {
            padding: 30px;
        }

        .team-name {
            color: var(--brown);
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .team-role {
            color: var(--pink);
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .team-bio {
            color: var(--light-brown);
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .team-social {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .team-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: var(--peach);
            border-radius: 50%;
            color: var(--brown);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .team-social a:hover {
            background-color: var(--pink);
            color: var(--white);
            transform: translateY(-5px);
        }

        /* ====== TIMELINE SECTION ====== */
        .timeline {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .timeline-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .timeline-item {
            display: flex;
            margin-bottom: 40px;
            position: relative;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-year {
            flex: 0 0 150px;
            text-align: right;
            padding-right: 30px;
            position: relative;
        }

        .timeline-year h3 {
            color: var(--brown);
            font-size: 1.8rem;
            font-weight: 700;
        }

        .timeline-year::after {
            content: '';
            position: absolute;
            right: -10px;
            top: 10px;
            width: 20px;
            height: 20px;
            background-color: var(--pink);
            border-radius: 50%;
            border: 4px solid var(--white);
            z-index: 2;
        }

        .timeline-content {
            flex: 1;
            padding-left: 30px;
            border-left: 3px solid var(--pink);
            padding-bottom: 20px;
        }

        .timeline-content h4 {
            color: var(--brown);
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .timeline-content p {
            color: var(--light-brown);
        }

        /* ====== TESTIMONIALS SECTION ====== */
        .testimonials {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .testimonials-slider {
            position: relative;
            overflow: hidden;
            margin-top: 40px;
        }

        .testimonials-container {
            display: flex;
            transition: transform 0.5s ease;
        }

        .testimonial-card {
            min-width: 100%;
            background-color: var(--white);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 20px var(--shadow);
            text-align: center;
        }

        .testimonial-text {
            color: var(--light-brown);
            font-size: 1.2rem;
            font-style: italic;
            margin-bottom: 30px;
            line-height: 1.7;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: var(--pink);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .author-info h4 {
            color: var(--brown);
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .author-info p {
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        .slider-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: var(--peach);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-dot.active {
            background-color: var(--pink);
            transform: scale(1.2);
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
            
            .about-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .values-grid, .team-grid {
                grid-template-columns: 1fr;
            }
            
            .timeline-item {
                flex-direction: column;
            }
            
            .timeline-year {
                flex: none;
                text-align: left;
                padding-right: 0;
                padding-bottom: 15px;
            }
            
            .timeline-year::after {
                left: -10px;
                right: auto;
                top: auto;
                bottom: -10px;
            }
            
            .timeline-content {
                padding-left: 20px;
                border-left: none;
                border-top: 3px solid var(--pink);
                padding-top: 20px;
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
                        <li><a href="blog.php"><i class="fas fa-blog"></i> Blog</a></li>
                        <li><a href="about.php" class="active"><i class="fas fa-users"></i> About</a></li>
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
            <div class="mascot-talk" id="mascotTalk">We love caring for pets!</div>
        </div>
        
        <!-- Page Hero -->
        <section class="page-hero">
            <div class="page-hero-content">
                <h1>Our Story</h1>
                <p>For over a decade, we've been dedicated to providing exceptional care for pets and their families. Learn about our journey, mission, and the team behind Pawfect Care.</p>
            </div>
        </section>
        
        <!-- About Section -->
        <section class="about">
            <h2 class="section-title">Who We Are</h2>
            <p class="section-subtitle">Discover the passion and commitment that drives our team to provide the best possible care for your beloved pets.</p>
            
            <div class="about-content">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=764&q=80" alt="Pawfect Care Team">
                </div>
                <div class="about-text">
                    <h2>A Passion for Pets Since 2010</h2>
                    <p>Pawfect Care began with a simple idea: to create a comprehensive pet care center where pets could receive all the services they need in one loving, professional environment. What started as a small grooming salon has grown into a full-service pet care facility serving thousands of pets and their families.</p>
                    <p>Our founder, Dr. Sarah Johnson, envisioned a place where pets would feel safe, loved, and cared for by professionals who truly understand their needs. Today, that vision lives on through our dedicated team of veterinarians, groomers, trainers, and pet care specialists.</p>
                    <p>We believe that every pet deserves the highest standard of care, regardless of their age, breed, or background. That's why we've created a welcoming space where all pets are treated like family.</p>
                </div>
            </div>
            
            <!-- Mission & Values -->
            <div class="mission-values">
                <div class="mission-values-container">
                    <h2 class="section-title">Our Mission & Values</h2>
                    <p class="section-subtitle">The principles that guide everything we do at Pawfect Care.</p>
                    
                    <div class="values-grid">
                        <!-- Value 1 -->
                        <div class="value-card">
                            <div class="value-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h3>Compassionate Care</h3>
                            <p>We treat every pet with the same love and compassion we would give our own. Their comfort and wellbeing are always our top priority.</p>
                        </div>
                        
                        <!-- Value 2 -->
                        <div class="value-card">
                            <div class="value-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3>Expertise & Education</h3>
                            <p>Our team undergoes continuous training to stay current with the latest in pet care, medicine, and behavior science.</p>
                        </div>
                        
                        <!-- Value 3 -->
                        <div class="value-card">
                            <div class="value-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h3>Trust & Transparency</h3>
                            <p>We believe in open communication with pet parents, providing clear information and honest recommendations.</p>
                        </div>
                        
                        <!-- Value 4 -->
                        <div class="value-card">
                            <div class="value-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3>Community Focus</h3>
                            <p>We're committed to supporting our local pet community through adoption events, educational workshops, and charitable initiatives.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Team Section -->
        <section class="team">
            <h2 class="section-title">Meet Our Team</h2>
            <p class="section-subtitle">Our dedicated professionals bring years of experience and a genuine love for animals to their work every day.</p>
            
            <div class="team-grid">
                <!-- Team Member 1 -->
                <div class="team-card">
                    <div class="team-image" style="background-image: url('https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                    <div class="team-info">
                        <h3 class="team-name">Dr. Sarah Johnson</h3>
                        <p class="team-role">Founder & Head Veterinarian</p>
                        <p class="team-bio">With over 15 years of veterinary experience, Dr. Johnson founded Pawfect Care to create a comprehensive pet care center. She specializes in preventive care and senior pet health.</p>
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 2 -->
                <div class="team-card">
                    <div class="team-image" style="background-image: url('https://images.unsplash.com/photo-1594824434340-7e7dfc37cabb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                    <div class="team-info">
                        <h3 class="team-name">Dr. Michael Chen</h3>
                        <p class="team-role">Veterinary Surgeon</p>
                        <p class="team-bio">Dr. Chen brings 12 years of surgical experience, with specialized training in orthopedic procedures and minimally invasive surgery. He's passionate about pain management and recovery.</p>
                        <div class="team-social">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-researchgate"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 3 -->
                <div class="team-card">
                    <div class="team-image" style="background-image: url('https://images.unsplash.com/photo-1582750433449-648ed127bb54?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80');"></div>
                    <div class="team-info">
                        <h3 class="team-name">Maria Rodriguez</h3>
                        <p class="team-role">Head Groomer</p>
                        <p class="team-bio">With 10 years of grooming experience and certification in breed-specific styling, Maria ensures every pet leaves looking and feeling their best. She's especially skilled with anxious pets.</p>
                        <div class="team-social">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 4 -->
                <div class="team-card">
                    <div class="team-image" style="background-image: url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=880&q=80');"></div>
                    <div class="team-info">
                        <h3 class="team-name">Jessica Williams</h3>
                        <p class="team-role">Certified Dog Trainer</p>
                        <p class="team-bio">Jessica is a certified professional dog trainer with 8 years of experience. She specializes in positive reinforcement training and behavior modification for rescue dogs.</p>
                        <div class="team-social">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Timeline Section -->
        <section class="timeline">
            <div class="timeline-container">
                <h2 class="section-title">Our Journey</h2>
                <p class="section-subtitle">Milestones in our growth and commitment to pet care excellence.</p>
                
                <div class="timeline-content">
                    <!-- Timeline Item 1 -->
                    <div class="timeline-item">
                        <div class="timeline-year">
                            <h3>2010</h3>
                        </div>
                        <div class="timeline-content">
                            <h4>Pawfect Care Founded</h4>
                            <p>Dr. Sarah Johnson opens a small grooming salon with a vision to create a comprehensive pet care center. The initial focus is on gentle, stress-free grooming services.</p>
                        </div>
                    </div>
                    
                    <!-- Timeline Item 2 -->
                    <div class="timeline-item">
                        <div class="timeline-year">
                            <h3>2013</h3>
                        </div>
                        <div class="timeline-content">
                            <h4>Veterinary Services Added</h4>
                            <p>Expanding to meet community needs, we add veterinary services with two examination rooms and a small treatment area. Our team grows to include Dr. Michael Chen.</p>
                        </div>
                    </div>
                    
                    <!-- Timeline Item 3 -->
                    <div class="timeline-item">
                        <div class="timeline-year">
                            <h3>2016</h3>
                        </div>
                        <div class="timeline-content">
                            <h4>New Facility & Expansion</h4>
                            <p>We move to our current location, a 10,000 sq ft facility with expanded grooming areas, surgical suite, boarding facilities, and a retail shop for pet products.</p>
                        </div>
                    </div>
                    
                    <!-- Timeline Item 4 -->
                    <div class="timeline-item">
                        <div class="timeline-year">
                            <h3>2019</h3>
                        </div>
                        <div class="timeline-content">
                            <h4>Training & Behavior Center</h4>
                            <p>Adding certified training services with Jessica Williams joining our team. We also launch our adoption program in partnership with local shelters.</p>
                        </div>
                    </div>
                    
                    <!-- Timeline Item 5 -->
                    <div class="timeline-item">
                        <div class="timeline-year">
                            <h3>2023</h3>
                        </div>
                        <div class="timeline-content">
                            <h4>Comprehensive Care Today</h4>
                            <p>Now serving over 5,000 pets annually with a team of 25 dedicated professionals. We continue to expand our services while maintaining our commitment to compassionate care.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Testimonials Section -->
        <section class="testimonials">
            <h2 class="section-title">What Pet Parents Say</h2>
            <p class="section-subtitle">Hear from families who have trusted us with their beloved pets.</p>
            
            <div class="testimonials-slider">
                <div class="testimonials-container" id="testimonialsContainer">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "Pawfect Care has been our go-to for all our dog's needs for 5 years. From routine checkups to emergency care, they've always provided exceptional service. The team genuinely cares about our Max, and we couldn't be happier."
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="author-info">
                                <h4>The Johnson Family</h4>
                                <p>Golden Retriever Parents for 5 years</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Testimonial 2 -->
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "As first-time cat owners, we were nervous about proper care. The team at Pawfect Care guided us through everything from nutrition to behavior. Luna loves her grooming sessions, and we appreciate the knowledgeable veterinarians."
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="author-info">
                                <h4>Sarah & Michael</h4>
                                <p>Cat Parents for 2 years</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Testimonial 3 -->
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "We adopted our senior dog Daisy from Pawfect Care's adoption program. Not only did they help us find the perfect companion, but their senior care program has kept her healthy and comfortable in her golden years."
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="author-info">
                                <h4>Robert & Margaret</h4>
                                <p>Senior Dog Advocates</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="slider-controls">
                    <button class="slider-dot active" data-slide="0"></button>
                    <button class="slider-dot" data-slide="1"></button>
                    <button class="slider-dot" data-slide="2"></button>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Become Part of Our Pet Care Family</h2>
                <p>Join thousands of happy pets and their families who trust Pawfect Care for all their pet care needs.</p>
                <a href="contact.php" class="cta-button">Schedule Your First Visit</a>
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
        
        // Random mascot messages for about page
        function getRandomMascotMessage() {
            const messages = [
                "We love caring for pets!",
                "Our team is amazing!",
                "We've been here since 2010!",
                "Meet our wonderful team!",
                "Quality care for over a decade!",
                "We're passionate about pets!",
                "Our values guide everything we do!",
                "Join our pet care family!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Testimonials slider functionality
        document.addEventListener('DOMContentLoaded', function() {
            const testimonialsContainer = document.getElementById('testimonialsContainer');
            const sliderDots = document.querySelectorAll('.slider-dot');
            let currentSlide = 0;
            const totalSlides = 3;
            let slideInterval;
            
            // Initialize slider
            function initSlider() {
                // Set initial position
                testimonialsContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                // Start auto-slide
                startAutoSlide();
                
                // Add click events to dots
                sliderDots.forEach((dot, index) => {
                    dot.addEventListener('click', () => {
                        goToSlide(index);
                    });
                });
            }
            
            function goToSlide(slideIndex) {
                currentSlide = slideIndex;
                testimonialsContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                // Update active dot
                sliderDots.forEach((dot, index) => {
                    if (index === currentSlide) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
                
                // Reset auto-slide timer
                resetAutoSlide();
            }
            
            function nextSlide() {
                currentSlide = (currentSlide + 1) % totalSlides;
                goToSlide(currentSlide);
            }
            
            function startAutoSlide() {
                slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
            }
            
            function resetAutoSlide() {
                clearInterval(slideInterval);
                startAutoSlide();
            }
            
            // Initialize the slider
            initSlider();
            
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