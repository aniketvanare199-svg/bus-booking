<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | BUS-GO</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            
        }
          /* Background Image */
        .bg{
            background-image:url('https://plus.unsplash.com/premium_photo-1677419807331-072575b7f26d?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
            height:100%;
            background-position:center;
            background-repeat:no-repeat;
            background-size:cover;
            filter:blur(6px);
            position:fixed;
            width:100%;
            z-index:-1;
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

        /* Page Wrapper */
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Hero Banner */
        .hero {
            background: #1a1a2e;
            color: white;
            padding: 50px 40px;
            border-radius: 10px;
            margin-bottom: 35px;
            text-align: center;
        }
        .hero h1 { font-size: 36px; margin-bottom: 12px; }
        .hero h1 span { color: #4CAF50; }
        .hero p { font-size: 16px; color: #bbb; line-height: 1.7; max-width: 600px; margin: 0 auto; }

        /* Section */
        .section {
            background: white;
            border-radius: 10px;
            padding: 35px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .section h2 {
            font-size: 22px;
            color: #1a1a2e;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #4CAF50;
            display: inline-block;
        }
        .section p {
            font-size: 15px;
            line-height: 1.8;
            color: #555;
            margin-top: 15px;
        }

        /* Two column */
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        /* Stats */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
            text-align: center;
        }
        .stat-box {
            background: white;
            border-radius: 10px;
            padding: 30px 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .stat-box h3 { font-size: 32px; color: #4CAF50; margin-bottom: 6px; }
        .stat-box p { font-size: 14px; color: #777; }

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
        .cta a {
            display: inline-block;
            padding: 12px 35px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 15px;
            transition: 0.2s;
        }
        .cta a:hover { background: #43a047; }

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
<div class="bg"></div>
<nav class="navbar">
    <a href="index.php" class="logo">&#128652; BUS-GO</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php" class="active">About Us</a>
        <a href="services.php">Services</a>
        <a href="contact.php">Contact Us</a>
        <a href="user/login.php" class="btn-login">User Login</a>
        <a href="admin/login.php" class="btn-admin">Admin Login</a>
    </div>
</nav>

<div class="container">

    <!-- Hero -->
    <div class="hero">
        <h1>About <span>BUS-GO</span></h1>
        
    </div>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-box">
            <h3>50K+</h3>
            <p>Happy Passengers</p>
        </div>
        <div class="stat-box">
            <h3>200+</h3>
            <p>Bus Routes</p>
        </div>
        <div class="stat-box">
            <h3>4.8 &#9733;</h3>
            <p>Customer Rating</p>
        </div>
    </div>

    <!-- Who We Are -->
    <div class="section">
        <h2>Who We Are</h2>
        <p>BUS-GO is a dedicated online bus reservation platform built to simplify intercity travel. We connect passengers with bus operators across hundreds of routes, providing a smooth and transparent booking experience.</p>
        <p>Our platform allows users to search for available buses, choose their preferred seats, make secure online payments, and download their tickets — all in just a few clicks.</p>
    </div>

    <!-- Mission & Vision -->
    <div class="two-col">
        <div class="section" style="margin-bottom:0;">
            <h2>Our Mission</h2>
            <p>To make bus travel simple and accessible for everyone by providing a reliable, fast, and user-friendly online booking platform.</p>
        </div>
        <div class="section" style="margin-bottom:0;">
            <h2>Our Vision</h2>
            <p>To become the most trusted bus reservation service in the country, known for transparency, affordability, and excellent customer support.</p>
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="section" style="margin-top:25px;">
        <h2>Why Choose BUS-GO?</h2>
        <p><strong>&#10003; Easy Booking</strong> &nbsp;— Book your ticket in minutes with our simple step-by-step process.</p>
        <p><strong>&#10003; Secure Payments</strong> &nbsp;— All transactions are safe and encrypted.</p>
        <p><strong>&#10003; Cancel Anytime</strong> &nbsp;— Need to change plans? Cancel your booking directly from your account.</p>
        <p><strong>&#10003; 24/7 Support</strong> &nbsp;— Our support team is always available to help you.</p>
    </div>

    <!-- CTA -->
    <div class="cta">
        <h2>Ready to Book Your Journey?</h2>
        <p>Register now and book your bus ticket in minutes.</p>
        <a href="user/register.php">Get Started &rarr;</a>
    </div>

</div>


</body>
</html>
