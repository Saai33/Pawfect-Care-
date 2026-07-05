<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pawfect Care</title>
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
            background-image: url('https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-blend-mode: overlay;
            background-color: rgba(255, 248, 240, 0.9);
        }

        .page-wrapper {
            flex: 1;
            position: relative;
            overflow-x: hidden;
            backdrop-filter: blur(2px);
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

        /* ====== REGISTER SECTION ====== */
        .register-section {
            padding: 80px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 200px);
        }

        .register-wrapper {
            display: flex;
            max-width: 1100px;
            width: 100%;
            background-color: var(--white);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(139, 115, 85, 0.2);
            overflow: hidden;
            min-height: 550px;
        }

        .register-image {
            flex: 1;
            background: linear-gradient(rgba(139, 115, 85, 0.8), rgba(168, 140, 108, 0.9)), 
                        url('https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1262&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: var(--white);
            text-align: center;
        }

        .register-image h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--white);
        }

        .register-image p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 400px;
            margin-bottom: 30px;
        }

        .benefits-list {
            text-align: left;
            margin-top: 20px;
        }

        .benefits-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .benefits-list i {
            color: var(--pink);
        }

        .register-container {
            flex: 1.2;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
            max-height: 550px;
        }

        .register-header {
            margin-bottom: 30px;
        }

        .register-header h1 {
            font-size: 2.5rem;
            color: var(--brown);
            margin-bottom: 10px;
        }

        .register-header p {
            color: var(--light-brown);
            font-size: 1.1rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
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

        .terms-agreement {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 25px 0;
        }

        .terms-agreement input {
            margin-top: 5px;
            accent-color: var(--pink);
        }

        .terms-agreement label {
            color: var(--light-brown);
            cursor: pointer;
        }

        .terms-agreement a {
            color: var(--pink);
            text-decoration: none;
            font-weight: 600;
        }

        .terms-agreement a:hover {
            text-decoration: underline;
        }

        .register-button {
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
            margin-bottom: 20px;
        }

        .register-button:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: var(--light-brown);
        }

        .login-link a {
            color: var(--pink);
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
        }

        .login-link a:hover {
            text-decoration: underline;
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

        /* ====== PASSWORD STRENGTH ====== */
        .password-strength {
            height: 5px;
            margin-top: 10px;
            border-radius: 5px;
            background-color: #eee;
            overflow: hidden;
        }

        .strength-meter {
            height: 100%;
            width: 0;
            border-radius: 5px;
            transition: all 0.3s ease;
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
            
            .register-wrapper {
                flex-direction: column;
                max-width: 450px;
            }
            
            .register-image {
                padding: 30px 20px;
            }
            
            .register-image h2 {
                font-size: 2rem;
            }
            
            .register-container {
                padding: 30px 20px;
                max-height: none;
            }
            
            .register-header h1 {
                font-size: 2rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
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
            <div class="mascot-talk" id="mascotTalk">Join our pet-loving community!</div>
        </div>
        
        <!-- Register Section -->
        <section class="register-section">
            <div class="register-wrapper">
                <!-- Register Image Side -->
                <div class="register-image">
                    <h2>Join Our Community!</h2>
                    <p>Create your Pawfect Care account to access exclusive features and manage all your pet's needs in one place.</p>
                    
                    <div class="benefits-list">
                        <li><i class="fas fa-check-circle"></i> Manage pet appointments</li>
                        <li><i class="fas fa-check-circle"></i> Track pet health records</li>
                        <li><i class="fas fa-check-circle"></i> Shop premium pet products</li>
                        <li><i class="fas fa-check-circle"></i> Book grooming services</li>
                        <li><i class="fas fa-check-circle"></i> Access exclusive discounts</li>
                    </div>
                    
                    <div style="margin-top: 30px; font-size: 4rem; color: var(--white);">
                        <i class="fas fa-paw"></i>
                    </div>
                </div>
                
                <!-- Register Form Side -->
                <div class="register-container">
                    <div class="register-header">
                        <h1>Create Account</h1>
                        <p>Fill in your details to get started</p>
                    </div>
                    
                    <form id="registerForm">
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
                        
                        <div class="form-group">
                            <label for="petType">Primary Pet Type *</label>
                            <div class="input-with-icon">
                                <i class="fas fa-paw"></i>
                                <select id="petType" name="petType" required>
                                    <option value="">Select your pet type</option>
                                    <option value="dog">Dog</option>
                                    <option value="cat">Cat</option>
                                    <option value="bird">Bird</option>
                                    <option value="fish">Fish</option>
                                    <option value="small-animal">Small Animal</option>
                                    <option value="reptile">Reptile</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="error-message" id="petTypeError" style="display: none;">
                                <i class="fas fa-exclamation-circle"></i> Please select your pet type
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password" name="password" placeholder="Create a strong password" required>
                            </div>
                            <div class="error-message" id="passwordError" style="display: none;">
                                <i class="fas fa-exclamation-circle"></i> Password must be at least 8 characters
                            </div>
                            <div class="password-strength">
                                <div class="strength-meter" id="passwordStrength"></div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password *</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required>
                            </div>
                            <div class="error-message" id="confirmPasswordError" style="display: none;">
                                <i class="fas fa-exclamation-circle"></i> Passwords do not match
                            </div>
                        </div>
                        
                        <div class="terms-agreement">
                            <input type="checkbox" id="terms" name="terms" required>
                            <label for="terms">
                                I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a> *
                            </label>
                        </div>
                        <div class="error-message" id="termsError" style="display: none; margin-top: -15px; margin-bottom: 15px;">
                            <i class="fas fa-exclamation-circle"></i> You must agree to the terms and conditions
                        </div>
                        
                        <div class="terms-agreement">
                            <input type="checkbox" id="newsletter" name="newsletter">
                            <label for="newsletter">
                                Subscribe to our newsletter for pet care tips and exclusive offers
                            </label>
                        </div>
                        
                        <button type="submit" class="register-button" id="registerButton">Create Account</button>
                        
                        <div class="login-link">
                            Already have an account? <a href="login.php">Login here</a>
                        </div>
                    </form>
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
        
        // Random mascot messages for register page
        function getRandomMascotMessage() {
            const messages = [
                "Welcome to our pet community!",
                "We're excited to have you!",
                "Your pets will love it here!",
                "Let's create your account!",
                "Join our pet-loving family!",
                "Best decision for your pets!",
                "Register for exclusive benefits!",
                "We care for your pets like family!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthMeter = document.getElementById('passwordStrength');
            let strength = 0;
            
            // Check password length
            if (password.length >= 8) strength += 25;
            
            // Check for lowercase letters
            if (/[a-z]/.test(password)) strength += 25;
            
            // Check for uppercase letters
            if (/[A-Z]/.test(password)) strength += 25;
            
            // Check for numbers and special characters
            if (/[0-9]/.test(password)) strength += 15;
            if (/[^A-Za-z0-9]/.test(password)) strength += 10;
            
            // Update strength meter
            strengthMeter.style.width = `${strength}%`;
            
            // Update color based on strength
            if (strength < 50) {
                strengthMeter.style.backgroundColor = '#dc3545'; // Red
            } else if (strength < 75) {
                strengthMeter.style.backgroundColor = '#ffc107'; // Yellow
            } else {
                strengthMeter.style.backgroundColor = '#28a745'; // Green
            }
        });
        
        // Form submission - SIMPLIFIED VERSION
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear all previous errors
            clearAllErrors();
            
            // Get form values
            const firstName = document.getElementById('firstName').value.trim();
            const lastName = document.getElementById('lastName').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const petType = document.getElementById('petType').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const terms = document.getElementById('terms').checked;
            
            let isValid = true;
            
            // Validate First Name
            if (!firstName) {
                showError('firstName', 'Please enter your first name');
                isValid = false;
            }
            
            // Validate Last Name
            if (!lastName) {
                showError('lastName', 'Please enter your last name');
                isValid = false;
            }
            
            // Validate Email
            if (!email) {
                showError('email', 'Please enter your email address');
                isValid = false;
            } else {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    showError('email', 'Please enter a valid email address');
                    isValid = false;
                }
            }
            
            // Validate Phone (simple validation)
            if (!phone) {
                showError('phone', 'Please enter your phone number');
                isValid = false;
            }
            
            // Validate Pet Type
            if (!petType) {
                showError('petType', 'Please select your pet type');
                isValid = false;
            }
            
            // Validate Password
            if (!password) {
                showError('password', 'Please enter a password');
                isValid = false;
            } else if (password.length < 8) {
                showError('password', 'Password must be at least 8 characters long');
                isValid = false;
            }
            
            // Validate Confirm Password
            if (!confirmPassword) {
                showError('confirmPassword', 'Please confirm your password');
                isValid = false;
            } else if (password !== confirmPassword) {
                showError('confirmPassword', 'Passwords do not match');
                isValid = false;
            }
            
            // Validate Terms
            if (!terms) {
                showError('terms', 'You must agree to the Terms of Service and Privacy Policy');
                isValid = false;
            }
            
            // If validation fails, stop here
            if (!isValid) {
                showMessage('Please fix the errors in the form', 'error');
                return;
            }
            
            // Disable button and show loading
            const registerButton = document.getElementById('registerButton');
            const originalText = registerButton.textContent;
            registerButton.textContent = 'Creating Account...';
            registerButton.disabled = true;
            
            // Simulate registration process
            setTimeout(() => {
                // Save user data to localStorage
                const userData = {
                    firstName: firstName,
                    lastName: lastName,
                    email: email,
                    phone: phone,
                    petType: petType.charAt(0).toUpperCase() + petType.slice(1),
                    registeredAt: new Date().toISOString(),
                    newsletter: document.getElementById('newsletter').checked
                };
                
                localStorage.setItem('pawfectCareUser', JSON.stringify(userData));
                localStorage.setItem('pawfectCareUserEmail', email);
                
                // Show success message
                showMessage(`Registration successful! Welcome ${firstName}!`, 'success');
                
                // Reset button
                registerButton.textContent = originalText;
                registerButton.disabled = false;
                
                // Redirect to profile page after 2 seconds
                setTimeout(() => {
                    window.location.href = 'profile.php';
                }, 2000);
                
            }, 1500);
        });
        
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
                <div style="position: fixed; top: 100px; left: 50%; transform: translateX(-50%); 
                           background-color: ${type === 'error' ? '#f8d7da' : type === 'success' ? '#d1e7dd' : '#cff4fc'}; 
                           color: ${type === 'error' ? '#721c24' : type === 'success' ? '#0f5132' : '#055160'}; 
                           padding: 15px 25px; border-radius: 10px; 
                           border: 1px solid ${type === 'error' ? '#f5c6cb' : type === 'success' ? '#badbcc' : '#b6effb'};
                           box-shadow: 0 5px 15px rgba(0,0,0,0.1); z-index: 3000; font-weight: 600; max-width: 500px;">
                    <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}"></i>
                    ${message}
                </div>
            `;
            
            document.body.appendChild(messageDiv);
            
            // Remove message after 5 seconds
            setTimeout(() => {
                messageDiv.remove();
            }, 5000);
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
        });
    </script>
</body>
</html>