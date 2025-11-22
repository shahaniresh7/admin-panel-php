<?php
require_once 'config.php';
if(!isset($_SESSION['admin'])){ header('Location: login.php'); exit; }
$admin = $_SESSION['admin'];
$cnt = $conn->query("SELECT COUNT(*) c FROM admins")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --secondary: #10b981;
            --dark-bg: #0f172a;
            --dark-card: #1e293b;
            --dark-border: #334155;
            --dark-text: #f1f5f9;
            --dark-text-secondary: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--dark-bg);
            color: var(--dark-text);
            min-height: 100vh;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--dark-card);
            padding: 30px 0;
            border-right: 1px solid var(--dark-border);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 0 25px 30px;
            border-bottom: 1px solid var(--dark-border);
            margin-bottom: 30px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .logo i {
            font-size: 32px;
            color: var(--primary);
        }

        .user-info {
            margin-top: 15px;
            padding: 15px;
            background: rgba(124, 58, 237, 0.1);
            border-radius: 10px;
            border: 1px solid rgba(124, 58, 237, 0.2);
        }

        .user-info .name {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .user-info .role {
            font-size: 13px;
            color: var(--dark-text-secondary);
        }

        .sidebar-menu {
            padding: 0 15px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 18px;
            color: var(--dark-text);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .menu-item:hover {
            background: rgba(124, 58, 237, 0.15);
            transform: translateX(5px);
        }

        .menu-item.active {
            background: rgba(124, 58, 237, 0.2);
            border-left: 3px solid var(--primary);
        }

        .menu-item i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }

        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark-text);
        }

        .top-actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.4);
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--dark-card);
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--dark-border);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .stat-info h3 {
            font-size: 14px;
            color: var(--dark-text-secondary);
            font-weight: 500;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 700;
            color: var(--dark-text);
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: var(--dark-card);
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            border: 1px solid var(--dark-border);
        }

        .card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--dark-border);
        }

        .card-icon {
            width: 45px;
            height: 45px;
            background: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark-text);
        }

        .upload-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .upload-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            background: rgba(30, 41, 59, 0.5);
            border-radius: 10px;
            text-decoration: none;
            color: var(--dark-text);
            transition: all 0.3s ease;
            border: 1px solid var(--dark-border);
        }

        .upload-item:hover {
            background: rgba(124, 58, 237, 0.15);
            transform: translateX(5px);
        }

        .upload-item-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .upload-item-icon {
            width: 35px;
            height: 35px;
            background: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }

        .upload-item-text {
            font-weight: 500;
        }

        .upload-item-arrow {
            color: var(--dark-text-secondary);
            font-size: 18px;
        }

        /* Admin Management Section */
        .admin-management {
            background: linear-gradient(135deg, var(--secondary) 0%, #059669 100%);
            padding: 30px;
            border-radius: 16px;
            color: white;
            text-align: center;
        }

        .admin-management h3 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .admin-management p {
            margin-bottom: 20px;
            opacity: 0.95;
        }

        .btn-admin {
            background: white;
            color: #059669;
            padding: 14px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                z-index: 1000;
            }

            .sidebar.mobile-visible {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-toggle {
                display: flex;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background: var(--primary);
                color: white;
                border: none;
                width: 45px;
                height: 45px;
                border-radius: 10px;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                cursor: pointer;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }

            .top-bar {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .page-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" id="mobileMenuToggle" style="display: none;">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" style="display: none;"></div>

    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-shield-alt"></i>
                    <span>Admin Panel</span>
                </div>
                <div class="user-info">
                    <div class="name"><?= htmlspecialchars($admin['username']) ?></div>
                    <div class="role">Administrator</div>
                </div>
            </div>

            <nav class="sidebar-menu">
                <a href="../login_admin/dashboard.php" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="../php_dashboard/index.php" class="menu-item">
                    <i class="fas fa-upload"></i>
                    <span>Yearly Case</span>
                </a>
                <a href="http://localhost:8502/" class="menu-item">
                    <i class="fas fa-upload"></i>
                    <span>Weather Forecast</span>
                </a>
                <a href="http://localhost:8501/" class="menu-item">
                    <i class="fas fa-upload"></i>
                    <span>Dengue Forecast</span>
                </a>       
                <?php if($admin['username']=='MainAdmin'): ?>
                <a href="add_admin.php" class="menu-item">
                    <i class="fas fa-user-plus"></i>
                    <span>Add New Admin</span>
                </a>
                <a href="manage_admins.php" class="menu-item">
                    <i class="fas fa-users-cog"></i>
                    <span>Manage Admins</span>
                </a>
                <?php endif; ?>
                <a href="logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <h1 class="page-title">Dashboard Overview</h1>
                <div class="top-actions">
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-info">
                            <h3>Total Admins</h3>
                            <div class="stat-value"><?= $cnt ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-info">
                            <h3>System Status</h3>
                            <div class="stat-value" style="font-size: 20px; color: var(--secondary);">Online</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-server"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cards Grid -->
            <div class="cards-grid">
                <!-- Upload Management Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <h2 class="card-title">Upload Management</h2>
                    </div>
                    <div class="upload-list">
                        <a href="../php_dashboard/index.php" class="upload-item">
                            <div class="upload-item-left">
                                <div class="upload-item-icon">
                                    <i class="fas fa-file-upload"></i>
                                </div>
                                <span class="upload-item-text">Yearly Case</span>
                            </div>
                            <i class="fas fa-arrow-right upload-item-arrow"></i>
                        </a>
                        <a href="http://localhost:8502/" class="upload-item">
                            <div class="upload-item-left">
                                <div class="upload-item-icon">
                                    <i class="fas fa-file-upload"></i>
                                </div>
                                <span class="upload-item-text">Weather Forecast</span>
                            </div>
                            <i class="fas fa-arrow-right upload-item-arrow"></i>
                        </a>
                        <a href="http://localhost:8501/" class="upload-item">
                            <div class="upload-item-left">
                                <div class="upload-item-icon">
                                    <i class="fas fa-file-upload"></i>
                                </div>
                                <span class="upload-item-text">Dengue Forecast</span>
                            </div>
                            <i class="fas fa-arrow-right upload-item-arrow"></i>
                        </a>
                    </div>
                </div>

                <!-- Admin Management Card (Only for MainAdmin) -->
                <?php if($admin['username']=='MainAdmin'): ?>
                <div class="card">
                    <div class="admin-management">
                        <div style="font-size: 50px; margin-bottom: 15px;">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h3>Administrator Control</h3>
                        <p>Manage system administrators and permissions</p>
                        <a href="manage_admins.php" class="btn-admin">
                            <i class="fas fa-cog"></i>
                            Manage Admins
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu functionality
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggle = document.getElementById('mobileMenuToggle');
            
            sidebar.classList.toggle('mobile-visible');
            overlay.style.display = overlay.style.display === 'block' ? 'none' : 'block';
        }

        // Show mobile menu toggle on small screens
        function checkScreenSize() {
            const toggle = document.getElementById('mobileMenuToggle');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (window.innerWidth <= 1024) {
                toggle.style.display = 'flex';
                overlay.style.display = 'none';
            } else {
                toggle.style.display = 'none';
                overlay.style.display = 'none';
                document.getElementById('sidebar').classList.remove('mobile-visible');
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            checkScreenSize();
            window.addEventListener('resize', checkScreenSize);
            
            document.getElementById('mobileMenuToggle').addEventListener('click', toggleSidebar);
            document.getElementById('sidebarOverlay').addEventListener('click', toggleSidebar);
        });
    </script>
</body>
</html>