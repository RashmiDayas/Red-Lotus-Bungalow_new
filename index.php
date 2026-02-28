<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }
require_once '../config/database.php';

// Simple Router logic
 $page = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Red Lotus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; --primary: #9B1B30; --gold: #D4AF37; --dark: #121212; --light: #1e1e1e; }
        body { background-color: var(--dark); color: #ddd; font-family: 'Montserrat', sans-serif; overflow-x: hidden; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0; background: var(--light); border-right: 1px solid #333; z-index: 1000; transition: all 0.3s; }
        .sidebar-brand { padding: 20px; font-size: 1.5rem; font-weight: bold; color: var(--gold); border-bottom: 1px solid #333; text-align: center; }
        .nav-link { color: #aaa; padding: 15px 20px; display: block; text-decoration: none; border-left: 4px solid transparent; }
        .nav-link:hover, .nav-link.active { background: #252525; color: white; border-left-color: var(--gold); }
        .nav-link i { width: 25px; }
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        .card { background: var(--light); border: none; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.3); }
        .stat-card { border-left: 4px solid var(--gold); }
        .table { color: #ccc; }
        .table th { background-color: #252525; color: var(--gold); border-color: #444; }
        .table td { background-color: white; /* White Cell Background */
                  color: #333; /* Black Cell Text */
                  border-color: #dee2e6;
                  vertical-align: middle;}
        .btn-sm { padding: 5px 10px; font-size: 0.8rem; }
        
        /* Custom Form Styles */
        .form-control, .form-select { background-color: #2a2a2a; border: 1px solid #444; color: white; }
        .form-control:focus { background-color: #2a2a2a; color: white; border-color: var(--gold); box-shadow: none; }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-brand">RED LOTUS</div>
        <nav>
            <a href="?page=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="?page=bookings" class="nav-link <?= $page == 'bookings' ? 'active' : '' ?>"><i class="fas fa-calendar-check"></i> Bookings</a>
            <a href="?page=rooms" class="nav-link <?= $page == 'rooms' ? 'active' : '' ?>"><i class="fas fa-bed"></i> Rooms</a>
            <a href="?page=settings" class="nav-link <?= $page == 'settings' ? 'active' : '' ?>"><i class="fas fa-cogs"></i> Settings</a>
            <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <?php
        // Load content based on page
        if ($page == 'dashboard') include 'content_dashboard.php';
        elseif ($page == 'bookings') include 'content_bookings.php';
        elseif ($page == 'rooms') include 'content_rooms.php';
        elseif ($page == 'settings') include 'content_settings.php';
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>