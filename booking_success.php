<?php
session_start();
include('../db/connection.php');

if(!isset($_SESSION['pnr'])){
    header("Location: searchbus.php");
    exit();
}

$pnr = $_SESSION['pnr'];

// Fetch booking summary
$q = "SELECT booking.*, schedule.date, schedule.departure_time, bus.bus_name, route.source, route.destination 
      FROM booking 
      JOIN schedule ON booking.schedule_id = schedule.id 
      JOIN bus ON schedule.bus_id = bus.id 
      JOIN route ON schedule.route_id = route.id 
      WHERE booking.pnr = '$pnr'";
$res = mysqli_query($conn, $q);
$num_seats = mysqli_num_rows($res);

$booking_details = mysqli_fetch_assoc($res);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Success | BusBooking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --glass: rgba(255, 255, 255, 0.1);
            --border: rgba(255, 255, 255, 0.2);
            --accent: #4CAF50;
        }

        body, html {
            margin: 0; padding: 0; min-height: 100%;
            font-family: 'Segoe UI', sans-serif; color: white;
            background: #121212;
        }

        .bg {
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), 
                        url('https://images.unsplash.com/photo-1570125909232-eb263c188f7e?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8YnVzfGVufDB8fDB8fHwy') no-repeat center center fixed;
            background-size: cover; position: fixed; width: 100%; height: 100%;
            z-index: -1; filter: blur(10px);
        }

        .container {
            display: flex; justify-content: center; align-items: center; min-height: 100vh;
            padding: 20px;
        }

        .success-card {
            background: var(--glass); padding: 50px; border-radius: 30px;
            backdrop-filter: blur(20px); border: 1px solid var(--border);
            text-align: center; max-width: 600px; width: 100%;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .check-icon { font-size: 80px; color: var(--accent); margin-bottom: 20px; }
        
        .pnr-box {
            background: rgba(255,255,255,0.1); padding: 20px; border-radius: 15px;
            margin: 30px 0; border: 2px dashed var(--accent);
        }

        .pnr-val { font-size: 32px; font-weight: 800; letter-spacing: 5px; color: var(--accent); }

        .btn-group { display: flex; gap: 20px; justify-content: center; margin-top: 30px; }
        
        .btn {
            padding: 12px 30px; border-radius: 10px; font-weight: bold;
            text-decoration: none; transition: 0.3s;
        }
        .btn-green { background: var(--accent); color: white; }
        .btn-outline { border: 1px solid white; color: white; }

        .btn:hover { opacity: 0.8; transform: translateY(-2px); }

    </style>
</head>
<body>

<div class="bg"></div>

<div class="container">
    <div class="success-card">
        <i class="fas fa-check-circle check-icon"></i>
        <h1 style="margin:0;">Congratulations!</h1>
        <p style="opacity:0.8; font-size:18px;">Your booking has been confirmed.</p>
        
        <div class="pnr-box">
            <p style="margin:0; font-size:12px; opacity:0.6; text-transform:uppercase;">Transaction ID / PNR</p>
            <div class="pnr-val"><?php echo $pnr; ?></div>
        </div>

        <div style="text-align:left; margin-bottom:30px; background:rgba(0,0,0,0.2); padding:20px; border-radius:15px;">
            <p style="margin:0 0 10px 0; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:5px;">
                <strong>Journey Details</strong>
            </p>
            <p style="margin:5px 0;"><strong>Route:</strong> <?php echo $booking_details['source']; ?> to <?php echo $booking_details['destination']; ?></p>
            <p style="margin:5px 0;"><strong>Bus:</strong> <?php echo $booking_details['bus_name']; ?></p>
            <p style="margin:5px 0;"><strong>Date:</strong> <?php echo $booking_details['date']; ?></p>
            <p style="margin:5px 0;"><strong>Seats:</strong> <?php echo $num_seats; ?> Seat(s) Booked</p>
        </div>

        <div class="btn-group">
            <a href="mybookings.php" class="btn btn-green">Go to My Bookings</a>
            <a href="searchbus.php" class="btn btn-outline">Book Another Ticket</a>
        </div>
    </div>
</div>

</body>
</html>
