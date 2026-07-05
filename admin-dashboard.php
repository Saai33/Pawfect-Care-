<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pawfect Care</title>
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
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
        }

        /* ====== SIDEBAR ====== */
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, var(--brown), var(--light-brown));
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 0 20px 30px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            justify-content: center;
        }

        .admin-logo i {
            color: var(--pink);
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--pink);
        }

        .sidebar-menu i {
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--pink);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .admin-details h4 {
            font-size: 0.9rem;
            margin-bottom: 2px;
        }

        .admin-details p {
            font-size: 0.8rem;
            opacity: 0.7;
        }

        /* ====== MAIN CONTENT ====== */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        /* ====== TOP BAR ====== */
        .top-bar {
            background-color: var(--white);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px var(--shadow);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title h1 {
            color: var(--brown);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-title p {
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        .top-bar-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .notification-btn {
            position: relative;
            background: none;
            border: none;
            font-size: 1.2rem;
            color: var(--brown);
            cursor: pointer;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--pink);
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-btn {
            background-color: var(--pink);
            color: white;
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

        .logout-btn:hover {
            background-color: var(--rose-gold);
            transform: translateY(-2px);
        }

        /* ====== DASHBOARD STATS ====== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: var(--white);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px var(--shadow);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }

        .icon-users { background: linear-gradient(135deg, var(--brown), var(--light-brown)); }
        .icon-pets { background: linear-gradient(135deg, var(--pink), var(--rose-gold)); }
        .icon-appointments { background: linear-gradient(135deg, var(--peach), #ffb347); }
        .icon-revenue { background: linear-gradient(135deg, #2ec4b6, #20a39e); }

        .stat-info h3 {
            font-size: 2rem;
            color: var(--brown);
            margin-bottom: 5px;
        }

        .stat-info p {
            color: var(--light-brown);
            font-size: 0.9rem;
        }

        /* ====== RECENT ACTIVITY ====== */
        .dashboard-section {
            background-color: var(--white);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px var(--shadow);
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-header h2 {
            color: var(--brown);
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .view-all-btn {
            background-color: var(--cream);
            color: var(--brown);
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .view-all-btn:hover {
            background-color: var(--pink);
            color: white;
        }

        /* ====== TABLES ====== */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background-color: var(--cream);
            color: var(--brown);
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid var(--peach);
        }

        .data-table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            color: #555;
        }

        .data-table tr:hover {
            background-color: var(--cream);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active { background-color: #d4edda; color: #155724; }
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-inactive { background-color: #f8d7da; color: #721c24; }

        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
            margin-right: 5px;
            transition: all 0.3s ease;
        }

        .edit-btn { background-color: var(--cream); color: var(--brown); }
        .edit-btn:hover { background-color: var(--peach); }
        
        .delete-btn { background-color: #f8d7da; color: #721c24; }
        .delete-btn:hover { background-color: #f5c6cb; }
        
        .view-btn { background-color: #d4edda; color: #155724; }
        .view-btn:hover { background-color: #c3e6cb; }

        /* ====== CHARTS ====== */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-container {
            background-color: var(--white);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px var(--shadow);
        }

        .chart-placeholder {
            height: 300px;
            background-color: var(--cream);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--light-brown);
            font-size: 1.2rem;
        }

        /* ====== QUICK ACTIONS ====== */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .action-card {
            background-color: var(--white);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 3px 10px var(--shadow);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-color: var(--pink);
        }

        .action-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--pink), var(--rose-gold));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin: 0 auto 15px;
        }

        .action-card h3 {
            color: var(--brown);
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .action-card p {
            color: var(--light-brown);
            font-size: 0.8rem;
        }

        /* ====== MOBILE RESPONSIVE ====== */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .data-table {
                display: block;
                overflow-x: auto;
            }
        }

        /* ====== MOBILE MENU BUTTON ====== */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--brown);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="admin-logo">
                <i class="fas fa-user-shield"></i>
                <span>Admin Panel</span>
            </a>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="#" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="#"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="#"><i class="fas fa-paw"></i> Pets</a></li>
            <li><a href="#"><i class="fas fa-calendar-alt"></i> Appointments</a></li>
            <li><a href="#"><i class="fas fa-concierge-bell"></i> Services</a></li>
            <li><a href="#"><i class="fas fa-shopping-cart"></i> Products</a></li>
            <li><a href="#"><i class="fas fa-file-invoice-dollar"></i> Orders</a></li>
            <li><a href="#"><i class="fas fa-chart-bar"></i> Analytics</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
        </ul>
        
        <div class="sidebar-footer">
            <div class="admin-info">
                <div class="admin-avatar">
                    <i class="fas fa-user-cog"></i>
                </div>
                <div class="admin-details">
                    <h4>Admin User</h4>
                    <p>Super Administrator</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard Overview</h1>
                <p>Welcome back, Admin! Here's what's happening with your business today.</p>
            </div>
            
            <div class="top-bar-actions">
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>
                
                <button class="logout-btn" id="logoutBtn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-users">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>1,254</h3>
                    <p>Total Users</p>
                    <p style="color: #28a745; font-size: 0.8rem;"><i class="fas fa-arrow-up"></i> 12% from last month</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-pets">
                    <i class="fas fa-paw"></i>
                </div>
                <div class="stat-info">
                    <h3>2,187</h3>
                    <p>Registered Pets</p>
                    <p style="color: #28a745; font-size: 0.8rem;"><i class="fas fa-arrow-up"></i> 8% from last month</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-appointments">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3>156</h3>
                    <p>Today's Appointments</p>
                    <p style="color: #dc3545; font-size: 0.8rem;"><i class="fas fa-arrow-down"></i> 5% from yesterday</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-revenue">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-info">
                    <h3>$12,580</h3>
                    <p>Monthly Revenue</p>
                    <p style="color: #28a745; font-size: 0.8rem;"><i class="fas fa-arrow-up"></i> 15% from last month</p>
                </div>
            </div>
        </div>
        
        <!-- Charts Section -->
        <div class="charts-grid">
            <div class="chart-container">
                <div class="section-header">
                    <h2><i class="fas fa-chart-line"></i> Revenue Overview</h2>
                    <button class="view-all-btn">View Details <i class="fas fa-arrow-right"></i></button>
                </div>
                <div class="chart-placeholder">
                    <i class="fas fa-chart-bar"></i> Revenue Chart Here
                </div>
            </div>
            
            <div class="chart-container">
                <div class="section-header">
                    <h2><i class="fas fa-chart-pie"></i> Service Distribution</h2>
                    <button class="view-all-btn">View Details <i class="fas fa-arrow-right"></i></button>
                </div>
                <div class="chart-placeholder">
                    <i class="fas fa-chart-pie"></i> Service Distribution Chart Here
                </div>
            </div>
        </div>
        
        <!-- Recent Users Section -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2><i class="fas fa-users"></i> Recent Users</h2>
                <button class="view-all-btn">View All Users <i class="fas fa-arrow-right"></i></button>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Pets</th>
                        <th>Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#1001</td>
                        <td>John Doe</td>
                        <td>john@example.com</td>
                        <td>2</td>
                        <td>2023-10-15</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>
                            <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                            <button class="action-btn view-btn"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>#1002</td>
                        <td>Jane Smith</td>
                        <td>jane@example.com</td>
                        <td>1</td>
                        <td>2023-10-14</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>
                            <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                            <button class="action-btn view-btn"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>#1003</td>
                        <td>Bob Johnson</td>
                        <td>bob@example.com</td>
                        <td>3</td>
                        <td>2023-10-13</td>
                        <td><span class="status-badge status-pending">Pending</span></td>
                        <td>
                            <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                            <button class="action-btn view-btn"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>#1004</td>
                        <td>Alice Brown</td>
                        <td>alice@example.com</td>
                        <td>1</td>
                        <td>2023-10-12</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td>
                            <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                            <button class="action-btn view-btn"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Recent Appointments -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2><i class="fas fa-calendar-alt"></i> Today's Appointments</h2>
                <button class="view-all-btn">View All Appointments <i class="fas fa-arrow-right"></i></button>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Pet</th>
                        <th>Service</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#A5001</td>
                        <td>John Doe</td>
                        <td>Buddy (Dog)</td>
                        <td>Veterinary Checkup</td>
                        <td>10:00 AM</td>
                        <td><span class="status-badge status-active">Confirmed</span></td>
                        <td>
                            <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>#A5002</td>
                        <td>Jane Smith</td>
                        <td>Mittens (Cat)</td>
                        <td>Grooming</td>
                        <td>11:30 AM</td>
                        <td><span class="status-badge status-pending">Pending</span></td>
                        <td>
                            <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>#A5003</td>
                        <td>Bob Johnson</td>
                        <td>Max (Dog)</td>
                        <td>Vaccination</td>
                        <td>2:00 PM</td>
                        <td><span class="status-badge status-active">Confirmed</span></td>
                        <td>
                            <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>#A5004</td>
                        <td>Alice Brown</td>
                        <td>Charlie (Bird)</td>
                        <td>Health Check</td>
                        <td>3:45 PM</td>
                        <td><span class="status-badge status-inactive">Cancelled</span></td>
                        <td>
                            <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                            <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Quick Actions -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
            </div>
            
            <div class="quick-actions">
                <div class="action-card" id="addUserBtn">
                    <div class="action-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Add New User</h3>
                    <p>Create a new user account</p>
                </div>
                
                <div class="action-card" id="addServiceBtn">
                    <div class="action-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <h3>Add Service</h3>
                    <p>Create a new service</p>
                </div>
                
                <div class="action-card" id="addProductBtn">
                    <div class="action-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3>Add Product</h3>
                    <p>Add new product to shop</p>
                </div>
                
                <div class="action-card" id="sendNotificationBtn">
                    <div class="action-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3>Send Notification</h3>
                    <p>Send message to all users</p>
                </div>
                
                <div class="action-card" id="generateReportBtn">
                    <div class="action-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3>Generate Report</h3>
                    <p>Create business report</p>
                </div>
                
                <div class="action-card" id="systemSettingsBtn">
                    <div class="action-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>System Settings</h3>
                    <p>Configure system settings</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
            this.innerHTML = sidebar.classList.contains('active') ? 
                '<i class="fas fa-times"></i>' : 
                '<i class="fas fa-bars"></i>';
        });
        
        // Sidebar menu active state
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all links
                document.querySelectorAll('.sidebar-menu a').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Add active class to clicked link
                this.classList.add('active');
                
                // Close sidebar on mobile after clicking
                if (window.innerWidth <= 992) {
                    document.getElementById('sidebar').classList.remove('active');
                    document.getElementById('mobileMenuBtn').innerHTML = '<i class="fas fa-bars"></i>';
                }
            });
        });
        
        // Quick action buttons
        document.getElementById('addUserBtn').addEventListener('click', function() {
            showMessage('Redirecting to add user page...', 'info');
        });
        
        document.getElementById('addServiceBtn').addEventListener('click', function() {
            showMessage('Redirecting to add service page...', 'info');
        });
        
        document.getElementById('addProductBtn').addEventListener('click', function() {
            showMessage('Redirecting to add product page...', 'info');
        });
        
        document.getElementById('sendNotificationBtn').addEventListener('click', function() {
            showMessage('Opening notification composer...', 'info');
        });
        
        document.getElementById('generateReportBtn').addEventListener('click', function() {
            showMessage('Generating report... This may take a moment.', 'info');
        });
        
        document.getElementById('systemSettingsBtn').addEventListener('click', function() {
            showMessage('Redirecting to system settings...', 'info');
        });
        
        // Table action buttons
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('tr');
                const id = row.cells[0].textContent;
                const name = row.cells[1].textContent;
                showMessage(`Editing ${name} (${id})...`, 'info');
            });
        });
        
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('tr');
                const id = row.cells[0].textContent;
                const name = row.cells[1].textContent;
                
                if (confirm(`Are you sure you want to delete ${name} (${id})?`)) {
                    showMessage(`${name} (${id}) deleted successfully!`, 'success');
                }
            });
        });
        
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('tr');
                const id = row.cells[0].textContent;
                const name = row.cells[1].textContent;
                showMessage(`Viewing details for ${name} (${id})...`, 'info');
            });
        });
        
        // View all buttons
        document.querySelectorAll('.view-all-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const section = this.closest('.dashboard-section');
                const title = section.querySelector('h2').textContent;
                showMessage(`Redirecting to ${title} page...`, 'info');
            });
        });
        
        // Notification button
        document.querySelector('.notification-btn').addEventListener('click', function() {
            showMessage('Showing notifications...', 'info');
        });
        
        // Logout button
        document.getElementById('logoutBtn').addEventListener('click', function() {
            if (confirm('Are you sure you want to logout from admin panel?')) {
                localStorage.removeItem('pawfectCareAdmin');
                window.location.href = 'login.php';
            }
        });
        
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
                <div style="position: fixed; top: 100px; right: 20px; 
                           background-color: ${type === 'error' ? '#f8d7da' : type === 'success' ? '#d1e7dd' : '#cff4fc'}; 
                           color: ${type === 'error' ? '#721c24' : type === 'success' ? '#0f5132' : '#055160'}; 
                           padding: 15px 25px; border-radius: 10px; 
                           border: 1px solid ${type === 'error' ? '#f5c6cb' : type === 'success' ? '#badbcc' : '#b6effb'};
                           box-shadow: 0 5px 15px rgba(0,0,0,0.1); z-index: 3000; font-weight: 600; max-width: 300px;">
                    <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}"></i>
                    ${message}
                </div>
            `;
            
            document.body.appendChild(messageDiv);
            
            // Remove message after 3 seconds
            setTimeout(() => {
                messageDiv.remove();
            }, 3000);
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuBtn = document.getElementById('mobileMenuBtn');
            
            if (window.innerWidth <= 992 && sidebar.classList.contains('active')) {
                if (!sidebar.contains(event.target) && !menuBtn.contains(event.target)) {
                    sidebar.classList.remove('active');
                    menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                }
            }
        });
        
        // Check admin authentication on page load
        document.addEventListener('DOMContentLoaded', function() {
            showMessage('Welcome to Admin Dashboard!', 'info');
        });
    </script>
</body>
</html>