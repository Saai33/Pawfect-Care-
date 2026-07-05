<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Care Services - Pawfect Care</title>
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
            background: linear-gradient(rgba(255, 214, 185, 0.8), rgba(255, 182, 193, 0.7)), url('https://images.unsplash.com/photo-1560743641-3914f2c45636?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1176&q=80');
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

        /* ====== SERVICES DETAIL SECTION ====== */
        .services-detail {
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

        .service-tabs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 40px;
            border-bottom: 2px solid var(--peach);
            padding-bottom: 20px;
        }

        .tab-btn {
            background-color: transparent;
            border: none;
            color: var(--brown);
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab-btn:hover, .tab-btn.active {
            background-color: var(--pink);
            color: var(--white);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .service-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .service-image {
            height: 400px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px var(--shadow);
        }

        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .service-info h3 {
            color: var(--brown);
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .service-info p {
            color: var(--light-brown);
            margin-bottom: 25px;
            font-size: 1.1rem;
        }

        .service-features-list {
            list-style: none;
            margin-bottom: 30px;
        }

        .service-features-list li {
            padding: 10px 0;
            color: var(--light-brown);
            border-bottom: 1px dashed var(--peach);
            display: flex;
            align-items: center;
        }

        .service-features-list li:last-child {
            border-bottom: none;
        }

        .service-features-list li i {
            color: var(--pink);
            margin-right: 15px;
            font-size: 1.2rem;
        }

        .service-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .service-btn {
            display: inline-block;
            background-color: var(--pink);
            color: var(--white);
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .service-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
        }

        .service-btn.secondary {
            background-color: transparent;
            border: 2px solid var(--pink);
            color: var(--pink);
        }

        .service-btn.secondary:hover {
            background-color: var(--pink);
            color: var(--white);
        }

        /* ====== VACCINATION SCHEDULE ====== */
        .vaccination-schedule {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .vaccination-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .schedule-table {
            width: 100%;
            background-color: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px var(--shadow);
            margin-top: 40px;
            border-collapse: collapse;
        }

        .schedule-table th {
            background-color: var(--pink);
            color: var(--white);
            padding: 20px;
            text-align: left;
            font-weight: 600;
        }

        .schedule-table td {
            padding: 20px;
            color: var(--light-brown);
            border-bottom: 1px solid var(--peach);
        }

        .schedule-table tr:last-child td {
            border-bottom: none;
        }

        .schedule-table tr:hover {
            background-color: rgba(255, 182, 193, 0.1);
        }

        .vaccination-note {
            background-color: var(--white);
            border-radius: 15px;
            padding: 25px;
            margin-top: 30px;
            box-shadow: 0 5px 15px var(--shadow);
        }

        .vaccination-note h4 {
            color: var(--brown);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .vaccination-note p {
            color: var(--light-brown);
        }

        /* ====== GROOMING TIPS ====== */
        .grooming-tips {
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
            transform: translateY(-10px);
        }

        .tip-card h3 {
            color: var(--brown);
            margin-bottom: 15px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tip-card h3 i {
            color: var(--pink);
        }

        .tip-card p {
            color: var(--light-brown);
        }

        /* ====== VET CONSULTATION ====== */
        .vet-consultation {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .vet-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .consultation-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .step-card {
            background-color: var(--white);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 15px var(--shadow);
            transition: all 0.3s ease;
        }

        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px var(--shadow);
        }

        .step-number {
            width: 50px;
            height: 50px;
            background-color: var(--pink);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0 auto 20px;
        }

        .step-card h4 {
            color: var(--brown);
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .step-card p {
            color: var(--light-brown);
            font-size: 0.95rem;
        }

        /* ====== CTA SECTION ====== */
        .cta-section {
            padding: 60px 20px;
            background: linear-gradient(rgba(139, 115, 85, 0.9), rgba(139, 115, 85, 0.9)), url('https://images.unsplash.com/photo-1513360371669-4adf3dd7dff8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');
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
            
            .service-tabs {
                flex-direction: column;
                align-items: center;
            }
            
            .service-detail-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .service-image {
                height: 300px;
            }
            
            .schedule-table {
                display: block;
                overflow-x: auto;
            }
            
            .tips-grid, .consultation-steps {
                grid-template-columns: 1fr;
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
                        <li><a href="pet-care-services.php" class="active"><i class="fas fa-heart"></i> Pet Care</a></li>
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
            <div class="mascot-talk" id="mascotTalk">Regular grooming keeps pets happy!</div>
        </div>
        
        <!-- Page Hero -->
        <section class="page-hero">
            <div class="page-hero-content">
                <h1>Pet Care Services</h1>
                <p>Comprehensive care services including grooming, veterinary consultations, vaccination schedules, and expert tips to keep your pets healthy and happy.</p>
            </div>
        </section>
        
        <!-- Services Detail Section -->
        <section class="services-detail">
            <h2 class="section-title">Specialized Pet Care Services</h2>
            <p class="section-subtitle">Explore our detailed pet care services with expert guidance for each aspect of your pet's wellbeing.</p>
            
            <!-- Service Tabs -->
            <div class="service-tabs">
                <button class="tab-btn active" data-tab="grooming">
                    <i class="fas fa-spa"></i> Grooming
                </button>
                <button class="tab-btn" data-tab="vet">
                    <i class="fas fa-stethoscope"></i> Vet Consultation
                </button>
                <button class="tab-btn" data-tab="vaccination">
                    <i class="fas fa-syringe"></i> Vaccination
                </button>
                <button class="tab-btn" data-tab="nutrition">
                    <i class="fas fa-utensils"></i> Nutrition
                </button>
            </div>
            
            <!-- Grooming Tab Content -->
            <div class="tab-content active" id="grooming-tab">
                <div class="service-detail-grid">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Pet Grooming">
                    </div>
                    <div class="service-info">
                        <h3>Professional Pet Grooming</h3>
                        <p>Our grooming services go beyond just a haircut. We provide complete care to keep your pet looking and feeling their best, using only pet-safe, hypoallergenic products.</p>
                        
                        <ul class="service-features-list">
                            <li><i class="fas fa-check"></i> Bathing with gentle, pet-friendly shampoos</li>
                            <li><i class="fas fa-check"></i> Breed-specific haircuts and styling</li>
                            <li><i class="fas fa-check"></i> Nail trimming and filing</li>
                            <li><i class="fas fa-check"></i> Ear cleaning and teeth brushing</li>
                            <li><i class="fas fa-check"></i> Flea and tick treatment if needed</li>
                            <li><i class="fas fa-check"></i> De-shedding treatments for heavy shedders</li>
                        </ul>
                        
                        <div class="service-actions">
                            <button class="service-btn">Book Grooming Session</button>
                            <button class="service-btn secondary">View Pricing</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Vet Consultation Tab Content -->
            <div class="tab-content" id="vet-tab">
                <div class="service-detail-grid">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1579168765467-3b235f938439?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=688&q=80" alt="Vet Consultation">
                    </div>
                    <div class="service-info">
                        <h3>Veterinary Consultations</h3>
                        <p>Our certified veterinarians provide comprehensive health assessments, diagnosis, and treatment plans for all types of pets, from routine checkups to specialized care.</p>
                        
                        <ul class="service-features-list">
                            <li><i class="fas fa-check"></i> Comprehensive physical examinations</li>
                            <li><i class="fas fa-check"></i> Diagnosis and treatment of illnesses</li>
                            <li><i class="fas fa-check"></i> Dental care and oral health assessments</li>
                            <li><i class="fas fa-check"></i> Senior pet wellness programs</li>
                            <li><i class="fas fa-check"></i> Emergency and urgent care services</li>
                            <li><i class="fas fa-check"></i> Behavioral consultations</li>
                        </ul>
                        
                        <div class="service-actions">
                            <button class="service-btn">Schedule Vet Visit</button>
                            <button class="service-btn secondary">Meet Our Vets</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Vaccination Tab Content -->
            <div class="tab-content" id="vaccination-tab">
                <div class="service-detail-grid">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=764&q=80" alt="Pet Vaccination">
                    </div>
                    <div class="service-info">
                        <h3>Vaccination & Preventive Care</h3>
                        <p>Protect your pet from common diseases with our comprehensive vaccination programs and preventive care plans tailored to your pet's age, lifestyle, and risk factors.</p>
                        
                        <ul class="service-features-list">
                            <li><i class="fas fa-check"></i> Core vaccinations for all pets</li>
                            <li><i class="fas fa-check"></i> Lifestyle-based non-core vaccines</li>
                            <li><i class="fas fa-check"></i> Parasite prevention (fleas, ticks, heartworm)</li>
                            <li><i class="fas fa-check"></i> Microchipping for permanent identification</li>
                            <li><i class="fas fa-check"></i> Health certificates for travel</li>
                            <li><i class="fas fa-check"></i> Regular wellness screenings</li>
                        </ul>
                        
                        <div class="service-actions">
                            <button class="service-btn">View Vaccination Schedule</button>
                            <button class="service-btn secondary">Book Vaccination</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Nutrition Tab Content -->
            <div class="tab-content" id="nutrition-tab">
                <div class="service-detail-grid">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1596273315327-5f059f3f0f8d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" alt="Pet Nutrition">
                    </div>
                    <div class="service-info">
                        <h3>Nutrition & Diet Planning</h3>
                        <p>Proper nutrition is essential for your pet's health and longevity. Our nutrition experts create personalized diet plans based on your pet's age, breed, activity level, and health conditions.</p>
                        
                        <ul class="service-features-list">
                            <li><i class="fas fa-check"></i> Personalized diet consultations</li>
                            <li><i class="fas fa-check"></i> Weight management programs</li>
                            <li><i class="fas fa-check"></i> Special diet formulations for health conditions</li>
                            <li><i class="fas fa-check"></i> Food allergy testing and management</li>
                            <li><i class="fas fa-check"></i> Supplement recommendations</li>
                            <li><i class="fas fa-check"></i> Home-cooked diet guidance</li>
                        </ul>
                        
                        <div class="service-actions">
                            <button class="service-btn">Nutrition Consultation</button>
                            <button class="service-btn secondary">Diet Plans</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Vaccination Schedule -->
        <section class="vaccination-schedule">
            <div class="vaccination-container">
                <h2 class="section-title">Recommended Vaccination Schedule</h2>
                <p class="section-subtitle">Follow this general guide for core vaccinations. Always consult with our veterinarians for a personalized schedule.</p>
                
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>Vaccine</th>
                            <th>First Dose</th>
                            <th>Second Dose</th>
                            <th>Booster</th>
                            <th>Purpose</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Rabies</td>
                            <td>12-16 weeks</td>
                            <td>1 year later</td>
                            <td>Every 1-3 years</td>
                            <td>Prevents rabies virus</td>
                        </tr>
                        <tr>
                            <td>DHPP (Dogs)</td>
                            <td>6-8 weeks</td>
                            <td>Every 3-4 weeks until 16 weeks</td>
                            <td>Every 1-3 years</td>
                            <td>Distemper, Hepatitis, Parainfluenza, Parvovirus</td>
                        </tr>
                        <tr>
                            <td>FVRCP (Cats)</td>
                            <td>6-8 weeks</td>
                            <td>Every 3-4 weeks until 16 weeks</td>
                            <td>Every 1-3 years</td>
                            <td>Feline viral rhinotracheitis, calicivirus, panleukopenia</td>
                        </tr>
                        <tr>
                            <td>Bordetella</td>
                            <td>8 weeks</td>
                            <td>2-4 weeks later</td>
                            <td>Every 6-12 months</td>
                            <td>Kennel cough prevention</td>
                        </tr>
                        <tr>
                            <td>Leptospirosis</td>
                            <td>12 weeks</td>
                            <td>2-4 weeks later</td>
                            <td>Annually</td>
                            <td>Bacterial disease prevention</td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="vaccination-note">
                    <h4><i class="fas fa-exclamation-circle"></i> Important Note</h4>
                    <p>Vaccination schedules may vary based on your pet's age, health status, lifestyle, and local regulations. Our veterinarians will create a personalized vaccination plan during your pet's wellness visit. Some pets may require additional non-core vaccines based on their risk factors.</p>
                </div>
            </div>
        </section>
        
        <!-- Grooming Tips -->
        <section class="grooming-tips">
            <h2 class="section-title">Essential Grooming Tips</h2>
            <p class="section-subtitle">Keep your pet looking and feeling great between professional grooming sessions with these helpful tips.</p>
            
            <div class="tips-grid">
                <!-- Tip 1 -->
                <div class="tip-card">
                    <h3><i class="fas fa-bath"></i> Regular Brushing</h3>
                    <p>Brush your pet's coat regularly to prevent mats, reduce shedding, and distribute natural oils. Frequency depends on coat type: daily for long-haired breeds, weekly for short-haired.</p>
                </div>
                
                <!-- Tip 2 -->
                <div class="tip-card">
                    <h3><i class="fas fa-cut"></i> Nail Trimming</h3>
                    <p>Trim nails every 3-4 weeks to prevent overgrowth, which can cause discomfort and affect your pet's gait. Be careful to avoid the quick (the pink part containing blood vessels).</p>
                </div>
                
                <!-- Tip 3 -->
                <div class="tip-card">
                    <h3><i class="fas fa-teeth"></i> Dental Care</h3>
                    <p>Brush your pet's teeth several times a week with pet-safe toothpaste. Dental chews and toys can also help reduce plaque buildup and maintain oral health.</p>
                </div>
                
                <!-- Tip 4 -->
                <div class="tip-card">
                    <h3><i class="fas fa-ear"></i> Ear Cleaning</h3>
                    <p>Check and clean your pet's ears weekly, especially for floppy-eared breeds. Use a vet-approved ear cleaner and cotton balls, never Q-tips which can damage the ear canal.</p>
                </div>
                
                <!-- Tip 5 -->
                <div class="tip-card">
                    <h3><i class="fas fa-shower"></i> Bathing Frequency</h3>
                    <p>Bathe dogs every 4-6 weeks and cats as needed (most cats groom themselves). Use lukewarm water and pet-specific shampoo to avoid skin irritation.</p>
                </div>
                
                <!-- Tip 6 -->
                <div class="tip-card">
                    <h3><i class="fas fa-eye"></i> Eye Care</h3>
                    <p>Gently wipe away discharge from the corners of your pet's eyes daily with a soft, damp cloth. Some breeds require more frequent eye cleaning due to facial structure.</p>
                </div>
            </div>
        </section>
        
        <!-- Vet Consultation Process -->
        <section class="vet-consultation">
            <div class="vet-container">
                <h2 class="section-title">Our Veterinary Consultation Process</h2>
                <p class="section-subtitle">We follow a comprehensive approach to ensure your pet receives the best possible care during every visit.</p>
                
                <div class="consultation-steps">
                    <!-- Step 1 -->
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h4>Initial Assessment</h4>
                        <p>We begin with a thorough physical examination and discuss your pet's medical history, diet, behavior, and any concerns you may have.</p>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h4>Diagnostic Testing</h4>
                        <p>If needed, we perform diagnostic tests such as blood work, urinalysis, x-rays, or ultrasound to identify any underlying health issues.</p>
                    </div>
                    
                    <!-- Step 3 -->
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h4>Treatment Plan</h4>
                        <p>Based on our findings, we develop a personalized treatment plan that may include medication, dietary changes, or further procedures.</p>
                    </div>
                    
                    <!-- Step 4 -->
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <h4>Follow-up & Support</h4>
                        <p>We schedule follow-up appointments as needed and provide ongoing support to ensure your pet's continued health and wellbeing.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Schedule Your Pet's Care Today</h2>
                <p>Whether it's a routine grooming, vaccination, or veterinary consultation, our team is ready to provide exceptional care for your beloved pet.</p>
                <a href="contact.php" class="cta-button">Book an Appointment</a>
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
        
        // Random mascot messages for pet care page
        function getRandomMascotMessage() {
            const messages = [
                "Regular grooming keeps pets happy!",
                "Vaccinations are important for health!",
                "Don't forget dental care!",
                "Nutrition affects overall health!",
                "Regular vet visits prevent problems!",
                "Brush your pet's coat regularly!",
                "Clean ears prevent infections!",
                "Trim nails for comfortable walking!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Show corresponding tab content
                    const tabId = this.getAttribute('data-tab');
                    document.getElementById(`${tabId}-tab`).classList.add('active');
                });
            });
            
            // Add click event to service buttons
            const serviceButtons = document.querySelectorAll('.service-btn');
            serviceButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const activeTab = document.querySelector('.tab-btn.active').textContent.trim();
                    alert(`Thank you for your interest in ${activeTab}! This is a demo website. In a real implementation, this would redirect to a booking page.`);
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