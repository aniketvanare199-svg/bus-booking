<?php
session_start();
include('../db/connection.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_POST['confirm'])){
    header("Location: searchbus.php");
    exit();
}

$schedule_id = $_POST['schedule_id'];
$selected_seats = $_POST['selected_seats'];
$total_amount = $_POST['total_amount'];
$passenger_names = $_POST['passenger_name'];
$passenger_phones = $_POST['passenger_phone'];
$seat_nos = $_POST['seat_no'];
$user_email = $_SESSION['user'];

// Fetch journey details for summary
$q = mysqli_query($conn, "SELECT schedule.*, bus.bus_name, route.source, route.destination 
    FROM schedule 
    JOIN bus ON schedule.bus_id = bus.id 
    JOIN route ON schedule.route_id = route.id 
    WHERE schedule.id = '$schedule_id'");
$journey = mysqli_fetch_array($q);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secured Payment | BUS-GO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --glass: rgba(255, 255, 255, 0.08);
            --border: rgba(255, 255, 255, 0.15);
            --accent: #2196F3;
            --header-height: 70px;
        }

        body, html {
            margin: 0; padding: 0; min-height: 100%;
            font-family: 'Segoe UI', sans-serif; color: white;
            overflow-x: hidden;
        }

        .bg-blur {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1564694202883-46e7448c1b26?q=80&w=764&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
            background-size: cover; z-index: -1; filter: blur(2px);
        }

        /* --- TOP HEADER --- */
        .top-header {
            position: fixed; top: 0; left: 0; right: 0; height: var(--header-height);
            background: rgba(0,0,0,0.3); backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border); display: flex; align-items: center;
            justify-content: space-between; padding: 0 40px; z-index: 90;
        }

        .back-btn { color: white; text-decoration: none; font-size: 14px; font-weight: bold; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .back-btn:hover { color: var(--accent); transform: translateX(-5px); }

        .container {
            width: 90%; max-width: 900px; margin: 110px auto 40px;
            display: grid; grid-template-columns: 1fr 350px; gap: 30px;
        }

        .payment-card {
            background: var(--glass); padding: 40px; border-radius: 24px;
            backdrop-filter: blur(15px); border: 1px solid var(--border);
        }

        .summary-card {
            background: var(--glass); padding: 25px; border-radius: 24px;
            backdrop-filter: blur(15px); border: 1px solid var(--border);
            height: fit-content; position: sticky; top: 110px;
        }

        .btn-pay {
            width: 100%; padding: 18px; background: #4CAF50; border: none;
            border-radius: 12px; color: white; font-weight: bold; font-size: 18px;
            cursor: pointer; margin-top: 30px; transition: 0.3s;
            box-shadow: 0 10px 20px rgba(76,175,80,0.3);
        }
        .btn-pay:hover { background: #45a049; transform: translateY(-3px); }

        .input-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 8px; font-size: 12px; opacity: 0.6; text-transform: uppercase; }
        input {
            width: 100%; padding: 14px; box-sizing: border-box; background: rgba(255,255,255,0.1);
            border: 1px solid var(--border); border-radius: 10px; color: white; outline: none; transition: 0.3s; font-size: 16px;
        }
        input:focus { border-color: var(--accent); background: rgba(255,255,255,0.15); }

        .info-row { display: flex; justify-content: space-between; margin-bottom: 12px; }
        .info-label { opacity: 0.6; font-size: 13px; }
        .info-val { font-weight: bold; }
        
        .card-preview {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            height: 180px; width: 100%; border-radius: 15px; margin-bottom: 30px;
            padding: 25px; box-sizing: border-box; display: flex; flex-direction: column;
            justify-content: space-between; box-shadow: 0 8px 16px rgba(0,0,0,0.4);
        }
    </style>
</head>
<body>

<div class="bg-blur"></div>

<header class="top-header">
    <a href="passenger_details.php" class="back-btn" onclick="history.back(); return false;">
        <i class="fas fa-arrow-left"></i> Edit Passengers
    </a>
    <div style="font-weight: bold; color: var(--accent); font-size: 18px;">
        <i class="fas fa-bus-alt"></i> BUS-GO
    </div>
    <div style="font-size: 14px; opacity: 0.8;">
        User: <?php echo htmlspecialchars($user_email); ?>
    </div>
</header>

<div class="container">
    <div class="payment-card">
        <h2 style="margin-top:0; font-weight: 300;"><i class="fas fa-shield-alt"></i> Secured Payment</h2>
        <p style="opacity:0.6; margin-bottom: 30px; font-size: 14px;">You will be redirected to PayU — a secure, encrypted payment gateway.</p>

        <div class="card-preview">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <i class="fas fa-sim-card fa-2x" style="color:#FFD700; opacity:0.8;"></i>
                <i class="fab fa-cc-visa fa-3x" style="opacity:0.3;"></i>
            </div>
            <div style="font-size: 20px; letter-spacing: 4px; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">•••• •••• •••• ••••</div>
            <div style="display: flex; justify-content: space-between; font-size: 12px; opacity: 0.8; text-transform: uppercase;">
                <span>Card Holder</span>
                <span>Expiry</span>
            </div>
        </div>

        <!-- PayU Gateway Form -->
        <form action="payu_payment.php" method="POST">
            <input type="hidden" name="schedule_id"   value="<?php echo htmlspecialchars($schedule_id); ?>">
            <input type="hidden" name="total_amount"  value="<?php echo htmlspecialchars($total_amount); ?>">
            <?php foreach($seat_nos as $i => $s): ?>
                <input type="hidden" name="seat_no[]"          value="<?php echo htmlspecialchars($s); ?>">
                <input type="hidden" name="passenger_name[]"   value="<?php echo htmlspecialchars($passenger_names[$i]); ?>">
                <input type="hidden" name="passenger_phone[]"  value="<?php echo htmlspecialchars($passenger_phones[$i]); ?>">
            <?php endforeach; ?>

            <!-- PayU Info Banner -->
            <div style="background:rgba(33,150,243,0.12); border:1px solid rgba(33,150,243,0.35); border-radius:12px; padding:18px 20px; margin-bottom:25px; font-size:13px; line-height:1.7;">
                <i class="fas fa-info-circle" style="color:#2196F3;"></i>&nbsp;
                <strong>PayU Secure Checkout</strong><br>
                <span style="opacity:0.75;">Your card details are entered directly on PayU's encrypted page. We never see your card number.</span><br><br>
                <i class="fas fa-tag" style="color:#4CAF50;"></i>&nbsp;
                <strong style="color:#4CAF50;">Test Mode:</strong>
                <span style="opacity:0.75;"> Ticket price shown is <strong>₹<?php echo $total_amount; ?></strong> — only <strong>₹1.00</strong> will actually be charged.</span>
            </div>

            <button type="submit" class="btn-pay">
                <i class="fas fa-lock" style="margin-right:8px;"></i>
                Pay ₹1.00 via PayU &nbsp;<span style="font-size:13px; opacity:0.75;">(Ticket: ₹<?php echo $total_amount; ?>)</span>
            </button>
        </form>
    </div>

    <div class="summary-card">
        <h3 style="margin-top:0;">Order Review</h3>
        <hr style="opacity:0.1; margin: 20px 0;">

        <div class="info-row">
            <span class="info-label">Bus Details</span>
            <span class="info-val"><?php echo $journey['bus_name']; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Route</span>
            <span class="info-val" style="font-size: 11px;"><?php echo $journey['source']; ?> → <?php echo $journey['destination']; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">No. of Seats</span>
            <span class="info-val"><?php echo count($seat_nos); ?> Seats</span>
        </div>
        
        <div class="info-row" style="margin-top:25px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
            <span class="info-label" style="font-size: 16px;">Total Payable</span>
            <span class="info-val" style="color:#4CAF50; font-size:26px;">₹<?php echo $total_amount; ?></span>
        </div>
        
        <div style="margin-top: 30px; font-size: 11px; opacity: 0.5; text-align: center;">
            <i class="fas fa-lock"></i> SSL Encrypted Payment System
        </div>
    </div>
</div>

</body>
</html>
