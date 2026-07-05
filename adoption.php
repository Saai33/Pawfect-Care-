<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Adoption - Pawfect Care</title>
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
            background: linear-gradient(rgba(255, 214, 185, 0.8), rgba(255, 182, 193, 0.7)), url('https://images.unsplash.com/photo-1543466835-00a7907e9de1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80');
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

        /* ====== ADOPTION SECTION ====== */
        .adoption {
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

        .adoption-filters {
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

        .pets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .pet-card {
            background-color: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px var(--shadow);
            transition: transform 0.3s ease;
            position: relative;
        }

        .pet-card:hover {
            transform: translateY(-10px);
        }

        .pet-status {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }

        .pet-status.available {
            background-color: #4CAF50;
            color: white;
        }

        .pet-status.reserved {
            background-color: #FF9800;
            color: white;
        }

        .pet-status.adopted {
            background-color: #9E9E9E;
            color: white;
        }

        .pet-image {
            height: 250px;
            width: 100%;
            background-size: cover;
            background-position: center;
            background-color: var(--peach);
        }

        .pet-content {
            padding: 25px;
        }

        .pet-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .pet-name {
            color: var(--brown);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .pet-age {
            color: var(--pink);
            font-weight: 600;
            background-color: var(--peach);
            padding: 5px 10px;
            border-radius: 15px;
        }

        .pet-breed {
            color: var(--light-brown);
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .pet-description {
            color: var(--light-brown);
            margin-bottom: 20px;
            font-size: 0.95rem;
            height: 60px;
            overflow: hidden;
        }

        .pet-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .pet-feature {
            background-color: var(--peach);
            color: var(--brown);
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .pet-actions {
            display: flex;
            gap: 10px;
        }

        .pet-btn {
            flex: 1;
            padding: 12px;
            border-radius: 25px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pet-btn.primary {
            background-color: var(--pink);
            color: var(--white);
        }

        .pet-btn.primary:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
        }

        .pet-btn.secondary {
            background-color: transparent;
            border: 2px solid var(--pink);
            color: var(--pink);
        }

        .pet-btn.secondary:hover {
            background-color: var(--pink);
            color: var(--white);
        }

        /* ====== ADOPTION PROCESS ====== */
        .adoption-process {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .process-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .process-steps {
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

        .step-icon {
            width: 70px;
            height: 70px;
            background-color: var(--pink);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 20px;
        }

        .step-card h3 {
            color: var(--brown);
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .step-card p {
            color: var(--light-brown);
            font-size: 0.95rem;
        }

        /* ====== ADOPTION FORM ====== */
        .adoption-form-section {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .form-container {
            background-color: var(--white);
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 10px 30px var(--shadow);
            max-width: 800px;
            margin: 0 auto;
        }

        .form-title {
            color: var(--brown);
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            color: var(--brown);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--peach);
            border-radius: 10px;
            font-size: 1rem;
            color: var(--light-brown);
            transition: all 0.3s ease;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--pink);
        }

        .form-textarea {
            min-height: 150px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .form-checkbox input {
            margin-top: 5px;
        }

        .form-checkbox label {
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        .form-checkbox label a {
            color: var(--pink);
            text-decoration: none;
        }

        .form-checkbox label a:hover {
            text-decoration: underline;
        }

        .form-submit {
            display: block;
            width: 100%;
            background-color: var(--pink);
            color: var(--white);
            padding: 15px;
            border-radius: 25px;
            border: none;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .form-submit:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px var(--shadow);
        }

        /* ====== SUCCESS STORIES ====== */
        .success-stories {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .stories-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .stories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .story-card {
            background-color: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px var(--shadow);
        }

        .story-image {
            height: 200px;
            width: 100%;
            background-size: cover;
            background-position: center;
        }

        .story-content {
            padding: 25px;
        }

        .story-content h3 {
            color: var(--brown);
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .story-content p {
            color: var(--light-brown);
            margin-bottom: 15px;
            font-size: 0.95rem;
        }

        .story-author {
            color: var(--pink);
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* ====== CTA SECTION ====== */
        .cta-section {
            padding: 60px 20px;
            background: linear-gradient(rgba(139, 115, 85, 0.9), rgba(139, 115, 85, 0.9)), url('https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=962&q=80');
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

        /* ====== PET MODAL ====== */
        .pet-modal {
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

        .pet-modal.active {
            display: flex;
        }

        .pet-modal-content {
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

        .pet-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 30px;
            border-bottom: 2px solid var(--peach);
        }

        .pet-modal-header h3 {
            color: var(--brown);
            font-size: 1.8rem;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--brown);
            cursor: pointer;
        }

        .pet-modal-body {
            padding: 30px;
        }

        .pet-modal-image {
            width: 100%;
            height: 300px;
            border-radius: 15px;
            background-size: cover;
            background-position: center;
            margin-bottom: 25px;
        }

        .pet-modal-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .info-item h4 {
            color: var(--brown);
            margin-bottom: 5px;
            font-size: 1rem;
        }

        .info-item p {
            color: var(--light-brown);
        }

        .pet-modal-description {
            margin-bottom: 25px;
        }

        .pet-modal-description h4 {
            color: var(--brown);
            margin-bottom: 10px;
            font-size: 1.2rem;
        }

        .pet-modal-description p {
            color: var(--light-brown);
            line-height: 1.6;
        }

        .pet-modal-actions {
            display: flex;
            gap: 15px;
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
            
            .adoption-filters {
                flex-direction: column;
                align-items: center;
            }
            
            .pets-grid, .process-steps, .stories-grid {
                grid-template-columns: 1fr;
            }
            
            .mascot-container {
                width: 80px;
                height: 80px;
                bottom: 10px;
                right: 10px;
            }
            
            .form-container {
                padding: 30px 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .pet-modal-info {
                grid-template-columns: 1fr;
            }
            
            .pet-modal-actions {
                flex-direction: column;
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
                        <li><a href="adoption.php" class="active"><i class="fas fa-dog"></i> Adoption</a></li>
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
            <div class="mascot-talk" id="mascotTalk">Adopt, don't shop!</div>
        </div>
        
        <!-- Page Hero -->
        <section class="page-hero">
            <div class="page-hero-content">
                <h1>Find Your Forever Friend</h1>
                <p>Open your heart and home to a loving pet in need. Our adoption program connects wonderful animals with caring families for a lifetime of happiness.</p>
            </div>
        </section>
        
        <!-- Adoption Section -->
        <section class="adoption">
            <h2 class="section-title">Pets Waiting for a Home</h2>
            <p class="section-subtitle">Meet our adorable pets who are looking for their forever families. Each has a unique personality and story.</p>
            
            <!-- Adoption Filters -->
            <div class="adoption-filters">
                <button class="filter-btn active" data-filter="all">All Pets</button>
                <button class="filter-btn" data-filter="dogs"><i class="fas fa-dog"></i> Dogs</button>
                <button class="filter-btn" data-filter="cats"><i class="fas fa-cat"></i> Cats</button>
                <button class="filter-btn" data-filter="other"><i class="fas fa-paw"></i> Other Pets</button>
                <button class="filter-btn" data-filter="available"><i class="fas fa-heart"></i> Available</button>
            </div>
            
            <!-- Pets Grid -->
            <div class="pets-grid">
                <!-- Pet 1 -->
                <div class="pet-card" data-category="dogs" data-status="available">
                    <div class="pet-status available">Available</div>
                    <div class="pet-image" style="background-image: url('https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=962&q=80');"></div>
                    <div class="pet-content">
                        <div class="pet-header">
                            <h3 class="pet-name">Max</h3>
                            <div class="pet-age">2 years</div>
                        </div>
                        <p class="pet-breed">Golden Retriever Mix</p>
                        <p class="pet-description">Friendly and energetic golden retriever mix who loves playing fetch and going for long walks. Great with kids and other dogs.</p>
                        
                        <div class="pet-features">
                            <span class="pet-feature">Good with Kids</span>
                            <span class="pet-feature">House Trained</span>
                            <span class="pet-feature">Vaccinated</span>
                        </div>
                        
                        <div class="pet-actions">
                            <button class="pet-btn primary" data-pet="max">Adopt Me</button>
                            <button class="pet-btn secondary" data-pet="max">Learn More</button>
                        </div>
                    </div>
                </div>
                
                <!-- Pet 2 -->
                <div class="pet-card" data-category="cats" data-status="available">
                    <div class="pet-status available">Available</div>
                    <div class="pet-image" style="background-image: url('https://images.unsplash.com/photo-1513360371669-4adf3dd7dff8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                    <div class="pet-content">
                        <div class="pet-header">
                            <h3 class="pet-name">Luna</h3>
                            <div class="pet-age">1 year</div>
                        </div>
                        <p class="pet-breed">Domestic Shorthair</p>
                        <p class="pet-description">Sweet and affectionate tabby cat who loves cuddles and lounging in sunny spots. Gets along well with other cats.</p>
                        
                        <div class="pet-features">
                            <span class="pet-feature">Litter Trained</span>
                            <span class="pet-feature">Spayed</span>
                            <span class="pet-feature">Indoor Cat</span>
                        </div>
                        
                        <div class="pet-actions">
                            <button class="pet-btn primary" data-pet="luna">Adopt Me</button>
                            <button class="pet-btn secondary" data-pet="luna">Learn More</button>
                        </div>
                    </div>
                </div>
                
                <!-- Pet 3 -->
                <div class="pet-card" data-category="dogs" data-status="reserved">
                    <div class="pet-status reserved">Reserved</div>
                    <div class="pet-image" style="background-image: url('https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=694&q=80');"></div>
                    <div class="pet-content">
                        <div class="pet-header">
                            <h3 class="pet-name">Buddy</h3>
                            <div class="pet-age">4 years</div>
                        </div>
                        <p class="pet-breed">Beagle Mix</p>
                        <p class="pet-description">Gentle and loyal beagle mix with a great nose for adventure. Enjoys sniffing trails and relaxing at home.</p>
                        
                        <div class="pet-features">
                            <span class="pet-feature">Quiet</span>
                            <span class="pet-feature">Good with Dogs</span>
                            <span class="pet-feature">Leash Trained</span>
                        </div>
                        
                        <div class="pet-actions">
                            <button class="pet-btn primary" data-pet="buddy">Adopt Me</button>
                            <button class="pet-btn secondary" data-pet="buddy">Learn More</button>
                        </div>
                    </div>
                </div>
                
                <!-- Pet 4 -->
                <div class="pet-card" data-category="cats" data-status="available">
                    <div class="pet-status available">Available</div>
                    <div class="pet-image" style="background-image: url('https://images.unsplash.com/photo-1533738363-b7f9aef128ce?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80');"></div>
                    <div class="pet-content">
                        <div class="pet-header">
                            <h3 class="pet-name">Simba</h3>
                            <div class="pet-age">3 years</div>
                        </div>
                        <p class="pet-breed">Maine Coon Mix</p>
                        <p class="pet-description">Majestic Maine Coon mix with a fluffy coat and gentle personality. Enjoys being brushed and playing with feather toys.</p>
                        
                        <div class="pet-features">
                            <span class="pet-feature">Fluffy Coat</span>
                            <span class="pet-feature">Playful</span>
                            <span class="pet-feature">Neutered</span>
                        </div>
                        
                        <div class="pet-actions">
                            <button class="pet-btn primary" data-pet="simba">Adopt Me</button>
                            <button class="pet-btn secondary" data-pet="simba">Learn More</button>
                        </div>
                    </div>
                </div>
                
                <!-- Pet 5 -->
                <div class="pet-card" data-category="dogs" data-status="available">
                    <div class="pet-status available">Available</div>
                    <div class="pet-image" style="background-image: url('https://images.unsplash.com/photo-1568572933382-74d440642117?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80');"></div>
                    <div class="pet-content">
                        <div class="pet-header">
                            <h3 class="pet-name">Daisy</h3>
                            <div class="pet-age">5 years</div>
                        </div>
                        <p class="pet-breed">Golden Retriever</p>
                        <p class="pet-description">Gentle senior golden retriever who would love a quiet home for her golden years. Loves short walks and belly rubs.</p>
                        
                        <div class="pet-features">
                            <span class="pet-feature">Senior</span>
                            <span class="pet-feature">Calm</span>
                            <span class="pet-feature">Good with Cats</span>
                        </div>
                        
                        <div class="pet-actions">
                            <button class="pet-btn primary" data-pet="daisy">Adopt Me</button>
                            <button class="pet-btn secondary" data-pet="daisy">Learn More</button>
                        </div>
                    </div>
                </div>
                
                <!-- Pet 6 -->
                <div class="pet-card" data-category="other" data-status="available">
                    <div class="pet-status available">Available</div>
                    <div class="pet-image" style="background-image: url('https://images.unsplash.com/photo-1551020327-0309f5c10c73?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80');"></div>
                    <div class="pet-content">
                        <div class="pet-header">
                            <h3 class="pet-name">Coco</h3>
                            <div class="pet-age">6 months</div>
                        </div>
                        <p class="pet-breed">Rabbit</p>
                        <p class="pet-description">Adorable mini lop rabbit who is litter trained and enjoys hopping around a safe indoor space. Gentle and curious.</p>
                        
                        <div class="pet-features">
                            <span class="pet-feature">Small Pet</span>
                            <span class="pet-feature">Litter Trained</span>
                            <span class="pet-feature">Gentle</span>
                        </div>
                        
                        <div class="pet-actions">
                            <button class="pet-btn primary" data-pet="coco">Adopt Me</button>
                            <button class="pet-btn secondary" data-pet="coco">Learn More</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Adoption Process -->
        <section class="adoption-process">
            <div class="process-container">
                <h2 class="section-title">Our Adoption Process</h2>
                <p class="section-subtitle">We make the adoption process simple and transparent to ensure the best match between pets and families.</p>
                
                <div class="process-steps">
                    <!-- Step 1 -->
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Browse Available Pets</h3>
                        <p>Look through our available pets online or visit our shelter to meet them in person.</p>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3>Submit Application</h3>
                        <p>Complete our adoption application form with information about your home and lifestyle.</p>
                    </div>
                    
                    <!-- Step 3 -->
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3>Home Check</h3>
                        <p>We conduct a virtual or in-person home visit to ensure a safe environment for the pet.</p>
                    </div>
                    
                    <!-- Step 4 -->
                    <div class="step-card">
                        <div class="step-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>Meet & Greet</h3>
                        <p>Schedule a meeting with your chosen pet to ensure compatibility before finalizing adoption.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Adoption Form -->
        <section class="adoption-form-section">
            <div class="form-container">
                <h2 class="form-title">Adoption Application Form</h2>
                <p style="text-align: center; color: var(--light-brown); margin-bottom: 30px;">Fill out this form to begin the adoption process for your chosen pet.</p>
                
                <form id="adoptionForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="firstName">First Name *</label>
                            <input type="text" id="firstName" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="lastName">Last Name *</label>
                            <input type="text" id="lastName" class="form-input" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address *</label>
                            <input type="email" id="email" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number *</label>
                            <input type="tel" id="phone" class="form-input" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="address">Address *</label>
                        <input type="text" id="address" class="form-input" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="city">City *</label>
                            <input type="text" id="city" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="zipCode">ZIP Code *</label>
                            <input type="text" id="zipCode" class="form-input" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="petInterest">Which pet are you interested in? *</label>
                        <select id="petInterest" class="form-select" required>
                            <option value="">Select a pet</option>
                            <option value="max">Max (Golden Retriever Mix)</option>
                            <option value="luna">Luna (Domestic Shorthair)</option>
                            <option value="buddy">Buddy (Beagle Mix)</option>
                            <option value="simba">Simba (Maine Coon Mix)</option>
                            <option value="daisy">Daisy (Golden Retriever)</option>
                            <option value="coco">Coco (Rabbit)</option>
                            <option value="other">Other/Not Sure Yet</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="petExperience">Previous Pet Experience *</label>
                        <select id="petExperience" class="form-select" required>
                            <option value="">Select experience level</option>
                            <option value="first-time">First-time pet owner</option>
                            <option value="some-experience">Some experience with pets</option>
                            <option value="experienced">Experienced pet owner</option>
                            <option value="professional">Professional experience</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="houseType">Type of Residence *</label>
                        <select id="houseType" class="form-select" required>
                            <option value="">Select residence type</option>
                            <option value="house">House with yard</option>
                            <option value="apartment">Apartment/Condo</option>
                            <option value="townhouse">Townhouse</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="additionalInfo">Additional Information</label>
                        <textarea id="additionalInfo" class="form-textarea" placeholder="Tell us about your home, family, lifestyle, and why you want to adopt..."></textarea>
                    </div>
                    
                    <div class="form-checkbox">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">I agree to the <a href="#">Adoption Terms and Conditions</a> and understand that completing this form does not guarantee adoption approval. *</label>
                    </div>
                    
                    <button type="submit" class="form-submit">Submit Adoption Application</button>
                </form>
            </div>
        </section>
        
        <!-- Success Stories -->
        <section class="success-stories">
            <div class="stories-container">
                <h2 class="section-title">Happy Adoption Stories</h2>
                <p class="section-subtitle">Read about the wonderful matches we've made between pets and their forever families.</p>
                
                <div class="stories-grid">
                    <!-- Story 1 -->
                    <div class="story-card">
                        <div class="story-image" style="background-image: url('https://images.unsplash.com/photo-1583512603805-3cc6b41f3edb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=880&q=80');"></div>
                        <div class="story-content">
                            <h3>Charlie's New Beginning</h3>
                            <p>"We adopted Charlie six months ago, and he's brought so much joy to our family. The adoption process was smooth, and the Pawfect Care team provided excellent support."</p>
                            <p class="story-author">- The Johnson Family</p>
                        </div>
                    </div>
                    
                    <!-- Story 2 -->
                    <div class="story-card">
                        <div class="story-image" style="background-image: url('https://images.unsplash.com/photo-1591160690555-5debfba289f0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=764&q=80');"></div>
                        <div class="story-content">
                            <h3>Mittens Found Her Home</h3>
                            <p>"After losing our senior cat, we weren't sure about adopting again. Mittens chose us at the shelter, and it was the best decision. She's filled our home with love again."</p>
                            <p class="story-author">- Sarah & Michael</p>
                        </div>
                    </div>
                    
                    <!-- Story 3 -->
                    <div class="story-card">
                        <div class="story-image" style="background-image: url('https://images.unsplash.com/photo-1561037404-61cd46aa615b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                        <div class="story-content">
                            <h3>Buddy's Second Chance</h3>
                            <p>"Buddy was a senior dog who needed a quiet home. As retirees, we could provide that. He's been with us for a year now and is the perfect companion for our daily walks."</p>
                            <p class="story-author">- Robert & Margaret</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Ready to Meet Your New Best Friend?</h2>
                <p>Visit our shelter or schedule a virtual meeting to meet our adorable pets waiting for their forever homes.</p>
                <a href="contact.php" class="cta-button">Schedule a Visit</a>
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
    
    <!-- Pet Modal -->
    <div class="pet-modal" id="petModal">
        <div class="pet-modal-content">
            <div class="pet-modal-header">
                <h3 id="modalPetName">Pet Name</h3>
                <button class="close-modal" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="pet-modal-body">
                <div class="pet-modal-image" id="modalPetImage"></div>
                
                <div class="pet-modal-info">
                    <div class="info-item">
                        <h4>Breed</h4>
                        <p id="modalPetBreed">Breed information</p>
                    </div>
                    <div class="info-item">
                        <h4>Age</h4>
                        <p id="modalPetAge">Age information</p>
                    </div>
                    <div class="info-item">
                        <h4>Gender</h4>
                        <p id="modalPetGender">Gender information</p>
                    </div>
                    <div class="info-item">
                        <h4>Status</h4>
                        <p id="modalPetStatus">Status information</p>
                    </div>
                </div>
                
                <div class="pet-modal-description">
                    <h4>About Me</h4>
                    <p id="modalPetDescription">Detailed description of the pet will appear here.</p>
                </div>
                
                <div class="pet-modal-description">
                    <h4>Care Requirements</h4>
                    <p id="modalPetCare">Information about care requirements will appear here.</p>
                </div>
                
                <div class="pet-modal-actions">
                    <button class="pet-btn primary" id="modalAdoptBtn">Adopt Me</button>
                    <button class="pet-btn secondary" id="modalCloseBtn">Close</button>
                </div>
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
        
        // Random mascot messages for adoption page
        function getRandomMascotMessage() {
            const messages = [
                "Adopt, don't shop!",
                "Give a pet a forever home!",
                "Pets bring so much joy!",
                "Consider adopting a senior pet!",
                "All pets deserve love!",
                "Meet our adorable pets!",
                "Change a pet's life today!",
                "Love is adopting a rescue!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Pet data for modal
        const petsData = {
            max: {
                name: "Max",
                breed: "Golden Retriever Mix",
                age: "2 years",
                gender: "Male",
                status: "Available",
                image: "https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=962&q=80",
                description: "Max is a friendly and energetic golden retriever mix who was found as a stray. He has been with us for 3 months and has shown himself to be incredibly smart and trainable. Max loves playing fetch, going for long walks, and cuddling on the couch after a day of adventure.",
                care: "Max would do best in an active home with a yard. He requires daily exercise and mental stimulation. He's good with kids and other dogs, but should be introduced to cats slowly. He's house trained, knows basic commands, and is up to date on all vaccinations."
            },
            luna: {
                name: "Luna",
                breed: "Domestic Shorthair",
                age: "1 year",
                gender: "Female",
                status: "Available",
                image: "https://images.unsplash.com/photo-1513360371669-4adf3dd7dff8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80",
                description: "Luna is a sweet and affectionate tabby cat who was surrendered when her previous owner moved overseas. She's been with us for 2 months and has shown herself to be a gentle soul who loves attention. Luna enjoys lounging in sunny spots, playing with feather toys, and getting gentle chin scratches.",
                care: "Luna would thrive in a calm home environment. She's litter trained, spayed, and up to date on vaccinations. She gets along well with other cats but would prefer a home without dogs. She's an indoor-only cat who would enjoy a cat tree for climbing and window perches for bird watching."
            },
            buddy: {
                name: "Buddy",
                breed: "Beagle Mix",
                age: "4 years",
                gender: "Male",
                status: "Reserved",
                image: "https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=694&q=80",
                description: "Buddy is a gentle and loyal beagle mix who came to us from another shelter that was overcrowded. He's been with us for 1 month and has proven to be a wonderful companion. Buddy has a great nose for adventure but is equally happy relaxing at home with his favorite humans.",
                care: "Buddy would do well in a home with a securely fenced yard. He's leash trained and knows basic commands. Due to his beagle heritage, he has a strong sense of smell and should always be leashed or in a secure area. He's good with other dogs and would make a great companion for an active individual or family."
            },
            simba: {
                name: "Simba",
                breed: "Maine Coon Mix",
                age: "3 years",
                gender: "Male",
                status: "Available",
                image: "https://images.unsplash.com/photo-1533738363-b7f9aef128ce?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80",
                description: "Simba is a majestic Maine Coon mix with a luxurious fluffy coat. He was found as a stray and has been with us for 6 weeks. Despite his regal appearance, Simba is a gentle giant who loves attention. He enjoys being brushed, playing with interactive toys, and watching the world from a high perch.",
                care: "Simba requires regular grooming due to his long fur. He's neutered, litter trained, and up to date on vaccinations. He would do best in a home without young children who might pull his fur. He's generally good with other cats but hasn't been tested with dogs. A cat tree and regular play sessions would keep him happy."
            },
            daisy: {
                name: "Daisy",
                breed: "Golden Retriever",
                age: "5 years",
                gender: "Female",
                status: "Available",
                image: "https://images.unsplash.com/photo-1568572933382-74d440642117?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80",
                description: "Daisy is a gentle senior golden retriever who was surrendered when her elderly owner could no longer care for her. She's been with us for 2 months and has shown herself to be the sweetest soul. Daisy enjoys short walks, belly rubs, and quiet afternoons napping in comfy spots.",
                care: "Daisy would love a quiet home where she can enjoy her golden years. She has some arthritis, so she needs a home without stairs and soft bedding. She's house trained, knows basic commands, and gets along well with other dogs and cats. She would make a wonderful companion for a retired couple or someone with a calm lifestyle."
            },
            coco: {
                name: "Coco",
                breed: "Rabbit",
                age: "6 months",
                gender: "Female",
                status: "Available",
                image: "https://images.unsplash.com/photo-1551020327-0309f5c10c73?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80",
                description: "Coco is an adorable mini lop rabbit who was surrendered when her previous owner's living situation changed. She's been with us for 1 month and has shown herself to be a curious and gentle bunny. Coco enjoys hopping around in safe spaces, chewing on appropriate toys, and receiving gentle pets.",
                care: "Coco is litter trained and would need a spacious indoor enclosure or rabbit-proofed room. She requires a diet of hay, fresh vegetables, and limited pellets. She would do best in a home without other pets or with proper introductions. Regular veterinary checkups are important for her health."
            }
        };
        
        // Modal elements
        const petModal = document.getElementById('petModal');
        const closeModal = document.getElementById('closeModal');
        const modalCloseBtn = document.getElementById('modalCloseBtn');
        const modalAdoptBtn = document.getElementById('modalAdoptBtn');
        
        document.addEventListener('DOMContentLoaded', function() {
            // Filter pets
            const filterButtons = document.querySelectorAll('.filter-btn');
            const petCards = document.querySelectorAll('.pet-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Show/hide cards based on filter
                    petCards.forEach(card => {
                        const category = card.getAttribute('data-category');
                        const status = card.getAttribute('data-status');
                        
                        if (filterValue === 'all') {
                            card.style.display = 'block';
                        } else if (filterValue === 'available' && status === 'available') {
                            card.style.display = 'block';
                        } else if (category === filterValue) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
            
            // Pet card button click events
            const petButtons = document.querySelectorAll('.pet-btn');
            petButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const petId = this.getAttribute('data-pet');
                    const isPrimary = this.classList.contains('primary');
                    
                    if (isPrimary) {
                        // "Adopt Me" button clicked
                        if (petId === 'buddy') {
                            alert("Buddy is currently reserved for another family. Please consider one of our other wonderful pets!");
                        } else {
                            // Scroll to adoption form and pre-select the pet
                            document.getElementById('petInterest').value = petId;
                            document.getElementById('adoptionForm').scrollIntoView({ behavior: 'smooth' });
                        }
                    } else {
                        // "Learn More" button clicked - open modal
                        openPetModal(petId);
                    }
                });
            });
            
            // Form submission
            document.getElementById('adoptionForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get selected pet
                const petSelect = document.getElementById('petInterest');
                const selectedPet = petSelect.value;
                let petName = "a pet";
                
                if (selectedPet !== "other" && selectedPet !== "") {
                    petName = petsData[selectedPet].name;
                }
                
                // Show success message
                alert(`Thank you for your adoption application for ${petName}! Our adoption team will review your application and contact you within 3-5 business days.`);
                
                // Reset form
                this.reset();
            });
            
            // Modal close buttons
            closeModal.addEventListener('click', () => {
                petModal.classList.remove('active');
            });
            
            modalCloseBtn.addEventListener('click', () => {
                petModal.classList.remove('active');
            });
            
            modalAdoptBtn.addEventListener('click', () => {
                petModal.classList.remove('active');
                // Scroll to adoption form
                document.getElementById('adoptionForm').scrollIntoView({ behavior: 'smooth' });
            });
            
            // Close modal when clicking outside
            petModal.addEventListener('click', (e) => {
                if (e.target === petModal) {
                    petModal.classList.remove('active');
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
        
        function openPetModal(petId) {
            const pet = petsData[petId];
            
            if (!pet) return;
            
            // Set modal content
            document.getElementById('modalPetName').textContent = pet.name;
            document.getElementById('modalPetBreed').textContent = pet.breed;
            document.getElementById('modalPetAge').textContent = pet.age;
            document.getElementById('modalPetGender').textContent = pet.gender;
            document.getElementById('modalPetStatus').textContent = pet.status;
            document.getElementById('modalPetDescription').textContent = pet.description;
            document.getElementById('modalPetCare').textContent = pet.care;
            
            // Set image
            const modalImage = document.getElementById('modalPetImage');
            modalImage.style.backgroundImage = `url('${pet.image}')`;
            
            // Update adopt button if pet is reserved
            if (pet.status === "Reserved") {
                modalAdoptBtn.textContent = "Currently Reserved";
                modalAdoptBtn.disabled = true;
                modalAdoptBtn.style.opacity = "0.7";
            } else {
                modalAdoptBtn.textContent = "Adopt Me";
                modalAdoptBtn.disabled = false;
                modalAdoptBtn.style.opacity = "1";
            }
            
            // Show modal
            petModal.classList.add('active');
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