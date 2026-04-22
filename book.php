<?php
session_start();
include('../db/connection.php');

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$email = $_SESSION['user'];
$schedule_id = $_GET['id'];
/* FETCH BUS DETAILS */

$d=mysqli_query($conn,"SELECT bus.bus_name,
route.source,route.destination,
schedule.date,schedule.departure_time,
schedule.fare
FROM schedule
JOIN bus ON schedule.bus_id=bus.id
JOIN route ON schedule.route_id=route.id
WHERE schedule.id='$schedule_id'");

$details=mysqli_fetch_array($d);

$msg="";

if(isset($_POST['book'])){
    $seat = $_POST['seat'];

    $q="INSERT INTO booking(user_email,schedule_id,seat_no)
    VALUES('$email','$schedule_id','$seat')";

    if(mysqli_query($conn,$q)){
    header("Location: mybookings.php");
}
    else{
        $msg="Error!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Booking | BusBooking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --glass: rgba(255, 255, 255, 0.1);
            --border: rgba(255, 255, 255, 0.2);
            --accent: #4CAF50;
        }

        body, html {
            margin: 0; padding: 0; height: 100%;
            font-family: 'Segoe UI', sans-serif; color: white;
        }

        .bg {
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), 
                        url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=1469&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
            background-size: cover; height: 100%; width: 100%;
            position: fixed; z-index: -1; filter: blur(10px);
        }

        .container {
            display: flex; justify-content: center; align-items: center; height: 100vh;
        }

        .ticket-card {
            background: white; color: #333; width: 400px; border-radius: 20px;
            overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            position: relative;
        }

        /* The "Stub" effect */
        .ticket-card::after {
            content: ''; position: absolute; left: -15px; top: 70%;
            width: 30px; height: 30px; background: #1a1a1a; border-radius: 50%;
        }
        .ticket-card::before {
            content: ''; position: absolute; right: -15px; top: 70%;
            width: 30px; height: 30px; background: #1a1a1a; border-radius: 50%;
        }

        .ticket-header {
            background: var(--accent); color: white; padding: 25px; text-align: center;
        }

        .ticket-body { padding: 30px; }

        .info-row { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .label { font-size: 12px; color: #888; text-transform: uppercase; display: block; }
        .val { font-weight: bold; font-size: 16px; }

        .dashed-line { border-top: 2px dashed #eee; margin: 20px 0; }

        .price-section { text-align: center; padding: 10px 0; }
        .total-price { font-size: 32px; font-weight: 800; color: #333; }

        .btn-confirm {
            width: 100%; padding: 15px; background: var(--accent);
            border: none; color: white; font-weight: bold; font-size: 16px;
            cursor: pointer; transition: 0.3s;
        }
        .btn-confirm:hover { background: #388E3C; }

        .cancel-link {
            display: block; text-align: center; margin-top: 15px;
            color: #888; text-decoration: none; font-size: 14px;
        }
    </style>
</head>
<body>

<div class="bg"></div>

<div class="container">
    <div class="ticket-card">
        <div class="ticket-header">
            <i class="fas fa-ticket-alt fa-2x"></i>
            <h3 style="margin: 10px 0 0 0;">Review Your Ticket</h3>
        </div>

        <div class="ticket-body">
            <div class="info-row">
                <div>
                    <span class="label">Passenger</span>
                    <span class="val"><?php echo $_SESSION['user']; ?></span>
                </div>
                <div style="text-align: right;">
                    <span class="label">Bus Service</span>
                    <span class="val"><?php echo $details['bus_name']; ?></span>
                </div>
            </div>

            <div class="info-row">
                <div>
                    <span class="label">From</span>
                    <span class="val"><?php echo $details['source']; ?></span>
                </div>
                <div style="text-align: right;">
                    <span class="label">To</span>
                    <span class="val"><?php echo $details['destination']; ?></span>
                </div>
            </div>

            <div class="info-row">
                <div>
                    <span class="label">Date</span>
                    <span class="val"><?php echo date('M d, Y', strtotime($details['date'])); ?></span>
                </div>
                <div style="text-align: right;">
                    <span class="label">Time</span>
                    <span class="val"><?php echo $details['departure_time']; ?></span>
                </div>
            </div>

            <div class="dashed-line"></div>

            <div class="price-section">
                <span class="label">Total Fare</span>
                <span class="total-price">₹<?php echo number_format($details['fare'], 2); ?></span>
            </div>

            <form method="POST">
                <button name="book" class="btn-confirm">CONFIRM & PAY</button>
            </form>

            <a href="searchbus.php" class="cancel-link">Cancel and Go Back</a>
        </div>
    </div>
</div>

</body>
</html>