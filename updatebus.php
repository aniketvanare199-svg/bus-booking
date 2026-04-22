<?php
session_start();
include('../db/connection.php');

// Security Check
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
$admin_user = $_SESSION['admin'];

// Get Bus ID
if(isset($_GET['id'])){
    $id = $_GET['id'];
} else {
    header("Location: managebus.php");
    exit();
}

// Fetch Current Data
$q = mysqli_query($conn, "SELECT * FROM bus WHERE id='$id'");
$row = mysqli_fetch_array($q);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $type = $_POST['type'];
    $seats = $_POST['seats'];

    // Update Query (Peer Note: Use prepared statements in production!)
    $u = "UPDATE bus SET 
          bus_name='$name', 
          bus_type='$type', 
          total_seats='$seats' 
          WHERE id='$id'";

    if(mysqli_query($conn, $u)){
        header("Location: managebus.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Bus | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.15);
            --accent-blue: #2196F3;
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        body, html {
            margin: 0; padding: 0; height: 100%;
            font-family: 'Segoe UI', sans-serif; color: white; overflow: hidden;
        }

        .bg-blur {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1620629228754-6ed8b519bd0f?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
            background-size: cover; filter: blur(2px); transform: scale(1.1); z-index: -1;
        }

        /* Sidebar & Header (Consistent with other pages) */
        .sidebar {
            position: fixed; left: 0; top: 0; width: var(--sidebar-width); height: 100vh;
            background: rgba(0, 0, 0, 0.3); backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border); z-index: 100;
        }
        .sidebar-header {
            height: var(--header-height); display: flex; align-items: center; justify-content: center;
            border-bottom: 1px solid var(--glass-border); color: #4CAF50; font-weight: bold;
        }
        .nav-links a {
            display: flex; align-items: center; padding: 15px 25px; color: rgba(255,255,255,0.7);
            text-decoration: none; transition: 0.3s;
        }
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255,255,255,0.05); color: white; box-shadow: inset 4px 0 0 var(--accent-blue);
        }
        .nav-links a i { margin-right: 15px; width: 20px; text-align: center; }

        .top-header {
            position: fixed; top: 0; left: var(--sidebar-width); right: 0; height: var(--header-height);
            background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border); display: flex; align-items: center;
            justify-content: flex-end; padding: 0 40px; z-index: 90;
        }

        /* Form Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 40px;
            display: flex; justify-content: center; align-items: center;
            height: calc(100vh - var(--header-height));
        }

        .form-box {
            background: var(--glass-bg);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            width: 400px;
            backdrop-filter: blur(10px);
        }

        .form-box h2 { text-align: center; margin-bottom: 25px; font-weight: 300; }

        .form-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 8px; font-size: 14px; color: rgba(255,255,255,0.8); }

        input, select {
            width: 100%; padding: 12px; box-sizing: border-box;
            background: rgba(255,255,255,0.1); border: 1px solid var(--glass-border);
            border-radius: 8px; color: white; outline: none; transition: 0.3s;
        }

        input:focus { border-color: var(--accent-blue); background: rgba(255,255,255,0.2); }

        select option { background: #333; color: white; }

        .btn-update {
            width: 100%; padding: 14px; background: var(--accent-blue);
            border: none; color: white; border-radius: 8px; font-weight: bold;
            cursor: pointer; transition: 0.3s; margin-top: 10px;
        }

        .btn-update:hover { background: #1e88e5; transform: translateY(-2px); }
        
        .back-link {
            display: block; text-align: center; margin-top: 20px;
            color: rgba(255,255,255,0.6); text-decoration: none; font-size: 14px;
        }
        .back-link:hover { color: white; }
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
    <div style="background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 20px; border: 1px solid var(--glass-border);">
        <span style="font-size: 14px;">Edit Bus ID: #<?php echo htmlspecialchars($id); ?></span>
    </div>
    <a href="logout.php" style="margin-left: 20px; color: #ff5252; text-decoration: none; font-weight: bold; font-size: 14px;"><i class="fas fa-power-off"></i></a>
</header>

<div class="main-content">
    <div class="form-box">
        <h2><i class="fas fa-edit"></i> Update Bus</h2>
        
        <form method="POST">
            <div class="form-group">
                <label>Bus Name / Number</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($row['bus_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Bus Category</label>
                <select name="type">
                    <option value="AC" <?php if($row['bus_type'] == 'AC') echo 'selected'; ?>>AC Sleeper</option>
                    <option value="Non-AC" <?php if($row['bus_type'] == 'Non-AC') echo 'selected'; ?>>Non-AC Seater</option>
                    <option value="Luxury" <?php if($row['bus_type'] == 'Luxury') echo 'selected'; ?>>Luxury / Volvo</option>
                </select>
            </div>

            <div class="form-group">
                <label>Total Seat Capacity</label>
                <input type="number" name="seats" value="<?php echo htmlspecialchars($row['total_seats']); ?>" required>
            </div>

            <button name="update" class="btn-update">Save Changes</button>
        </form>
        
        <a href="managebus.php" class="back-link">← Cancel and Go Back</a>
    </div>
</div>

</body>
</html>