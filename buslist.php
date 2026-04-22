<?php
session_start();
include('../db/connection.php');

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
$user_email = $_SESSION['user'];

// Check if search data was actually sent
if(!isset($_POST['search'])){
    header("Location: searchbus.php");
    exit();
}

$source      = mysqli_real_escape_string($conn, $_POST['source']);
$destination = mysqli_real_escape_string($conn, $_POST['destination']);
$date        = $_POST['date'];
$num_seats   = intval(isset($_POST['num_seats']) ? $_POST['num_seats'] : 1);
if($num_seats < 1 || $num_seats > 6) $num_seats = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Buses | BusBooking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --glass: rgba(255, 255, 255, 0.1);
            --border: rgba(255, 255, 255, 0.15);
            --accent: #4CAF50;
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        body, html {
            margin: 0; padding: 0; min-height: 100%;
            font-family: 'Segoe UI', sans-serif; color: white; overflow-x: hidden;
        }

        .bg-blur {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), 
                        url('https://images.unsplash.com/photo-1520105072000-f44fc083e508?q=80&w=1631&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
            background-size: cover; z-index: -1; filter: blur(2px);
        }

        /* --- SIDEBAR --- */
        .sidebar {
            position: fixed; left: 0; top: 0; width: var(--sidebar-width); height: 100vh;
            background: rgba(0, 0, 0, 0.2); backdrop-filter: blur(25px);
            border-right: 1px solid var(--border); z-index: 100;
        }
        .sidebar-header {
            height: var(--header-height); display: flex; align-items: center; justify-content: center;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-header h2 { font-size: 22px; letter-spacing: 2px; color: var(--accent); margin: 0; }
        .nav-links { padding: 30px 0; }
        .nav-links a {
            display: flex; align-items: center; padding: 15px 25px; color: rgba(255,255,255,0.8);
            text-decoration: none; transition: 0.3s; font-size: 15px;
        }
        .nav-links a i { margin-right: 15px; width: 20px; text-align: center; }
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255, 255, 255, 0.1); color: white; box-shadow: inset 4px 0 0 var(--accent);
        }

        /* --- TOP HEADER --- */
        .top-header {
            position: fixed; top: 0; left: var(--sidebar-width); right: 0; height: var(--header-height);
            background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border); display: flex; align-items: center;
            justify-content: flex-end; padding: 0 40px; z-index: 90;
        }
        .user-profile {
            display: flex; align-items: center; gap: 15px; background: rgba(255, 255, 255, 0.1);
            padding: 8px 15px; border-radius: 30px; border: 1px solid var(--border);
        }

        .main-content {
            margin-left: var(--sidebar-width); margin-top: var(--header-height);
            padding: 40px; width: calc(100% - var(--sidebar-width) - 80px);
        }

        /* Search Result Header */
        .search-info {
            background: var(--glass); padding: 20px 30px; border-radius: 15px;
            backdrop-filter: blur(10px); border: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 30px;
        }

        .bus-card {
            background: var(--glass); margin-bottom: 20px; padding: 25px;
            border-radius: 20px; border: 1px solid var(--border);
            backdrop-filter: blur(15px); display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr; align-items: center;
            transition: 0.3s;
        }

        .bus-card:hover { transform: scale(1.01); background: rgba(255,255,255,0.15); }
        .bus-details h3 { margin: 0; color: var(--accent); }
        .bus-details span { font-size: 13px; opacity: 0.7; }
        .time-info div { font-size: 18px; font-weight: bold; }
        .price-info { font-size: 22px; font-weight: bold; color: white; }

        .btn-book {
            background: var(--accent); color: white; text-decoration: none;
            padding: 12px 25px; border-radius: 10px; font-weight: bold;
            text-align: center; transition: 0.3s;
        }
        .btn-book:hover { box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4); }

        .btn-back {
            color: #ccc; text-decoration: none; font-size: 14px; margin-bottom: 20px; display: inline-block;
            transition: 0.3s;
        }
        .btn-back:hover { color: var(--accent); }

        .no-results {
            text-align: center; padding: 50px; background: var(--glass);
            border-radius: 20px; border: 1px solid var(--border);
        }
    </style>
</head>
<body>

<div class="bg-blur"></div>

<div class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-bus-alt"></i> BUS-GO</h2>
    </div>
    <nav class="nav-links">
        <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="searchbus.php" class="active"><i class="fas fa-search"></i> Search Bus</a>
        <a href="mybookings.php"><i class="fas fa-ticket-alt"></i> My Bookings</a>
        <a href="profile.php"><i class="fas fa-user-circle"></i> My Profile</a>
    </nav>
</div>

<header class="top-header">
    <div class="user-profile">
        <span><?php echo htmlspecialchars($user_email); ?></span>
        <i class="fas fa-user-circle"></i>
    </div>
    <a href="logout.php" style="margin-left: 20px; color: #ff5252; text-decoration: none;"><i class="fas fa-power-off"></i></a>
</header>

<div class="main-content">
    <a href="searchbus.php" class="btn-back"><i class="fas fa-arrow-left"></i> Change Search Criteria</a>

    <div class="search-info">
        <div>
            <span style="opacity: 0.6; font-size: 12px; text-transform: uppercase;">Route</span>
            <div style="font-size: 18px; font-weight: bold;">
                <?php echo $source; ?> <i class="fas fa-arrow-right" style="font-size: 14px; margin: 0 10px; color: var(--accent);"></i> <?php echo $destination; ?>
            </div>
        </div>
        <div style="text-align: right;">
            <span style="opacity: 0.6; font-size: 12px; text-transform: uppercase;">Date</span>
            <div style="font-size: 18px; font-weight: bold;"><?php echo date('d M, Y', strtotime($date)); ?></div>
        </div>
    </div>

    <?php
    $q = mysqli_query($conn, "SELECT schedule.id, bus.bus_name, 
        route.source, route.destination, 
        schedule.date, schedule.departure_time, 
        schedule.fare 
        FROM schedule 
        JOIN bus ON schedule.bus_id = bus.id 
        JOIN route ON schedule.route_id = route.id 
        WHERE route.source = '$source' 
        AND route.destination = '$destination' 
        AND schedule.date = '$date'");

    if(mysqli_num_rows($q) > 0) {
        while($row = mysqli_fetch_array($q)) {
    ?>
        <div class="bus-card">
            <div class="bus-details">
                <h3><?php echo $row['bus_name']; ?></h3>
                <span>Express Service • Premium Seats</span>
            </div>
            <div class="time-info">
                <span style="opacity: 0.6; font-size: 11px;">DEPARTURE</span>
                <div><?php echo $row['departure_time']; ?></div>
            </div>
            <div class="price-info">
                ₹<?php echo $row['fare']; ?>
            </div>
            <a href="seat_selection.php?id=<?php echo $row['id']; ?>&seats=<?php echo $num_seats; ?>" class="btn-book">Select Seats</a>
        </div>
    <?php 
        } 
    } else {
        echo "<div class='no-results'>
                <i class='fas fa-bus-slash' style='font-size: 40px; margin-bottom: 20px; opacity: 0.5;'></i>
                <h3>No Buses Found</h3>
                <p style='opacity: 0.7;'>We couldn't find any buses for this route on the selected date.</p>
                <br>
                <a href='searchbus.php' style='color: var(--accent); text-decoration: none;'>Try another search</a>
              </div>";
    }
    ?>
</div>

</body>
</html>