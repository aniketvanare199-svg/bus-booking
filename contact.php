<?php
$msg = "";
$msg_type = "";

if (isset($_POST['send'])) {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($name && $email && $subject && $message) {
        // In production, send email here using mail() or PHPMailer
        $msg = "Thank you, " . htmlspecialchars($name) . "! Your message has been sent. We will get back to you shortly.";
        $msg_type = "success";
    } else {
        $msg = "Please fill in all fields before submitting.";
        $msg_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | BUS-GO</title>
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
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Hero */
        .hero {
            background: #1a1a2e;
            color: white;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
        }
        .hero h1 { font-size: 32px; margin-bottom: 10px; }
        .hero h1 span { color: #4CAF50; }
        .hero p { color: #bbb; font-size: 15px; }

        /* Layout */
        .contact-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        /* Cards */
        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .card h2 {
            font-size: 20px;
            color: #1a1a2e;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #4CAF50;
        }

        /* Contact Info */
        .info-item {
            display: flex;
            gap: 14px;
            margin-bottom: 20px;
            align-items: flex-start;
        }
        .info-icon {
            width: 38px; height: 38px;
            background: #e8f5e9;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            color: #4CAF50;
            flex-shrink: 0;
        }
        .info-text h4 { font-size: 14px; color: #333; margin-bottom: 3px; }
        .info-text p { font-size: 13px; color: #666; line-height: 1.6; }
        .info-text a { color: #4CAF50; text-decoration: none; }
        .info-text a:hover { text-decoration: underline; }

        /* Form */
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #444;
            margin-bottom: 6px;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: 0.2s;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }
        .form-group input:focus,
        .form-group textarea:focus { border-color: #4CAF50; }
        .form-group textarea { height: 110px; resize: vertical; }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            border: none;
            color: white;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-submit:hover { background: #43a047; }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
        }
        .alert-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .alert-error   { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }


    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">&#128652; BUS-GO</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php">Services</a>
        <a href="contact.php" class="active">Contact Us</a>
        <a href="user/login.php" class="btn-login">User Login</a>
        <a href="admin/login.php" class="btn-admin">Admin Login</a>
    </div>
</nav>

<div class="container">

    <!-- Hero -->
    <div class="hero">
        <h1>Contact <span>Us</span></h1>
        <p>Have a question or need help? We're here for you. Send us a message and we'll respond as soon as possible.</p>
    </div>

    <!-- Contact Layout -->
    <div class="contact-layout">

        <!-- Contact Info -->
        <div class="card">
            <h2>Get In Touch</h2>

            <div class="info-item">
                <div class="info-icon">&#128205;</div>
                <div class="info-text">
                    <h4>Office Address</h4>
                    <p>123 Transport Nagar,<br>Mumbai – 400001,<br>Maharashtra, India</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">&#128222;</div>
                <div class="info-text">
                    <h4>Phone</h4>
                    <p><a href="tel:+911234567890">+91 12345 67890</a><br>Mon – Sat, 9am to 6pm</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">&#9993;</div>
                <div class="info-text">
                    <h4>Email</h4>
                    <p><a href="mailto:support@bus-go.in">support@bus-go.in</a><br>We reply within 24 hours</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">&#128336;</div>
                <div class="info-text">
                    <h4>Working Hours</h4>
                    <p>Monday – Saturday<br>9:00 AM to 6:00 PM</p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="card">
            <h2>Send a Message</h2>

            <?php if ($msg): ?>
            <div class="alert alert-<?php echo $msg_type; ?>">
                <?php echo htmlspecialchars($msg); ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="What is this about?" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" placeholder="Write your message here..." required></textarea>
                </div>
                <button type="submit" name="send" class="btn-submit">Send Message</button>
            </form>
        </div>
    </div>



<script>
function toggleFaq(el) {
    const isOpen = el.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(f => f.classList.remove('open'));
    if (!isOpen) el.classList.add('open');
}
</script>

</body>
</html>
