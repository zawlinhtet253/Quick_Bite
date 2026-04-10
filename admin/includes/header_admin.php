<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - QuickBite</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #ff6600;
            --dark-bg: #1a1a1a;
            --light-bg: #f8f9fa;
            --text-gray: #6c757d;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: var(--light-bg);
            display: flex;
        }

        /* Sidebar Style */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--dark-bg);
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            transition: 0.3s;
        }

        .sidebar-brand {
            padding: 30px 25px;
            font-size: 24px;
            font-weight: bold;
            border-bottom: 1px solid #333;
        }

        .sidebar-brand span { color: var(--primary); }

        .sidebar-menu { padding: 20px 0; }
        .sidebar-menu ul { list-style: none; padding: 0; margin: 0; }
        
        .sidebar-menu li a {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            color: #adb5bd;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar-menu li a i { margin-right: 15px; width: 20px; font-size: 18px; }

        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background: rgba(255, 102, 0, 0.1);
            color: var(--primary);
            border-left: 4px solid var(--primary);
        }

        /* Main Content Style */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
        }

        .top-nav {
            background: #fff;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .content-body { padding: 30px; }

        .page-title { margin-bottom: 25px; }
        .page-title h2 { margin: 0; font-size: 22px; color: #333; }
        
        /* Card Helper */
        .admin-card {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            border: none;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <a href="../index.php" style="text-decoration: none; color: inherit; display: block;">
            Quick<span>Bite</span> 🍔
        </a>
    </div>
    <nav class="sidebar-menu">
        <ul>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <a href="index.php"><i class="fas fa-th-large"></i> Dashboard</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>">
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : '' ?>">
                <a href="menu.php"><i class="fas fa-utensils"></i> Menu Items</a>
            </li>
            <li class="<?= (basename($_SERVER['PHP_SELF']) == 'categories.php') ? 'active' : '' ?>">
                <a href="categories.php">
                    <i class="fas fa-list"></i> Categories
                </a>
            </li>
            <li class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
                <a href="users.php"><i class="fas fa-users"></i> Customers</a>
            </li>
            <hr style="border: 0; border-top: 1px solid #333; margin: 10px 20px;">
            <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Live Site</a></li>
            <li><a href="../_actions/logout.php" style="color: #ff4757;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>
</div>

<div class="main-wrapper">
    <header class="top-nav">
        <div class="search-bar">
            <i class="fas fa-search" style="color: #ccc;"></i>
            <input type="text" placeholder="Search orders..." style="border:none; outline:none; margin-left: 10px; width: 250px;">
        </div>
        <div class="admin-profile" style="display:flex; align-items:center; gap:12px;">
            <span style="font-weight: 500;">Admin User</span>
            <img src="https://ui-avatars.com/api/?name=Admin&background=ff6600&color=fff" width="35" style="border-radius:50%;">
        </div>
    </header>

    <div class="content-body">