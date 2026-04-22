<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | BUS-GO</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background: #1a1a2e;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            color: #4CAF50;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }
        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-links a {
            color: #ccc;
            text-decoration: none;
            font-size: 14px;
            padding: 6px 14px;
            border-radius: 5px;
            transition: 0.2s;
        }
        .nav-links a:hover, .nav-links a.active { color: white; background: rgba(255,255,255,0.1); }
        .nav-links .btn-login {
            background: #4CAF50;
            color: white;
            padding: 7px 18px;
            border-radius: 5px;
            font-weight: bold;
        }
        .nav-links .btn-login:hover { background: #43a047; }
        .nav-links .btn-admin {
            border: 1px solid #ccc;
            color: #ccc;
            padding: 7px 18px;
            border-radius: 5px;
        }
        .nav-links .btn-admin:hover { background: rgba(255,255,255,0.1); color: white; }

        /* Container */
        .container {
            max-width: 960px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Hero */
        .hero {
            background: #1a1a2e;
            color: white;
            padding: 50px 40px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 35px;
        }
        .hero h1 { font-size: 36px; margin-bottom: 12px; }
        .hero h1 span { color: #4CAF50; }
        .hero p { font-size: 16px; color: #bbb; line-height: 1.7; }

        /* Section Title */
        .section-title {
            font-size: 24px;
            color: #1a1a2e;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #4CAF50;
            display: inline-block;
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-bottom: 35px;
        }
        .service-card {
            background: white;
            border-radius: 10px;
            padding: 28px 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            text-align: center;
            transition: 0.2s;
            border-top: 3px solid #4CAF50;
        }
        .service-card:hover {
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
            transform: translateY(-3px);
        }
        .service-icon {
            font-size: 36px;
            margin-bottom: 14px;
        }
        .service-card h3 {
            font-size: 17px;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        .service-card p {
            font-size: 13px;
            color: #666;
            line-height: 1.7;
        }

        /* How It Works */
        .how-section {
            background: white;
            border-radius: 10px;
            padding: 35px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 35px;
        }
        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 25px;
        }
        .step {
            text-align: center;
            padding: 15px 10px;
        }
        .step-num {
            width: 42px; height: 42px;
            background: #4CAF50;
            color: white;
            border-radius: 50%;
            font-size: 18px;
            font-weight: bold;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }
        .step h4 { font-size: 15px; color: #1a1a2e; margin-bottom: 8px; }
        .step p  { font-size: 13px; color: #666; line-height: 1.6; }

        /* Divider arrow between steps */
        .steps .step:not(:last-child) { position: relative; }

        /* Benefits Table */
        .benefits-section {
            background: white;
            border-radius: 10px;
            padding: 35px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 35px;
        }
        .benefits-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        .benefits-table th {
            background: #1a1a2e;
            color: white;
            padding: 12px 16px;
            text-align: left;
        }
        .benefits-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #eee;
            color: #555;
        }
        .benefits-table tr:last-child td { border-bottom: none; }
        .benefits-table tr:nth-child(even) { background: #f9f9f9; }
        .tick { color: #4CAF50; font-weight: bold; font-size: 16px; }

        /* CTA */
        .cta {
            background: #1a1a2e;
            color: white;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 40px;
        }
        .cta h2 { font-size: 24px; margin-bottom: 12px; }
        .cta p { color: #bbb; margin-bottom: 22px; font-size: 15px; }
        .cta-btns { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
        .btn-green {
            display: inline-block;
            padding: 12px 30px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 15px;
            transition: 0.2s;
        }
        .btn-green:hover { background: #43a047; }
        .btn-outline {
            display: inline-block;
            padding: 12px 30px;
            border: 1px solid #ccc;
            color: #ccc;
            text-decoration: none;
            border-radius: 6px;
            font-size: 15px;
            transition: 0.2s;
        }
        .btn-outline:hover { background: rgba(255,255,255,0.1); color: white; }

        /* Footer */
        .footer {
            text-align: center;
            color: #aaa;
            font-size: 13px;
            padding: 20px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">&#128652; BUS-GO</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php" class="active">Services</a>
        <a href="contact.php">Contact Us</a>
        <a href="user/login.php" class="btn-login">User Login</a>
        <a href="admin/login.php" class="btn-admin">Admin Login</a>
    </div>
</nav>

<div class="container">

    <!-- Hero -->
    <div class="hero">
        <h1>Our <span>Services</span></h1>
        <p>Everything you need for a smooth and comfortable bus journey — all in one place.</p>
    </div>

    <!-- Services Grid -->
    <h2 class="section-title">What We Offer</h2>

    <div class="services-grid">

        <div class="service-card">
            <div class="service-icon">&#128650;</div>
            <h3>Online Bus Booking</h3>
            <p>Search and book bus tickets for hundreds of routes across the country in just a few minutes from your device.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">&#128194;</div>
            <h3>Seat Selection</h3>
            <p>Choose your preferred seat from a live seat map before confirming your booking for maximum comfort.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">&#128179;</div>
            <h3>Secure Online Payment</h3>
            <p>Pay safely using credit/debit cards, UPI, net banking or digital wallets through our encrypted payment gateway.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">&#127918;</div>
            <h3>E-Ticket Download</h3>
            <p>Get your ticket instantly after booking. Download or print it anytime from your My Bookings page.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">&#10060;</div>
            <h3>Easy Cancellation</h3>
            <p>Cancel your booking online if your plans change. Manage all your bookings directly from your account dashboard.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">&#128222;</div>
            <h3>24/7 Customer Support</h3>
            <p>Our support team is available around the clock to help you with any booking issues or travel queries.</p>
        </div>

    </div>


    
    <!-- CTA -->
    <div class="cta">
        <h2>Start Using BUS-GO Today</h2>
        <p>Register for free and book your first bus ticket in under 2 minutes.</p>
        <div class="cta-btns">
            <a href="user/register.php" class="btn-green">Register Now</a>
            <a href="user/login.php"    class="btn-outline">Login</a>
        </div>
    </div>

</div>



</body>
</html>
