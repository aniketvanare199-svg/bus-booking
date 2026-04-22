<?php
session_start();
include('../db/connection.php');
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
$user_email = $_SESSION['user'];
$user_name = '';
$uq = mysqli_query($conn, "SELECT name FROM user WHERE email='" . mysqli_real_escape_string($conn, $user_email) . "'");
if($uq && $urow = mysqli_fetch_array($uq)){
    $user_name = $urow['name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | BUS-GO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
            --accent-blue: #2196F3;
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        body, html {
            margin: 0; padding: 0;
            height: 100%;
            font-family: 'Segoe UI', sans-serif;
            color: white;
            overflow: hidden;
        }

        /* Fixed Background */
        .bg-blur {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), 
                        url('https://images.unsplash.com/photo-1572675339312-3e8b094a544d?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
            background-size: cover;
            filter: blur(2px);
            transform: scale(1.1);
            z-index: -1;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            position: fixed;
            left: 0; top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-right: 1px solid var(--glass-border);
            z-index: 100;
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid var(--glass-border);
        }

        .sidebar-header h2 {
            font-size: 22px;
            letter-spacing: 2px;
            color: var(--accent-blue);
            margin: 0;
        }

        .nav-links { padding: 30px 0; }

        .nav-links a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: 0.3s;
            font-size: 15px;
        }

        .nav-links a i { margin-right: 15px; width: 20px; text-align: center; }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            box-shadow: inset 4px 0 0 var(--accent-blue);
        }

        /* --- TOP HEADER --- */
        .top-header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: flex-end; /* Pushes content to the right */
            padding: 0 40px;
            z-index: 90;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 15px;
            border-radius: 30px;
            border: 1px solid var(--glass-border);
        }

        .user-profile span {
            font-size: 14px;
            font-weight: 500;
        }

        .user-profile i {
            font-size: 20px;
            color: var(--accent-blue);
        }

        .logout-btn {
            margin-left: 20px;
            color: #ff5252;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout-btn:hover { color: #ff8a80; }

        
    </style>
</head>
<body>

<div class="bg-blur"></div>

<div class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-bus-alt"></i> BUS-GO</h2>
    </div>
    <nav class="nav-links">
        <a href="dashboard.php" style="background: rgba(255, 255, 255, 0.1); border-left: 4px solid var(--accent-blue);"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="searchbus.php"><i class="fas fa-search"></i> Search Bus</a>
        <a href="mybookings.php"><i class="fas fa-ticket-alt"></i> My Bookings</a>
        <a href="profile.php"><i class="fas fa-user-circle"></i> My Profile</a>
    </nav>
</div>

<header class="top-header">
    <div class="user-profile">
        <span><?php echo htmlspecialchars($user_name); ?></span>
        <i class="fas fa-user-circle"></i>
    </div>
    <a href="logout.php" class="logout-btn" title="Logout">
        <i class="fas fa-power-off"></i>
    </a>
</header>

<main style="margin-left: var(--sidebar-width); margin-top: var(--header-height); padding: 40px; height: calc(100vh - var(--header-height)); overflow-y: auto;">
    <h1 style="font-weight: 300; margin-bottom: 30px;">Welcome back, <strong><?php echo htmlspecialchars($user_name); ?>!</strong></h1>
    
    
</main>

</body>
</html>