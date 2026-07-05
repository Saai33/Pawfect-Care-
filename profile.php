<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Pawfect Care</title>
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
            --green: #4CAF50;
            --blue: #2196F3;
            --yellow: #FFC107;
        }

        body {
            background-color: var(--cream);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image: url('https://images.unsplash.com/photo-1518717758536-85ae29035b6d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');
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

        /* ====== PROFILE SECTION ====== */
        .profile-section {
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .profile-header h1 {
            font-size: 2.5rem;
            color: var(--brown);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-header h1 i {
            color: var(--pink);
        }

        .logout-btn {
            background-color: var(--pink);
            color: var(--white);
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        .profile-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }

        /* ====== PROFILE SIDEBAR ====== */
        .profile-sidebar {
            background-color: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px var(--shadow);
            height: fit-content;
        }

        .user-info {
            text-align: center;
            margin-bottom: 30px;
        }

        .user-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pink), var(--rose-gold));
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--white);
            border: 5px solid var(--cream);
        }

        .user-info h2 {
            color: var(--brown);
            margin-bottom: 5px;
            font-size: 1.8rem;
        }

        .user-info p {
            color: var(--light-brown);
            font-size: 1rem;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-item {
            background-color: var(--cream);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--pink);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--light-brown);
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            color: var(--brown);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: var(--pink);
            color: var(--white);
        }

        .sidebar-menu i {
            width: 20px;
            text-align: center;
        }

        /* ====== PROFILE CONTENT ====== */
        .profile-content {
            background-color: var(--white);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 5px 20px var(--shadow);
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

        .tab-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--cream);
            padding-bottom: 20px;
        }

        .tab-header h2 {
            font-size: 2rem;
            color: var(--brown);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .edit-btn {
            background-color: var(--peach);
            color: var(--brown);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .edit-btn:hover {
            background-color: var(--pink);
            color: var(--white);
        }

        /* ====== PERSONAL INFO TAB ====== */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .info-item h3 {
            color: var(--light-brown);
            font-size: 0.9rem;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-item p {
            color: var(--brown);
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* ====== PETS TAB ====== */
        .pets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .pet-card {
            background-color: var(--cream);
            border-radius: 15px;
            padding: 20px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .pet-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px var(--shadow);
            border-color: var(--pink);
        }

        .pet-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .pet-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pink), var(--rose-gold));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--white);
        }

        .pet-info h3 {
            color: var(--brown);
            margin-bottom: 5px;
        }

        .pet-info p {
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        .pet-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            font-size: 0.9rem;
        }

        .pet-detail {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--brown);
        }

        .pet-detail i {
            color: var(--pink);
        }

        .add-pet-btn {
            width: 100%;
            padding: 20px;
            background-color: var(--cream);
            border: 2px dashed var(--light-brown);
            border-radius: 15px;
            color: var(--light-brown);
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .add-pet-btn:hover {
            border-color: var(--pink);
            color: var(--pink);
            background-color: var(--peach);
        }

        /* ====== APPOINTMENTS TAB ====== */
        .appointments-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .appointment-card {
            background-color: var(--cream);
            border-radius: 15px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .appointment-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        .appointment-info h3 {
            color: var(--brown);
            margin-bottom: 5px;
        }

        .appointment-info p {
            color: var(--light-brown);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .appointment-status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-upcoming {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* ====== CART TAB ====== */
        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .cart-item {
            background-color: var(--cream);
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        .cart-item-img {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--pink), var(--rose-gold));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--white);
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-details h3 {
            color: var(--brown);
            margin-bottom: 5px;
        }

        .cart-item-details p {
            color: var(--light-brown);
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .cart-item-price {
            font-weight: 700;
            color: var(--brown);
            font-size: 1.2rem;
        }

        .cart-item-actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--pink);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quantity {
            font-weight: 600;
            color: var(--brown);
        }

        .remove-btn {
            background: none;
            border: none;
            color: var(--light-brown);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .remove-btn:hover {
            color: #dc3545;
        }

        .cart-summary {
            background-color: var(--cream);
            border-radius: 15px;
            padding: 25px;
            margin-top: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: var(--brown);
        }

        .summary-row.total {
            font-size: 1.2rem;
            font-weight: 700;
            border-top: 2px solid var(--rose-gold);
            padding-top: 15px;
            margin-top: 15px;
        }

        .checkout-btn {
            width: 100%;
            padding: 15px;
            background-color: var(--green);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .checkout-btn:hover {
            background-color: #45a049;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        /* ====== WISHLIST TAB ====== */
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .wishlist-item {
            background-color: var(--cream);
            border-radius: 15px;
            padding: 20px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
        }

        .wishlist-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px var(--shadow);
            border-color: var(--pink);
        }

        .wishlist-item-img {
            width: 100%;
            height: 150px;
            background: linear-gradient(135deg, var(--pink), var(--rose-gold));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--white);
            margin-bottom: 15px;
        }

        .wishlist-item h3 {
            color: var(--brown);
            margin-bottom: 10px;
        }

        .wishlist-item p {
            color: var(--light-brown);
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .wishlist-item-price {
            font-weight: 700;
            color: var(--brown);
            font-size: 1.3rem;
            margin-bottom: 15px;
        }

        .wishlist-item-actions {
            display: flex;
            gap: 10px;
        }

        .wishlist-btn {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .add-to-cart-btn {
            background-color: var(--pink);
            color: white;
        }

        .add-to-cart-btn:hover {
            background-color: var(--rose-gold);
        }

        .remove-wishlist-btn {
            background-color: var(--cream);
            color: var(--light-brown);
            border: 1px solid var(--light-brown);
        }

        .remove-wishlist-btn:hover {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        .wishlist-heart {
            position: absolute;
            top: 20px;
            right: 20px;
            color: var(--pink);
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* ====== SETTINGS TAB ====== */
        .settings-form {
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 25px;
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

        .save-btn {
            background-color: var(--pink);
            color: var(--white);
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .save-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px var(--shadow);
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
        @media (max-width: 992px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
            
            .profile-sidebar {
                order: 2;
            }
            
            .profile-content {
                order: 1;
            }
        }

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
            
            .profile-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .pets-grid {
                grid-template-columns: 1fr;
            }
            
            .wishlist-grid {
                grid-template-columns: 1fr;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .cart-item-actions {
                width: 100%;
            }
            
            .appointment-card {
                flex-direction: column;
                gap: 15px;
                text-align: center;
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
                        <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a href="login.php" id="logoutLink"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </nav>
            </div>
        </header>
        
        <!-- Interactive Mascot -->
        <div class="mascot-container">
            <div class="mascot" id="mascot">
                <div class="mascot-mouth"></div>
            </div>
            <div class="mascot-talk" id="mascotTalk">Welcome to your profile!</div>
        </div>
        
        <!-- Profile Section -->
        <section class="profile-section">
            <div class="profile-header">
                <h1><i class="fas fa-user-circle"></i> My Profile</h1>
                <button class="logout-btn" id="logoutBtn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
            
            <div class="profile-container">
                <!-- Profile Sidebar -->
                <div class="profile-sidebar">
                    <div class="user-info">
                        <div class="user-avatar" id="userAvatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h2 id="userName">John Doe</h2>
                        <p id="userEmail">john@example.com</p>
                    </div>
                    
                    <div class="profile-stats">
                        <div class="stat-item" id="cartStat">
                            <div class="stat-number" id="cartCount">3</div>
                            <div class="stat-label">Cart Items</div>
                        </div>
                        <div class="stat-item" id="wishlistStat">
                            <div class="stat-number" id="wishlistCount">4</div>
                            <div class="stat-label">Wishlist</div>
                        </div>
                        <div class="stat-item" id="petsStat">
                            <div class="stat-number" id="petCount">2</div>
                            <div class="stat-label">Pets</div>
                        </div>
                        <div class="stat-item" id="appointmentsStat">
                            <div class="stat-number" id="appointmentCount">3</div>
                            <div class="stat-label">Appointments</div>
                        </div>
                    </div>
                    
                    <ul class="sidebar-menu">
                        <li><a href="#" class="tab-link active" data-tab="personal"><i class="fas fa-user"></i> Personal Info</a></li>
                        <li><a href="#" class="tab-link" data-tab="pets"><i class="fas fa-paw"></i> My Pets</a></li>
                        <li><a href="#" class="tab-link" data-tab="cart"><i class="fas fa-shopping-cart"></i> My Cart</a></li>
                        <li><a href="#" class="tab-link" data-tab="wishlist"><i class="fas fa-heart"></i> Wishlist</a></li>
                        <li><a href="#" class="tab-link" data-tab="appointments"><i class="fas fa-calendar-alt"></i> Appointments</a></li>
                        <li><a href="#" class="tab-link" data-tab="settings"><i class="fas fa-cog"></i> Settings</a></li>
                    </ul>
                </div>
                
                <!-- Profile Content -->
                <div class="profile-content">
                    <!-- Personal Info Tab -->
                    <div class="tab-content active" id="personal-tab">
                        <div class="tab-header">
                            <h2><i class="fas fa-user"></i> Personal Information</h2>
                            <button class="edit-btn" id="editPersonalBtn">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                        
                        <div class="info-grid">
                            <div class="info-item">
                                <h3>Full Name</h3>
                                <p id="displayName">John Doe</p>
                            </div>
                            <div class="info-item">
                                <h3>Email Address</h3>
                                <p id="displayEmail">john@example.com</p>
                            </div>
                            <div class="info-item">
                                <h3>Phone Number</h3>
                                <p id="displayPhone">(123) 456-7890</p>
                            </div>
                            <div class="info-item">
                                <h3>Member Since</h3>
                                <p id="memberSince">January 15, 2023</p>
                            </div>
                            <div class="info-item">
                                <h3>Primary Pet Type</h3>
                                <p id="displayPetType">Dog</p>
                            </div>
                            <div class="info-item">
                                <h3>Account Status</h3>
                                <p><span style="color: #28a745; font-weight: 600;">Active</span></p>
                            </div>
                        </div>
                        
                        <div id="editPersonalForm" style="display: none;">
                            <h3 style="color: var(--brown); margin-bottom: 20px;">Edit Personal Information</h3>
                            <div class="settings-form">
                                <div class="form-group">
                                    <label for="editName">Full Name</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-user"></i>
                                        <input type="text" id="editName" placeholder="Enter your full name">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="editPhone">Phone Number</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-phone"></i>
                                        <input type="tel" id="editPhone" placeholder="Enter your phone number">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="editPetType">Primary Pet Type</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-paw"></i>
                                        <select id="editPetType">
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
                                </div>
                                
                                <button class="save-btn" id="savePersonalBtn">
                                    <i class="fas fa-save"></i> Save Changes
                                </button>
                                <button class="edit-btn" id="cancelEditBtn" style="background-color: var(--cream); margin-left: 10px;">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pets Tab -->
                    <div class="tab-content" id="pets-tab">
                        <div class="tab-header">
                            <h2><i class="fas fa-paw"></i> My Pets</h2>
                            <button class="edit-btn" id="addPetBtn">
                                <i class="fas fa-plus"></i> Add Pet
                            </button>
                        </div>
                        
                        <div class="pets-grid" id="petsContainer">
                            <!-- Pet cards will be dynamically added here -->
                        </div>
                        
                        <!-- Add Pet Form (hidden by default) -->
                        <div id="addPetForm" style="display: none;">
                            <h3 style="color: var(--brown); margin-bottom: 20px;">Add New Pet</h3>
                            <div class="settings-form">
                                <div class="form-group">
                                    <label for="petName">Pet Name</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-paw"></i>
                                        <input type="text" id="petName" placeholder="Enter pet name">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="petType">Pet Type</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-cat"></i>
                                        <select id="petType">
                                            <option value="">Select pet type</option>
                                            <option value="dog">Dog</option>
                                            <option value="cat">Cat</option>
                                            <option value="bird">Bird</option>
                                            <option value="fish">Fish</option>
                                            <option value="small-animal">Small Animal</option>
                                            <option value="reptile">Reptile</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="petBreed">Breed</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-dna"></i>
                                        <input type="text" id="petBreed" placeholder="Enter breed (optional)">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="petAge">Age</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-birthday-cake"></i>
                                        <input type="text" id="petAge" placeholder="Enter age (e.g., 2 years)">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="petWeight">Weight</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-weight"></i>
                                        <input type="text" id="petWeight" placeholder="Enter weight (e.g., 15 lbs)">
                                    </div>
                                </div>
                                
                                <button class="save-btn" id="savePetBtn">
                                    <i class="fas fa-save"></i> Add Pet
                                </button>
                                <button class="edit-btn" id="cancelPetBtn" style="background-color: var(--cream); margin-left: 10px;">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cart Tab -->
                    <div class="tab-content" id="cart-tab">
                        <div class="tab-header">
                            <h2><i class="fas fa-shopping-cart"></i> My Shopping Cart</h2>
                            <button class="edit-btn" id="goToShopBtn">
                                <i class="fas fa-store"></i> Continue Shopping
                            </button>
                        </div>
                        
                        <div class="cart-items" id="cartContainer">
                            <!-- Cart items will be dynamically added here -->
                        </div>
                        
                        <div class="cart-summary">
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span id="cartSubtotal">$0.00</span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping:</span>
                                <span id="cartShipping">$5.99</span>
                            </div>
                            <div class="summary-row">
                                <span>Tax:</span>
                                <span id="cartTax">$0.00</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total:</span>
                                <span id="cartTotal">$0.00</span>
                            </div>
                            
                            <button class="checkout-btn" id="checkoutBtn">
                                <i class="fas fa-credit-card"></i> Proceed to Checkout
                            </button>
                        </div>
                        
                        <div style="text-align: center; margin-top: 30px;">
                            <button class="edit-btn" id="viewFullCartBtn" style="background-color: var(--blue); color: white;">
                                <i class="fas fa-external-link-alt"></i> View Full Cart Page
                            </button>
                        </div>
                    </div>
                    
                    <!-- Wishlist Tab -->
                    <div class="tab-content" id="wishlist-tab">
                        <div class="tab-header">
                            <h2><i class="fas fa-heart"></i> My Wishlist</h2>
                            <button class="edit-btn" id="goToShopFromWishlistBtn">
                                <i class="fas fa-store"></i> Browse Products
                            </button>
                        </div>
                        
                        <div class="wishlist-grid" id="wishlistContainer">
                            <!-- Wishlist items will be dynamically added here -->
                        </div>
                        
                        <div style="text-align: center; margin-top: 30px;">
                            <button class="edit-btn" id="viewFullWishlistBtn" style="background-color: var(--blue); color: white;">
                                <i class="fas fa-external-link-alt"></i> View Full Wishlist Page
                            </button>
                        </div>
                    </div>
                    
                    <!-- Appointments Tab -->
                    <div class="tab-content" id="appointments-tab">
                        <div class="tab-header">
                            <h2><i class="fas fa-calendar-alt"></i> My Appointments</h2>
                            <button class="edit-btn" id="bookAppointmentBtn">
                                <i class="fas fa-calendar-plus"></i> Book Appointment
                            </button>
                        </div>
                        
                        <div class="appointments-list" id="appointmentsContainer">
                            <!-- Appointment cards will be dynamically added here -->
                        </div>
                    </div>
                    
                    <!-- Settings Tab -->
                    <div class="tab-content" id="settings-tab">
                        <div class="tab-header">
                            <h2><i class="fas fa-cog"></i> Account Settings</h2>
                        </div>
                        
                        <div class="settings-form">
                            <div class="form-group">
                                <label for="currentPassword">Current Password</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" id="currentPassword" placeholder="Enter current password">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="newPassword">New Password</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" id="newPassword" placeholder="Enter new password">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirmNewPassword">Confirm New Password</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" id="confirmNewPassword" placeholder="Confirm new password">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="notificationEmail">Notification Preferences</label>
                                <div style="margin-top: 10px;">
                                    <label style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; cursor: pointer;">
                                        <input type="checkbox" id="emailNotifications" checked>
                                        <span>Email notifications</span>
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                        <input type="checkbox" id="smsNotifications" checked>
                                        <span>SMS notifications</span>
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                        <input type="checkbox" id="newsletter" checked>
                                        <span>Newsletter and offers</span>
                                    </label>
                                </div>
                            </div>
                            
                            <button class="save-btn" id="saveSettingsBtn">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </div>
                        
                        <div style="margin-top: 40px; padding-top: 20px; border-top: 2px solid var(--cream);">
                            <h3 style="color: var(--brown); margin-bottom: 20px;">Account Actions</h3>
                            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                                <button class="edit-btn" id="downloadDataBtn" style="background-color: var(--peach);">
                                    <i class="fas fa-download"></i> Download My Data
                                </button>
                                <button class="edit-btn" id="deleteAccountBtn" style="background-color: #f8d7da; color: #721c24;">
                                    <i class="fas fa-trash"></i> Delete Account
                                </button>
                            </div>
                        </div>
                    </div>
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
        
        // Random mascot messages for profile page
        function getRandomMascotMessage() {
            const messages = [
                "Welcome to your profile!",
                "Your pets are looking great!",
                "Need to update something?",
                "Check your shopping cart!",
                "Don't forget your wishlist items!",
                "Your pets appreciate you!",
                "Keep up the great pet care!",
                "Profile looking good!"
            ];
            return messages[Math.floor(Math.random() * messages.length)];
        }
        
        // Tab switching functionality
        document.querySelectorAll('.tab-link').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all tabs
                document.querySelectorAll('.tab-link').forEach(t => {
                    t.classList.remove('active');
                });
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Hide all tab contents
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                });
                
                // Show selected tab content
                const tabId = this.getAttribute('data-tab');
                document.getElementById(`${tabId}-tab`).classList.add('active');
                
                // Hide edit forms when switching tabs
                document.getElementById('editPersonalForm').style.display = 'none';
                document.getElementById('addPetForm').style.display = 'none';
                
                // Reload cart and wishlist when switching to those tabs
                if (tabId === 'cart') {
                    loadCart();
                } else if (tabId === 'wishlist') {
                    loadWishlist();
                }
            });
        });
        
        // Stats click functionality to navigate to tabs
        document.getElementById('cartStat').addEventListener('click', function() {
            switchToTab('cart');
        });
        
        document.getElementById('wishlistStat').addEventListener('click', function() {
            switchToTab('wishlist');
        });
        
        document.getElementById('petsStat').addEventListener('click', function() {
            switchToTab('pets');
        });
        
        document.getElementById('appointmentsStat').addEventListener('click', function() {
            switchToTab('appointments');
        });
        
        function switchToTab(tabName) {
            // Remove active class from all tabs
            document.querySelectorAll('.tab-link').forEach(t => {
                t.classList.remove('active');
            });
            
            // Add active class to clicked tab
            document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
            
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(`${tabName}-tab`).classList.add('active');
            
            // Reload data if needed
            if (tabName === 'cart') {
                loadCart();
            } else if (tabName === 'wishlist') {
                loadWishlist();
            }
        }
        
        // Load user data from localStorage
        function loadUserData() {
            const userData = JSON.parse(localStorage.getItem('pawfectCareUser')) || {
                firstName: 'John',
                lastName: 'Doe',
                email: 'john@example.com',
                phone: '(123) 456-7890',
                petType: 'Dog',
                registeredAt: '2023-01-15'
            };
            
            // Update user info
            document.getElementById('userName').textContent = `${userData.firstName} ${userData.lastName}`;
            document.getElementById('userEmail').textContent = userData.email;
            document.getElementById('displayName').textContent = `${userData.firstName} ${userData.lastName}`;
            document.getElementById('displayEmail').textContent = userData.email;
            document.getElementById('displayPhone').textContent = userData.phone;
            document.getElementById('displayPetType').textContent = userData.petType;
            
            // Format registration date
            const regDate = new Date(userData.registeredAt);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('memberSince').textContent = regDate.toLocaleDateString('en-US', options);
            
            // Update avatar with first letter
            const firstLetter = userData.firstName.charAt(0).toUpperCase();
            document.getElementById('userAvatar').innerHTML = `<span style="font-size: 3rem;">${firstLetter}</span>`;
            
            // Set form values
            document.getElementById('editName').value = `${userData.firstName} ${userData.lastName}`;
            document.getElementById('editPhone').value = userData.phone;
            document.getElementById('editPetType').value = userData.petType.toLowerCase();
        }
        
        // Load pets from localStorage
        function loadPets() {
            const pets = JSON.parse(localStorage.getItem('pawfectCarePets')) || [
                {
                    id: 1,
                    name: 'Buddy',
                    type: 'Dog',
                    breed: 'Golden Retriever',
                    age: '3 years',
                    weight: '65 lbs',
                    addedDate: '2023-02-10'
                },
                {
                    id: 2,
                    name: 'Whiskers',
                    type: 'Cat',
                    breed: 'Siamese',
                    age: '2 years',
                    weight: '8 lbs',
                    addedDate: '2023-03-15'
                }
            ];
            
            const petsContainer = document.getElementById('petsContainer');
            petsContainer.innerHTML = '';
            
            pets.forEach(pet => {
                const petCard = document.createElement('div');
                petCard.className = 'pet-card';
                petCard.innerHTML = `
                    <div class="pet-header">
                        <div class="pet-avatar">
                            <i class="fas fa-${getPetIcon(pet.type)}"></i>
                        </div>
                        <div class="pet-info">
                            <h3>${pet.name}</h3>
                            <p>${pet.type} • ${pet.breed}</p>
                        </div>
                    </div>
                    <div class="pet-details">
                        <div class="pet-detail">
                            <i class="fas fa-birthday-cake"></i>
                            <span>${pet.age}</span>
                        </div>
                        <div class="pet-detail">
                            <i class="fas fa-weight"></i>
                            <span>${pet.weight}</span>
                        </div>
                    </div>
                `;
                petsContainer.appendChild(petCard);
            });
            
            // Add "Add Pet" card
            const addPetCard = document.createElement('button');
            addPetCard.className = 'add-pet-btn';
            addPetCard.id = 'showAddPetForm';
            addPetCard.innerHTML = `
                <i class="fas fa-plus-circle" style="font-size: 2rem;"></i>
                <span>Add a New Pet</span>
            `;
            petsContainer.appendChild(addPetCard);
            
            // Update pet count
            document.getElementById('petCount').textContent = pets.length;
            
            // Add event listener to "Add Pet" button
            document.getElementById('showAddPetForm').addEventListener('click', function() {
                document.getElementById('addPetForm').style.display = 'block';
                document.getElementById('petsContainer').style.display = 'none';
                document.getElementById('addPetBtn').style.display = 'none';
            });
        }
        
        // Get pet icon based on type
        function getPetIcon(petType) {
            const icons = {
                'dog': 'dog',
                'cat': 'cat',
                'bird': 'crow',
                'fish': 'fish',
                'small-animal': 'rabbit',
                'reptile': 'dragon',
                'other': 'paw'
            };
            return icons[petType.toLowerCase()] || 'paw';
        }
        
        // Load cart from localStorage
        function loadCart() {
            const cartItems = JSON.parse(localStorage.getItem('pawfectCareCart')) || [
                {
                    id: 1,
                    name: 'Premium Dog Food',
                    category: 'Food',
                    price: 29.99,
                    quantity: 2,
                    icon: 'bone'
                },
                {
                    id: 2,
                    name: 'Cat Toy Set',
                    category: 'Toys',
                    price: 15.99,
                    quantity: 1,
                    icon: 'cat'
                },
                {
                    id: 3,
                    name: 'Pet Grooming Kit',
                    category: 'Grooming',
                    price: 34.99,
                    quantity: 1,
                    icon: 'cut'
                }
            ];
            
            const cartContainer = document.getElementById('cartContainer');
            cartContainer.innerHTML = '';
            
            let subtotal = 0;
            
            cartItems.forEach(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <div class="cart-item-img">
                        <i class="fas fa-${item.icon}"></i>
                    </div>
                    <div class="cart-item-details">
                        <h3>${item.name}</h3>
                        <p>${item.category}</p>
                        <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                    </div>
                    <div class="cart-item-actions">
                        <div class="quantity-controls">
                            <button class="quantity-btn decrease-btn" data-id="${item.id}">-</button>
                            <span class="quantity">${item.quantity}</span>
                            <button class="quantity-btn increase-btn" data-id="${item.id}">+</button>
                        </div>
                        <button class="remove-btn" data-id="${item.id}">Remove</button>
                    </div>
                `;
                cartContainer.appendChild(cartItem);
            });
            
            // Calculate totals
            const shipping = 5.99;
            const tax = subtotal * 0.08; // 8% tax
            const total = subtotal + shipping + tax;
            
            // Update totals display
            document.getElementById('cartSubtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('cartTax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('cartTotal').textContent = `$${total.toFixed(2)}`;
            
            // Update cart count
            const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartCount').textContent = totalItems;
            
            // Add event listeners to cart buttons
            document.querySelectorAll('.decrease-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    updateCartItemQuantity(itemId, -1);
                });
            });
            
            document.querySelectorAll('.increase-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    updateCartItemQuantity(itemId, 1);
                });
            });
            
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    removeCartItem(itemId);
                });
            });
        }
        
        // Update cart item quantity
        function updateCartItemQuantity(itemId, change) {
            let cartItems = JSON.parse(localStorage.getItem('pawfectCareCart')) || [];
            const itemIndex = cartItems.findIndex(item => item.id === itemId);
            
            if (itemIndex !== -1) {
                cartItems[itemIndex].quantity += change;
                
                // Remove item if quantity is 0 or less
                if (cartItems[itemIndex].quantity <= 0) {
                    cartItems.splice(itemIndex, 1);
                    showMessage('Item removed from cart', 'info');
                }
                
                localStorage.setItem('pawfectCareCart', JSON.stringify(cartItems));
                loadCart();
            }
        }
        
        // Remove cart item
        function removeCartItem(itemId) {
            let cartItems = JSON.parse(localStorage.getItem('pawfectCareCart')) || [];
            cartItems = cartItems.filter(item => item.id !== itemId);
            localStorage.setItem('pawfectCareCart', JSON.stringify(cartItems));
            showMessage('Item removed from cart', 'info');
            loadCart();
        }
        
        // Load wishlist from localStorage
        function loadWishlist() {
            const wishlistItems = JSON.parse(localStorage.getItem('pawfectCareWishlist')) || [
                {
                    id: 1,
                    name: 'Dog Bed',
                    description: 'Comfortable memory foam bed',
                    price: 49.99,
                    category: 'Bedding',
                    icon: 'bed'
                },
                {
                    id: 2,
                    name: 'Automatic Feeder',
                    description: 'Programmable pet feeder',
                    price: 79.99,
                    category: 'Feeding',
                    icon: 'utensils'
                },
                {
                    id: 3,
                    name: 'Pet Carrier',
                    description: 'Travel carrier with ventilation',
                    price: 39.99,
                    category: 'Travel',
                    icon: 'suitcase-rolling'
                },
                {
                    id: 4,
                    name: 'GPS Tracker',
                    description: 'Waterproof GPS tracker for pets',
                    price: 89.99,
                    category: 'Safety',
                    icon: 'map-marker-alt'
                }
            ];
            
            const wishlistContainer = document.getElementById('wishlistContainer');
            wishlistContainer.innerHTML = '';
            
            wishlistItems.forEach(item => {
                const wishlistItem = document.createElement('div');
                wishlistItem.className = 'wishlist-item';
                wishlistItem.innerHTML = `
                    <div class="wishlist-item-img">
                        <i class="fas fa-${item.icon}"></i>
                    </div>
                    <div class="wishlist-heart">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>${item.name}</h3>
                    <p>${item.description}</p>
                    <div class="wishlist-item-price">$${item.price.toFixed(2)}</div>
                    <div class="wishlist-item-actions">
                        <button class="wishlist-btn add-to-cart-btn" data-id="${item.id}">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                        <button class="wishlist-btn remove-wishlist-btn" data-id="${item.id}">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </div>
                `;
                wishlistContainer.appendChild(wishlistItem);
            });
            
            // Update wishlist count
            document.getElementById('wishlistCount').textContent = wishlistItems.length;
            
            // Add event listeners to wishlist buttons
            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    addWishlistItemToCart(itemId);
                });
            });
            
            document.querySelectorAll('.remove-wishlist-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const itemId = parseInt(this.getAttribute('data-id'));
                    removeWishlistItem(itemId);
                });
            });
        }
        
        // Add wishlist item to cart
        function addWishlistItemToCart(itemId) {
            const wishlistItems = JSON.parse(localStorage.getItem('pawfectCareWishlist')) || [];
            const cartItems = JSON.parse(localStorage.getItem('pawfectCareCart')) || [];
            
            const item = wishlistItems.find(item => item.id === itemId);
            
            if (item) {
                // Check if item already exists in cart
                const existingItemIndex = cartItems.findIndex(cartItem => cartItem.id === itemId);
                
                if (existingItemIndex !== -1) {
                    cartItems[existingItemIndex].quantity += 1;
                } else {
                    // Add item to cart with quantity 1
                    const cartItem = {
                        id: item.id,
                        name: item.name,
                        category: item.category,
                        price: item.price,
                        quantity: 1,
                        icon: item.icon
                    };
                    cartItems.push(cartItem);
                }
                
                localStorage.setItem('pawfectCareCart', JSON.stringify(cartItems));
                showMessage(`${item.name} added to cart!`, 'success');
                loadCart(); // Refresh cart display
            }
        }
        
        // Remove wishlist item
        function removeWishlistItem(itemId) {
            let wishlistItems = JSON.parse(localStorage.getItem('pawfectCareWishlist')) || [];
            const item = wishlistItems.find(item => item.id === itemId);
            
            if (item) {
                wishlistItems = wishlistItems.filter(item => item.id !== itemId);
                localStorage.setItem('pawfectCareWishlist', JSON.stringify(wishlistItems));
                showMessage(`${item.name} removed from wishlist`, 'info');
                loadWishlist();
            }
        }
        
        // Load appointments from localStorage
        function loadAppointments() {
            const appointments = JSON.parse(localStorage.getItem('pawfectCareAppointments')) || [
                {
                    id: 1,
                    service: 'Veterinary Checkup',
                    pet: 'Buddy',
                    date: '2023-10-25',
                    time: '10:00 AM',
                    status: 'upcoming'
                },
                {
                    id: 2,
                    service: 'Grooming Session',
                    pet: 'Whiskers',
                    date: '2023-10-20',
                    time: '2:30 PM',
                    status: 'completed'
                },
                {
                    id: 3,
                    service: 'Vaccination',
                    pet: 'Buddy',
                    date: '2023-10-15',
                    time: '11:15 AM',
                    status: 'completed'
                }
            ];
            
            const appointmentsContainer = document.getElementById('appointmentsContainer');
            appointmentsContainer.innerHTML = '';
            
            appointments.forEach(appointment => {
                const appointmentCard = document.createElement('div');
                appointmentCard.className = 'appointment-card';
                appointmentCard.innerHTML = `
                    <div class="appointment-info">
                        <h3>${appointment.service}</h3>
                        <p>
                            <i class="fas fa-paw"></i> ${appointment.pet}
                            <i class="fas fa-calendar"></i> ${formatDate(appointment.date)}
                            <i class="fas fa-clock"></i> ${appointment.time}
                        </p>
                    </div>
                    <div class="appointment-status status-${appointment.status}">
                        ${appointment.status.charAt(0).toUpperCase() + appointment.status.slice(1)}
                    </div>
                `;
                appointmentsContainer.appendChild(appointmentCard);
            });
            
            // Update appointment count
            document.getElementById('appointmentCount').textContent = appointments.length;
        }
        
        // Format date for display
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                weekday: 'short', 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
        }
        
        // Edit personal info functionality
        document.getElementById('editPersonalBtn').addEventListener('click', function() {
            document.getElementById('editPersonalForm').style.display = 'block';
            this.style.display = 'none';
        });
        
        document.getElementById('cancelEditBtn').addEventListener('click', function() {
            document.getElementById('editPersonalForm').style.display = 'none';
            document.getElementById('editPersonalBtn').style.display = 'flex';
        });
        
        document.getElementById('savePersonalBtn').addEventListener('click', function() {
            const fullName = document.getElementById('editName').value;
            const phone = document.getElementById('editPhone').value;
            const petType = document.getElementById('editPetType').value;
            
            if (!fullName || !phone || !petType) {
                showMessage('Please fill in all fields', 'error');
                return;
            }
            
            // Split full name into first and last name
            const nameParts = fullName.split(' ');
            const firstName = nameParts[0] || '';
            const lastName = nameParts.slice(1).join(' ') || '';
            
            // Update user data
            const userData = JSON.parse(localStorage.getItem('pawfectCareUser')) || {};
            userData.firstName = firstName;
            userData.lastName = lastName;
            userData.phone = phone;
            userData.petType = petType.charAt(0).toUpperCase() + petType.slice(1);
            localStorage.setItem('pawfectCareUser', JSON.stringify(userData));
            
            // Update display
            loadUserData();
            
            // Hide edit form
            document.getElementById('editPersonalForm').style.display = 'none';
            document.getElementById('editPersonalBtn').style.display = 'flex';
            
            showMessage('Personal information updated successfully!', 'success');
        });
        
        // Add pet functionality
        document.getElementById('addPetBtn').addEventListener('click', function() {
            document.getElementById('addPetForm').style.display = 'block';
            document.getElementById('petsContainer').style.display = 'none';
            this.style.display = 'none';
        });
        
        document.getElementById('cancelPetBtn').addEventListener('click', function() {
            document.getElementById('addPetForm').style.display = 'none';
            document.getElementById('petsContainer').style.display = 'grid';
            document.getElementById('addPetBtn').style.display = 'flex';
        });
        
        document.getElementById('savePetBtn').addEventListener('click', function() {
            const petName = document.getElementById('petName').value;
            const petType = document.getElementById('petType').value;
            const petBreed = document.getElementById('petBreed').value;
            const petAge = document.getElementById('petAge').value;
            const petWeight = document.getElementById('petWeight').value;
            
            if (!petName || !petType || !petAge) {
                showMessage('Please fill in required fields: Name, Type, and Age', 'error');
                return;
            }
            
            // Get existing pets
            const pets = JSON.parse(localStorage.getItem('pawfectCarePets')) || [];
            
            // Add new pet
            const newPet = {
                id: Date.now(), // Simple ID generation
                name: petName,
                type: petType.charAt(0).toUpperCase() + petType.slice(1),
                breed: petBreed || 'Mixed',
                age: petAge,
                weight: petWeight || 'Not specified',
                addedDate: new Date().toISOString()
            };
            
            pets.push(newPet);
            localStorage.setItem('pawfectCarePets', JSON.stringify(pets));
            
            // Reset form
            document.getElementById('petName').value = '';
            document.getElementById('petType').value = '';
            document.getElementById('petBreed').value = '';
            document.getElementById('petAge').value = '';
            document.getElementById('petWeight').value = '';
            
            // Hide form and show pets
            document.getElementById('addPetForm').style.display = 'none';
            document.getElementById('petsContainer').style.display = 'grid';
            document.getElementById('addPetBtn').style.display = 'flex';
            
            // Reload pets
            loadPets();
            
            showMessage(`${petName} has been added to your pets!`, 'success');
        });
        
        // Go to shop buttons
        document.getElementById('goToShopBtn').addEventListener('click', function() {
            window.location.href = 'pet-shop.php';
        });
        
        document.getElementById('goToShopFromWishlistBtn').addEventListener('click', function() {
            window.location.href = 'pet-shop.php';
        });
        
        // View full cart page
        document.getElementById('viewFullCartBtn').addEventListener('click', function() {
            window.location.href = 'cart.php';
        });
        
        // View full wishlist page
        document.getElementById('viewFullWishlistBtn').addEventListener('click', function() {
            window.location.href = 'wishlist.php';
        });
        
        // Checkout button
        document.getElementById('checkoutBtn').addEventListener('click', function() {
            const cartItems = JSON.parse(localStorage.getItem('pawfectCareCart')) || [];
            if (cartItems.length === 0) {
                showMessage('Your cart is empty! Add items to proceed to checkout.', 'error');
                return;
            }
            showMessage('Proceeding to checkout...', 'info');
            // In a real app, you would redirect to checkout page
            // window.location.href = 'checkout.php';
        });
        
        // Book appointment button
        document.getElementById('bookAppointmentBtn').addEventListener('click', function() {
            showMessage('Redirecting to appointment booking...', 'info');
            // In a real app, you would redirect to appointment booking page
            // window.location.href = 'book-appointment.php';
        });
        
        // Save settings functionality
        document.getElementById('saveSettingsBtn').addEventListener('click', function() {
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmNewPassword').value;
            
            // Check if password fields are filled
            if (currentPassword || newPassword || confirmPassword) {
                if (!currentPassword) {
                    showMessage('Please enter your current password', 'error');
                    return;
                }
                
                if (!newPassword) {
                    showMessage('Please enter a new password', 'error');
                    return;
                }
                
                if (newPassword.length < 8) {
                    showMessage('New password must be at least 8 characters long', 'error');
                    return;
                }
                
                if (newPassword !== confirmPassword) {
                    showMessage('New passwords do not match', 'error');
                    return;
                }
                
                // In a real app, you would verify current password and update it
                showMessage('Password updated successfully!', 'success');
                
                // Clear password fields
                document.getElementById('currentPassword').value = '';
                document.getElementById('newPassword').value = '';
                document.getElementById('confirmNewPassword').value = '';
            }
            
            // Save notification preferences
            const preferences = {
                email: document.getElementById('emailNotifications').checked,
                sms: document.getElementById('smsNotifications').checked,
                newsletter: document.getElementById('newsletter').checked
            };
            localStorage.setItem('pawfectCarePreferences', JSON.stringify(preferences));
            
            showMessage('Settings saved successfully!', 'success');
        });
        
        // Download data button
        document.getElementById('downloadDataBtn').addEventListener('click', function() {
            showMessage('Preparing your data for download...', 'info');
            // In a real app, you would generate and download a file
        });
        
        // Delete account button
        document.getElementById('deleteAccountBtn').addEventListener('click', function() {
            if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
                showMessage('Account deletion requested. Our team will contact you shortly.', 'info');
                // In a real app, you would send a deletion request to the server
            }
        });
        
        // Logout functionality
        document.getElementById('logoutBtn').addEventListener('click', logout);
        document.getElementById('logoutLink').addEventListener('click', function(e) {
            e.preventDefault();
            logout();
        });
        
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                // Clear any session data
                localStorage.removeItem('pawfectCareUser');
                
                // Redirect to login page
                window.location.href = 'login.php';
            }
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
            
            // Load user data
            loadUserData();
            loadPets();
            loadCart();
            loadWishlist();
            loadAppointments();
            
            // Load notification preferences
            const preferences = JSON.parse(localStorage.getItem('pawfectCarePreferences')) || {
                email: true,
                sms: true,
                newsletter: true
            };
            
            document.getElementById('emailNotifications').checked = preferences.email;
            document.getElementById('smsNotifications').checked = preferences.sms;
            document.getElementById('newsletter').checked = preferences.newsletter;
        });
    </script>
</body>
</html>