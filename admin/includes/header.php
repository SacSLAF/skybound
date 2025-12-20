<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/Student.php';
require_once '../classes/School.php';
require_once '../classes/Camp.php';

// Authentication check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$database = new Database();
$student = new Student($database);
$school = new School($database);
$camp = new Camp($database);

// Get admin info
$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['admin_name'];
$admin_role = $_SESSION['admin_role'];
$camp_id = $_SESSION['camp_id'];

// If camp admin, filter data by camp
$camp_filter = ($admin_role == 'camp_admin' && $camp_id) ? $camp_id : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Bound Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-styles.css">
    <link rel="stylesheet" href="../assets/css/table-styles.css">
    <link rel="stylesheet" href="../assets/css/form-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-plane"></i>
                    <h2>Sky Bound</h2>
                </div>
                <div class="admin-info">
                    <div class="admin-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="admin-details">
                        <h4><?php echo htmlspecialchars($admin_name); ?></h4>
                        <span class="role-badge"><?php echo ucfirst($admin_role); ?></span>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="students.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'students.php' ? 'active' : ''; ?>">
                            <i class="fas fa-users"></i>
                            <span>Students</span>
                        </a>
                    </li>
                    <li>
                        <a href="schools.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'schools.php' ? 'active' : ''; ?>">
                            <i class="fas fa-school"></i>
                            <span>Schools</span>
                        </a>
                    </li>
                    <li>
                        <a href="camps.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'camps.php' ? 'active' : ''; ?>">
                            <i class="fas fa-campground"></i>
                            <span>Camps</span>
                        </a>
                    </li>
                    <li>
                        <a href="export.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'export.php' ? 'active' : ''; ?>">
                            <i class="fas fa-file-export"></i>
                            <span>Export Data</span>
                        </a>
                    </li>
                    <?php if ($admin_role == 'superadmin'): ?>
                    <li class="nav-divider">Administration</li>
                    <li>
                        <a href="admins.php">
                            <i class="fas fa-user-cog"></i>
                            <span>Admins</span>
                        </a>
                    </li>
                    <li>
                        <a href="settings.php">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-left">
                    <button class="sidebar-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 id="page-title"><?php echo $page_title ?? 'Dashboard'; ?></h1>
                </div>
                <div class="header-right">
                    <div class="header-actions">
                        <!-- <button class="btn-notification">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">3</span>
                        </button> -->
                        <div class="current-date">
                            <i class="fas fa-calendar"></i>
                            <span><?php echo date('F j, Y'); ?></span>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Content Area -->
            <!-- <main class="content-area"></main> -->