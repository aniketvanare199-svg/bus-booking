<?php
session_start();
include('../db/connection.php');

// Security Check: Ensure Admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$admin_user = $_SESSION['admin'];
$msg = "";

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $type = $_POST['type'];
    $seats = $_POST['seats'];

    // Note: Use Prepared Statements for better security in a real app!
    $q = "INSERT INTO bus(bus_name, bus_type, total_seats) VALUES('$name', '$type', '$seats')";

    if(mysqli_query($conn, $q)){
        $msg = "<span style='color: #81c784;'>Bus Added Successfully!</span>";
    } else {
        $msg = "<span style='color: #e57373;'>Error adding bus.</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Bus | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.15);
            --accent-green: #4CAF50;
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
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=1469&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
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
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border);
            z-index: 100;
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid var(--glass-border);
            color: var(--accent-green);
            font-weight: bold;
            letter-spacing: 1px;
        }

        .nav-links { padding: 20px 0; }
        .nav-links a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: 0.3s;
        }
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255,255,255,0.05);
            color: white;
            box-shadow: inset 4px 0 0 var(--accent-green);
        }
        .nav-links a i { margin-right: 15px; width: 20px; text-align: center; }

        /* --- TOP HEADER --- */
        .top-header {
            position: fixed;
            top: 0; left: var(--sidebar-width); right: 0;
            height: var(--header-height);
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 40px;
            z-index: 90;
        }

        .admin-profile {
            display: flex; align-items: center; gap: 10px;
            background: rgba(255,255,255,0.1);
            padding: 5px 15px; border-radius: 20px;
            border: 1px solid var(--glass-border);
            font-size: 14px;
        }

        /* --- FORM STYLING --- */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - var(--header-height));
        }

        .form-box {
            background: var(--glass-bg);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            width: 400px;
            backdrop-filter: blur(10px);
            text-align: left;
        }

        .form-box h2 { text-align: center; margin-bottom: 25px; font-weight: 300; }

        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-size: 13px; color: #ccc; }

        input, select {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            background: rgba(255,255,255,0.1);
            border: 1px solid var(--glass-border);
            border-radius: 8px;
            color: white;
            outline: none;
        }

        /* Styling select dropdown options */
        select option { background: #333; color: white; }

        button {
            width: 100%;
            padding: 14px;
            background: var(--accent-green);
            border: none;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        button:hover { background: #45a049; transform: translateY(-2px); }

        .msg { text-align: center; margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>

<div class="bg-blur"></div>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-user-shield"></i> &nbsp; ADMIN PANEL
    </div>
    <nav class="nav-links">
        <a href="dashboard.php" style="background: rgba(255,255,255,0.05); color: white; box-shadow: inset 4px 0 0 var(--accent-color);">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="addbus.php"><i class="fas fa-plus-circle"></i> Add Bus</a>
        <a href="managebus.php"><i class="fas fa-bus"></i> Manage Buses</a>
        <a href="addroute.php"><i class="fas fa-route"></i> Add Route</a>
        <a href="manageroute.php"><i class="fas fa-directions"></i> Manage Routes</a>
        <a href="addschedule.php"><i class="fas fa-calendar-plus"></i> Add Schedule</a>
        <a href="viewschedule.php"><i class="fas fa-calendar-alt"></i> View Schedule</a>
        <a href="viewusers.php"><i class="fas fa-users"></i> View Users</a>
        <a href="viewbookings.php"><i class="fas fa-book"></i> View Bookings</a>
    </nav>
</div>

<header class="top-header">
    <div class="admin-profile">
        <span>Admin: <?php echo htmlspecialchars($admin_user); ?></span>
        <i class="fas fa-crown" style="color: #FFD700;"></i>
    </div>
    <a href="logout.php" style="margin-left: 20px; color: #ff5252; text-decoration: none; font-weight: bold; font-size: 14px;"><i class="fas fa-power-off"></i></a>
</header>

<div class="main-content">
    <div class="form-box">
        <h2>Add New Bus</h2>
        <form method="POST">
            <div class="form-group">
                <label for="name">Bus Name / Number</label>
                <input type="text" id="name" name="name" placeholder="e.g. Express 101" required>
            </div>

            <div class="form-group">
                <label for="type">Bus Category</label>
                <select id="type" name="type">
                    <option value="AC">AC Sleeper</option>
                    <option value="Non-AC">Non-AC Seater</option>
                    <option value="Luxury">Luxury / Volvo</option>
                </select>
            </div>

            <div class="form-group">
                <label for="seats">Total Seat Capacity</label>
                <input type="number" id="seats" name="seats" placeholder="e.g. 40" required>
            </div>

            <button name="add">Confirm & Add Bus</button>
        </form>
        <div class="msg"><?php echo $msg; ?></div>
    </div>
</div>

</body>
</html>