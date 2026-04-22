<?php
session_start();

$status = isset($_POST["status"]) ? $_POST["status"] : (isset($_GET['status']) ? $_GET['status'] : "failed");
$txnid  = isset($_POST["txnid"])  ? $_POST["txnid"]  : (isset($_GET['txnid'])  ? $_GET['txnid']  : "N/A");

// Do NOT clear pending_booking session — user can retry
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed | BUS-GO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1a0a0a, #2d1010, #1a0a0a);
            min-height: 100vh; display: flex;
            justify-content: center; align-items: center; padding: 20px;
            color: white;
        }
        .card {
            background: rgba(255,255,255,0.06);
            padding: 50px 60px; border-radius: 24px;
            border: 1px solid rgba(255,80,80,0.25);
            backdrop-filter: blur(20px);
            text-align: center; max-width: 480px; width: 100%;
            animation: fadeUp 0.8s ease;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .x-icon { font-size: 80px; color: #e53935; margin-bottom: 20px; }
        h1 { font-size: 28px; margin-bottom: 8px; }
        .sub { opacity: 0.6; font-size: 15px; margin-bottom: 30px; }

        .info-box {
            background: rgba(0,0,0,0.25); border-radius: 14px;
            padding: 20px 25px; margin-bottom: 25px; text-align: left;
        }
        .info-row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; }
        .info-label { opacity: 0.55; }
        .info-val { font-weight: 600; }

        .btn-group { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
        .btn {
            padding: 12px 28px; border-radius: 10px; font-weight: 700;
            text-decoration: none; font-size: 14px; transition: 0.3s;
        }
        .btn-red    { background: #e53935; color: white; }
        .btn-outline { border: 1px solid rgba(255,255,255,0.35); color: white; }
        .btn:hover  { opacity: 0.85; transform: translateY(-2px); }
    </style>
</head>
<body>
<div class="card">
    <i class="fas fa-times-circle x-icon"></i>
    <h1>Payment Failed</h1>
    <p class="sub">Unfortunately your transaction could not be completed.</p>

    <div class="info-box">
        <div class="info-row">
            <span class="info-label">Transaction ID</span>
            <span class="info-val"><?php echo htmlspecialchars($txnid); ?></span>
        </div>
        <div class="info-row" style="margin-bottom:0;">
            <span class="info-label">Status</span>
            <span class="info-val" style="color:#e53935;"><?php echo htmlspecialchars(ucfirst($status)); ?></span>
        </div>
    </div>

    <div class="btn-group">
        <a href="javascript:history.back()" class="btn btn-red"><i class="fas fa-redo"></i> Try Again</a>
        <a href="searchbus.php"             class="btn btn-outline"><i class="fas fa-search"></i> Search Buses</a>
    </div>
</div>
</body>
</html>
