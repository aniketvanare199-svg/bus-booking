<?php
session_start();
include('../db/connection.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$pnr = $_GET['pnr'];
$user_id = $_SESSION['user_id'];

// Get all booking details for the PNR
$q = "SELECT booking.*, schedule.date, schedule.departure_time, schedule.fare, bus.bus_name, route.source, route.destination 
      FROM booking 
      JOIN schedule ON booking.schedule_id = schedule.id 
      JOIN bus ON schedule.bus_id = bus.id 
      JOIN route ON schedule.route_id = route.id 
      WHERE booking.pnr = '$pnr' AND booking.user_id = '$user_id'";
$res = mysqli_query($conn, $q);

if(mysqli_num_rows($res) == 0){
    die("Ticket Not Found");
}

$passengers = [];
while($row = mysqli_fetch_assoc($res)){
    $passengers[] = $row;
}
$first_row = $passengers[0];
$total_fare = count($passengers) * $first_row['fare'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Download Ticket | BusBooking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f4f4; color: #333; margin: 0; padding: 20px; }
        .ticket-container { max-width: 800px; margin: 0 auto; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden; }
        
        .header { background: #4CAF50; color: white; padding: 30px; text-align: center; position: relative; }
        .header h1 { margin: 0; font-size: 28px; }
        .header p { margin: 5px 0 0 0; opacity: 0.8; }
        
        .ticket-info { display: flex; gap: 30px; padding: 30px; border-bottom: 2px dashed #eee; }
        .detail-box { flex: 1; }
        .label { font-size: 11px; text-transform: uppercase; color: #888; font-weight: bold; }
        .value { font-size: 18px; font-weight: bold; margin-top: 5px; }

        .passengers-list { padding: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; border-bottom: 1px solid #eee; padding: 10px; color: #888; font-size: 13px; }
        td { border-bottom: 1px solid #f9f9f9; padding: 12px 10px; }
        
        .summary { background: #f9f9f9; padding: 30px; display: flex; justify-content: space-between; align-items: center; }
        .total-box { text-align: right; }

        .btn-print { background: #333; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; transition: 0.3s; margin: 20px 0; font-weight: bold; }
        .btn-print:hover { background: #555; }

        @media print {
            .btn-print { display: none; }
            body { background: white; padding: 0; }
            .ticket-container { box-shadow: none; border: 1px solid #eee; }
        }
    </style>
</head>
<body>

<div style="text-align: center; margin-bottom: 30px;">
    <a href="dashboard.php" style="color: #666; text-decoration: none; margin-right: 20px; font-size: 14px;"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="mybookings.php" style="color: #666; text-decoration: none; margin-right: 20px; font-size: 14px;"><i class="fas fa-arrow-left"></i> My Bookings</a>
    <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> Print Ticket</button>
</div>

<div class="ticket-container">
    <div class="header">
        <h1>BusBooking E-Ticket</h1>
        <p>Your journey with <?php echo $first_row['bus_name']; ?> is confirmed!</p>
    </div>

    <div class="ticket-info">
        <div class="detail-box">
            <span class="label">PNR / Transaction ID</span>
            <div class="value" style="color:#4CAF50; font-size: 24px; letter-spacing: 2px;"><?php echo $pnr; ?></div>
        </div>
        <div class="detail-box" style="text-align: right;">
            <span class="label">Status</span>
            <div class="value"><?php echo strtoupper($first_row['status']); ?></div>
        </div>
    </div>

    <div class="ticket-info">
        <div class="detail-box">
            <span class="label">From</span>
            <div class="value"><?php echo $first_row['source']; ?></div>
        </div>
        <div class="detail-box">
            <span class="label">To</span>
            <div class="value"><?php echo $first_row['destination']; ?></div>
        </div>
        <div class="detail-box" style="text-align: right;">
            <span class="label">Travel Date</span>
            <div class="value"><?php echo date('d M, Y', strtotime($first_row['date'])); ?> at <?php echo $first_row['departure_time']; ?></div>
        </div>
    </div>

    <div class="passengers-list">
        <span class="label">Passenger Details</span>
        <table>
            <thead>
                <tr>
                    <th>Seat No</th>
                    <th>Passenger Name</th>
                    <th>Phone Number</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($passengers as $p): ?>
                <tr>
                    <td><strong><?php echo $p['seat_no']; ?></strong></td>
                    <td><?php echo $p['passenger_name']; ?></td>
                    <td><?php echo $p['passenger_phone']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="summary">
        <div>
            <i class="fas fa-exclamation-circle" style="color:#888;"></i>
            <span style="font-size:12px; color:#888;"> Please carry this e-ticket during travel.</span>
        </div>
        <div class="total-box">
            <span class="label">Total Amount Paid</span>
            <div class="value" style="font-size: 24px;">₹<?php echo $total_fare; ?></div>
        </div>
    </div>
</div>

<p style="text-align: center; color:#888; font-size:12px; margin-top:20px;">
    Contact Support: support@busbooking.com | 1-800-BUS-OK
</p>

</body>
</html>
