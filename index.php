<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Bus Ticket Reservation System</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body,html{
            height:100%;
        }

        /* Background Image */
        .bg{
            background-image:url('images/home.jpg');
            height:100%;
            background-position:center;
            background-repeat:no-repeat;
            background-size:cover;
            filter:blur(6px);
            position:fixed;
            width:100%;
            z-index:-1;
        }

        /* Navbar Styles */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .nav-btns {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .nav-link {
            padding: 9px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            color: rgba(255,255,255,0.85);
            border: 1px solid transparent;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.12);
            border-color: rgba(255,255,255,0.25);
            color: white;
        }

        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }

        .user {
            background: #4CAF50;
            color: white;
        }

        .admin {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        /* Content Box */
        .content {
            position: absolute;
            top: 55%;
            left: 10%;
            color: white;
            max-width: 600px;
            text-align: left;
        }

        h1 {
            font-size: 48px;
            margin-bottom: 20px;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }

        p {
            font-size: 18px;
            opacity: 0.9;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .main-action {
            display: inline-block;
            padding: 15px 40px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            font-size: 18px;
            transition: 0.3s;
        }

        .main-action:hover {
            background: #45a049;
            transform: scale(1.05);
        }
    </style>
</head>

<body>

<div class="bg"></div>

<nav class="navbar">
    <div class="logo">BUS-GO</div>
    <div class="nav-btns">
        <a href="index.php" class="nav-link" style="color:white;">Home</a>
        <a href="about.php" class="nav-link">About Us</a>
        <a href="services.php" class="nav-link">Services</a>
        <a href="contact.php" class="nav-link">Contact Us</a>
        <button class="btn user" onclick="userLogin()">User Login</button>
        <button class="btn admin" onclick="adminLogin()">Admin Login</button>
    </div>
</nav>

<div class="content">
    <h1>Experience the Journey, <br>Simplified.</h1>
    <p>Book your bus tickets online in seconds with our premium reservation system. Fast, secure, and always reliable.</p>
    <a href="user/register.php" class="main-action">Book Now →</a>
</div>

<script>
    function userLogin(){
        window.location.href="user/login.php";
    }

    function adminLogin(){
        window.location.href="admin/login.php";
    }
</script>

</body>
</html>