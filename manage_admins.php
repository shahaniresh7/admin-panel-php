<?php
require_once 'config.php';
if ($_SESSION['admin']['username'] != 'MainAdmin') { 
    die('No Access'); 
}

if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    if ($id != 1) {
        $conn->query("DELETE FROM admins WHERE id=$id");
    }
}

$res = $conn->query("SELECT * FROM admins ORDER BY id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admins</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --secondary: #10b981;
            --danger: #ef4444;
            --danger-dark: #dc2626;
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
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header {
            background: var(--dark-card);
            padding: 20px;
            border-bottom: 1px solid var(--dark-border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
        }

        .logo i {
            font-size: 28px;
            color: var(--primary);
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: var(--dark-text);
            font-size: 24px;
            cursor: pointer;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        /* Main Content */
        .main-content {
            display: flex;
            flex: 1;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            padding: 20px;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--dark-card);
            border-radius: 16px;
            padding: 25px;
            margin-right: 25px;
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            color: var(--dark-text);
            text-decoration: none;
            border-radius: 12px;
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

        /* Content Area */
        .content-area {
            flex: 1;
        }

        .page-header {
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

        .btn {
            padding: 12px 24px;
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
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: var(--danger-dark);
            transform: translateY(-2px);
        }

        /* Admins Table */
        .admins-table-container {
            background: var(--dark-card);
            border-radius: 16px;
            padding: 30px;
            border: 1px solid var(--dark-border);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .table-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark-text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-title i {
            color: var(--primary);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: var(--dark-card);
            border-radius: 12px;
            overflow: hidden;
        }

        .table th {
            background: rgba(124, 58, 237, 0.1);
            padding: 16px 20px;
            text-align: left;
            color: var(--dark-text);
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--dark-border);
        }

        .table td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--dark-border);
            color: var(--dark-text);
        }

        .table tr {
            transition: all 0.3s ease;
        }

        .table tr:hover {
            background: rgba(124, 58, 237, 0.05);
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        /* Status Badges */
        .main-admin-badge {
            background: linear-gradient(135deg, var(--secondary) 0%, #059669 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .regular-admin-badge {
            background: var(--primary);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 12px;
            border-radius: 8px;
        }

        .btn-danger-sm {
            background: var(--danger);
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-danger-sm:hover {
            background: var(--danger-dark);
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--dark-text-secondary);
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            color: var(--dark-border);
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: var(--dark-text);
        }

        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .main-content {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                margin-right: 0;
                margin-bottom: 25px;
                position: static;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-wrap: wrap;
                gap: 15px;
            }

            .mobile-menu-btn {
                display: block;
            }

            .user-info {
                margin-left: auto;
            }

            .page-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .page-title {
                font-size: 24px;
            }

            .table {
                display: block;
                overflow-x: auto;
            }

            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }

            .btn-sm {
                padding: 6px 12px;
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            .header {
                padding: 15px;
            }

            .logo {
                font-size: 18px;
            }

            .main-content {
                padding: 15px;
            }

            .admins-table-container {
                padding: 20px;
            }

            .table th,
            .table td {
                padding: 12px 15px;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-shield-alt"></i>
                <span>Admin Panel</span>
            </div>
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            <div class="user-info">
                <div class="user-details">
                    <div class="user-name"><?= htmlspecialchars($_SESSION['admin']['username']) ?></div>
                    <div class="user-role">Main Administrator</div>
                </div>
                <div class="user-avatar">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Sidebar -->
        <nav class="sidebar fade-in">
            <div class="sidebar-menu">
                <a href="dashboard.php" class="menu-item">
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
                <a href="../login_admin/add_admin.php" class="menu-item">
                    <i class="fas fa-user-plus"></i>
                    <span>Add New Admin</span>
                </a>
                <a href="manage_admins.php" class="menu-item active">
                    <i class="fas fa-users-cog"></i>
                    <span>Manage Admins</span>
                </a>
                <a href="logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Page Header -->
            <div class="page-header fade-in">
                <h1 class="page-title">Manage Administrators</h1>
                <a href="add_admin.php" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i>
                    Add New Admin
                </a>
            </div>

            <!-- Admins Table -->
            <div class="admins-table-container fade-in">
                <div class="table-header">
                    <h2 class="table-title">
                        <i class="fas fa-users"></i>
                        System Administrators
                    </h2>
                </div>

                <?php if ($res->num_rows > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Area</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 32px; height: 32px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <?= htmlspecialchars($r['username']) ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($r['area']) ?></td>
                            <td>
                                <?php if ($r['id'] == 1): ?>
                                    <span class="main-admin-badge">
                                        <i class="fas fa-crown"></i> Main Admin
                                    </span>
                                <?php else: ?>
                                    <span class="regular-admin-badge">
                                        <i class="fas fa-user"></i> Admin
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($r['id'] != 1): ?>
                                    <div class="action-buttons">
                                        <a href="?del=<?= $r['id'] ?>" 
                                           class="btn btn-sm btn-danger-sm"
                                           onclick="return confirm('Are you sure you want to delete admin <?= htmlspecialchars($r['username']) ?>? This action cannot be undone.');">
                                            <i class="fas fa-trash"></i>
                                            Delete
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span style="color: var(--dark-text-secondary); font-style: italic;">
                                        Protected
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <h3>No Administrators Found</h3>
                    <p>There are no administrators in the system yet.</p>
                    <a href="add_admin.php" class="btn btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-user-plus"></i>
                        Add First Admin
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu functionality
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.style.display = sidebar.style.display === 'none' ? 'block' : 'none';
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.querySelector('.sidebar');
            if (window.innerWidth > 1024) {
                sidebar.style.display = 'block';
            }
        });

        // Add animation delays for cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.fade-in');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>