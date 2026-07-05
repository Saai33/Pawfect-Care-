<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Pawfect Care</title>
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

        /* ====== CONTACT SECTION ====== */
        .contact {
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

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 80px;
        }

        /* Contact Information */
        .contact-info {
            background-color: var(--peach);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 20px var(--shadow);
        }

        .contact-info h3 {
            color: var(--brown);
            font-size: 1.8rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-icon {
            width: 60px;
            height: 60px;
            background-color: var(--pink);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .info-content h4 {
            color: var(--brown);
            margin-bottom: 8px;
            font-size: 1.2rem;
        }

        .info-content p {
            color: var(--light-brown);
            line-height: 1.6;
        }

        .info-content a {
            color: var(--pink);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .info-content a:hover {
            color: var(--brown);
            text-decoration: underline;
        }

        .business-hours {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid rgba(139, 115, 85, 0.2);
        }

        .hours-table {
            width: 100%;
        }

        .hours-table tr {
            border-bottom: 1px solid rgba(139, 115, 85, 0.1);
        }

        .hours-table tr:last-child {
            border-bottom: none;
        }

        .hours-table td {
            padding: 12px 0;
            color: var(--light-brown);
        }

        .hours-table td:first-child {
            font-weight: 600;
            color: var(--brown);
        }

        /* Contact Form */
        .contact-form-container {
            background-color: var(--white);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 20px var(--shadow);
        }

        .contact-form-container h3 {
            color: var(--brown);
            font-size: 1.8rem;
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

        /* ====== MAP SECTION ====== */
        .map-section {
            padding: 60px 20px;
            background-color: var(--peach);
        }

        .map-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .map-wrapper {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px var(--shadow);
            height: 400px;
            background-color: var(--white);
            position: relative;
        }

        .map-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(255, 214, 185, 0.9), rgba(255, 214, 185, 0.9)), url('https://images.unsplash.com/photo-1543466835-00a7907e9de1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px;
        }

        .map-placeholder i {
            font-size: 4rem;
            color: var(--pink);
            margin-bottom: 20px;
        }

        .map-placeholder h3 {
            color: var(--brown);
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .map-placeholder p {
            color: var(--light-brown);
            max-width: 500px;
            margin-bottom: 20px;
        }

        .map-btn {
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

        .map-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
        }

        /* ====== FAQ SECTION ====== */
        .faq {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background-color: var(--white);
            border-radius: 15px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px var(--shadow);
            transition: all 0.3s ease;
        }

        .faq-item.active {
            box-shadow: 0 10px 20px var(--shadow);
        }

        .faq-question {
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            background-color: var(--white);
            transition: background-color 0.3s ease;
        }

        .faq-item.active .faq-question {
            background-color: var(--peach);
        }

        .faq-question h4 {
            color: var(--brown);
            font-size: 1.2rem;
            margin: 0;
        }

        .faq-toggle {
            color: var(--pink);
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-toggle {
            transform: rotate(45deg);
        }

        .faq-answer {
            padding: 0 30px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-item.active .faq-answer {
            padding: 0 30px 25px;
            max-height: 500px;
        }

        .faq-answer p {
            color: var(--light-brown);
            line-height: 1.6;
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
            
            .contact-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .info-item {
                flex-direction: column;
                align-items: center;
                text-align: center;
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
                        <li><a href="pet-care-services.php"><i class="fas fa-heart"></i> Pet Care</a></li>
                        <li><a href="pet-shop.php"><i class="fas fa-shopping-cart"></i> Shop</a></li>
                        <li><a href="adoption.php"><i class="fas fa-dog"></i> Adoption</a></li>
                        <li><a href="blog.php"><i class="fas fa-blog"></i> Blog</a></li>
                        <li><a href="about.php"><i class="fas fa-users"></i> About</a></li>
                        <li><a href="contact.php" class="active"><i class="fas fa-address-book"></i> Contact</a></li>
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
            <div class="mascot-talk" id="mascotTalk">We're here to help!</div>
        </div>
        
        <!-- Page Hero -->
        <section class="page-hero">
            <div class="page-hero-content">
                <h1>Get in Touch</h1>
                <p>Have questions about our services, need to schedule an appointment, or just want to chat about your pet's needs? We're here to help!</p>
            </div>
        </section>
        
        <!-- Contact Section -->
        <section class="contact">
            <h2 class="section-title">Contact Information</h2>
            <p class="section-subtitle">Reach out to us through any of these channels or fill out the contact form below.</p>
            
            <div class="contact-container">
                <!-- Contact Information -->
                <div class="contact-info">
                    <h3>Our Contact Details</h3>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Visit Our Location</h4>
                            <p>123 Pet Street<br>Animal City, AC 12345<br>United States</p>
                            <a href="#map-section" class="map-link">View on Map</a>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <h4>Call Us</h4>
                            <p>Main: <a href="tel:+11234567890">(123) 456-7890</a><br>Emergency: <a href="tel:+11234567891">(123) 456-7891</a><br>Fax: (123) 456-7892</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h4>Email Us</h4>
                            <p>General Inquiries: <a href="mailto:info@pawfectcare.com">info@pawfectcare.com</a><br>Appointments: <a href="mailto:appointments@pawfectcare.com">appointments@pawfectcare.com</a><br>Support: <a href="mailto:support@pawfectcare.com">support@pawfectcare.com</a></p>
                        </div>
                    </div>
                    
                    <div class="business-hours">
                        <h4 style="color: var(--brown); margin-bottom: 20px; text-align: center;">Business Hours</h4>
                        <table class="hours-table">
                            <tr>
                                <td>Monday - Friday</td>
                                <td>8:00 AM - 8:00 PM</td>
                            </tr>
                            <tr>
                                <td>Saturday</td>
                                <td>9:00 AM - 6:00 PM</td>
                            </tr>
                            <tr>
                                <td>Sunday</td>
                                <td>10:00 AM - 4:00 PM</td>
                            </tr>
                            <tr>
                                <td>Emergency Services</td>
                                <td>24/7 Available</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="contact-form-container">
                    <h3>Send Us a Message</h3>
                    <form id="contactForm">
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
                                <label class="form-label" for="phone">Phone Number</label>
                                <input type="tel" id="phone" class="form-input">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="subject">Subject *</label>
                            <select id="subject" class="form-select" required>
                                <option value="">Select a subject</option>
                                <option value="appointment">Schedule an Appointment</option>
                                <option value="grooming">Grooming Services</option>
                                <option value="veterinary">Veterinary Services</option>
                                <option value="boarding">Boarding & Daycare</option>
                                <option value="training">Training & Behavior</option>
                                <option value="adoption">Pet Adoption</option>
                                <option value="products">Product Inquiry</option>
                                <option value="feedback">Feedback & Suggestions</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="petType">Pet Type (if applicable)</label>
                            <select id="petType" class="form-select">
                                <option value="">Select pet type</option>
                                <option value="dog">Dog</option>
                                <option value="cat">Cat</option>
                                <option value="bird">Bird</option>
                                <option value="small">Small Pet</option>
                                <option value="multiple">Multiple Pets</option>
                                <option value="none">Not applicable</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="message">Your Message *</label>
                            <textarea id="message" class="form-textarea" placeholder="Please provide details about your inquiry..." required></textarea>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 10px;">
                            <label class="form-label">Preferred Contact Method</label>
                            <div style="display: flex; gap: 20px; margin-top: 10px;">
                                <label style="color: var(--light-brown);">
                                    <input type="radio" name="contactMethod" value="email" checked> Email
                                </label>
                                <label style="color: var(--light-brown);">
                                    <input type="radio" name="contactMethod" value="phone"> Phone
                                </label>
                                <label style="color: var(--light-brown);">
                                    <input type="radio" name="contactMethod" value="either"> Either
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="form-submit">Send Message</button>
                    </form>
                </div>
            </div>
        </section>
        
        <!-- Map Section -->
        <section class="map-section" id="map-section">
            <div class="map-container">
                <h2 class="section-title">Find Our Location</h2>
                <p class="section-subtitle">Visit us at our conveniently located pet care center with ample parking and easy access.</p>
                
                <div class="map-wrapper">
                    <div class="map-placeholder">
                        <i class="fas fa-map-marked-alt"></i>
                        <h3>Our Location</h3>
                        <p>123 Pet Street, Animal City, AC 12345. We're located in the heart of Animal City, just off Main Street with plenty of parking available.</p>
                        <button class="map-btn" id="getDirections">Get Directions</button>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-top: 30px; flex-wrap: wrap; gap: 20px;">
                    <div style="background-color: var(--white); padding: 20px; border-radius: 15px; flex: 1; min-width: 250px; box-shadow: 0 5px 15px var(--shadow);">
                        <h4 style="color: var(--brown); margin-bottom: 10px;"><i class="fas fa-parking" style="color: var(--pink); margin-right: 10px;"></i> Parking</h4>
                        <p style="color: var(--light-brown);">Free dedicated parking lot with 50+ spaces, including accessible parking near the entrance.</p>
                    </div>
                    <div style="background-color: var(--white); padding: 20px; border-radius: 15px; flex: 1; min-width: 250px; box-shadow: 0 5px 15px var(--shadow);">
                        <h4 style="color: var(--brown); margin-bottom: 10px;"><i class="fas fa-bus" style="color: var(--pink); margin-right: 10px;"></i> Public Transport</h4>
                        <p style="color: var(--light-brown);">Bus routes 12, 24, and 36 stop within a 5-minute walk from our location.</p>
                    </div>
                    <div style="background-color: var(--white); padding: 20px; border-radius: 15px; flex: 1; min-width: 250px; box-shadow: 0 5px 15px var(--shadow);">
                        <h4 style="color: var(--brown); margin-bottom: 10px;"><i class="fas fa-dog" style="color: var(--pink); margin-right: 10px;"></i> Pet Amenities</h4>
                        <p style="color: var(--light-brown);">Outdoor relief area with waste stations and water available for visiting pets.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- FAQ Section -->
        <section class="faq">
            <div class="faq-container">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Find quick answers to common questions about our services and policies.</p>
                
                <div class="faq-content">
                    <!-- FAQ Item 1 -->
                    <div class="faq-item" id="faq1">
                        <div class="faq-question">
                            <h4>What should I bring for my pet's first visit?</h4>
                            <div class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>For your pet's first visit, please bring any previous medical records, a list of current medications, and your pet's vaccination history. If your pet is on a special diet, bring a sample of their food. For dogs, please bring them on a leash, and for cats, use a secure carrier.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 2 -->
                    <div class="faq-item" id="faq2">
                        <div class="faq-question">
                            <h4>Do you offer emergency veterinary services?</h4>
                            <div class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, we provide 24/7 emergency veterinary services. For after-hours emergencies, please call our emergency line at (123) 456-7891. Our emergency team includes experienced veterinarians and veterinary technicians who are trained to handle urgent medical situations.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 3 -->
                    <div class="faq-item" id="faq3">
                        <div class="faq-question">
                            <h4>How far in advance should I book grooming appointments?</h4>
                            <div class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>We recommend booking grooming appointments 2-3 weeks in advance, especially during peak seasons (spring and before major holidays). However, we do our best to accommodate last-minute requests when possible. You can check our online booking system for same-day availability.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 4 -->
                    <div class="faq-item" id="faq4">
                        <div class="faq-question">
                            <h4>What is your cancellation policy?</h4>
                            <div class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>We require 24 hours notice for cancellations or rescheduling of appointments. For grooming and boarding services, we require 48 hours notice. Late cancellations or no-shows may be subject to a fee. We understand emergencies happen, so please call us as soon as possible if you need to cancel.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 5 -->
                    <div class="faq-item" id="faq5">
                        <div class="faq-question">
                            <h4>Do you offer payment plans for veterinary care?</h4>
                            <div class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </div>
                        </div>
                        <div class="faq-answer">
                            <p>We offer several payment options including cash, credit/debit cards, and pet insurance. We also work with third-party financing companies like CareCredit that offer payment plans for veterinary expenses. Please ask our reception team for details about financing options during your visit.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Ready to Schedule a Visit?</h2>
                <p>Book an appointment online or give us a call to discuss your pet's needs with our care team.</p>
                <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                    <a href="tel:+11234567890" class="cta-button"><i class="fas fa-phone"></i> Call Now</a>
                    <button class="cta-button" id="bookOnlineBtn" style="background-color: transparent; border: 2px solid var(--peach);"><i class="fas fa-calendar-check"></i> Book Online</button>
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
        
        // Random mascot messages for contact page
        function getRandomMascotMessage() {
            const messages = [
                "We're here to help!",
                "Contact us anytime!",
                "Need to book an appointment?",
                "We answer questions quickly!",
                "Visit our location!",
                "Emergency services available!",
                "Check our FAQ section!",
                "We love hearing from pet parents!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // FAQ functionality
        document.addEventListener('DOMContentLoaded', function() {
            // FAQ toggle functionality
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                const toggle = item.querySelector('.faq-toggle');
                
                question.addEventListener('click', () => {
                    // Close all other FAQ items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item && otherItem.classList.contains('active')) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Toggle current item
                    item.classList.toggle('active');
                });
                
                toggle.addEventListener('click', (e) => {
                    e.stopPropagation(); // Prevent double trigger from question click
                    
                    // Close all other FAQ items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item && otherItem.classList.contains('active')) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Toggle current item
                    item.classList.toggle('active');
                });
            });
            
            // Contact form submission
            document.getElementById('contactForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get form data
                const firstName = document.getElementById('firstName').value;
                const subject = document.getElementById('subject').options[document.getElementById('subject').selectedIndex].text;
                
                // Show success message
                alert(`Thank you, ${firstName}! Your message about "${subject}" has been sent. Our team will respond within 24 hours.`);
                
                // Reset form
                this.reset();
            });
            
            // Get directions button
            document.getElementById('getDirections').addEventListener('click', function() {
                alert('In a real implementation, this would open Google Maps or another mapping service with directions to our location.');
            });
            
            // Book online button
            document.getElementById('bookOnlineBtn').addEventListener('click', function() {
                alert('In a real implementation, this would open our online booking system or calendar.');
            });
            
            // Map link in contact info
            const mapLinks = document.querySelectorAll('.map-link');
            mapLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.getElementById('map-section').scrollIntoView({ behavior: 'smooth' });
                });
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
</head>
</html>