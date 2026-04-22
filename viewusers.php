<?php
session_start();
include('../db/connection.php');

// Security Check
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
$admin_user = $_SESSION['admin'];

/* DELETE USER */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    // Peer tip: Use prepared statements for better security!
    mysqli_query($conn, "DELETE FROM user WHERE id='$id'");
    header("Location: viewusers.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.07);
            --glass-border: rgba(255, 255, 255, 0.15);
            --accent-green: #4CAF50;
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        body, html {
            margin: 0; padding: 0; height: 100%;
            font-family: 'Segoe UI', sans-serif; color: white; overflow: hidden;
        }

        /* Fixed Background */
        .bg-blur {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=1469&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
            background-size: cover; filter: blur(2px); transform: scale(1.1); z-index: -1;
        }

        /* --- SIDEBAR & HEADER --- */
        .sidebar {
            position: fixed; left: 0; top: 0; width: var(--sidebar-width); height: 100vh;
            background: rgba(0, 0, 0, 0.3); backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border); z-index: 100;
        }
        .sidebar-header {
            height: var(--header-height); display: flex; align-items: center; justify-content: center;
            border-bottom: 1px solid var(--glass-border); color: var(--accent-green); font-weight: bold;
        }
        .nav-links a {
            display: flex; align-items: center; padding: 15px 25px; color: rgba(255,255,255,0.7);
            text-decoration: none; transition: 0.3s;
        }
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255,255,255,0.05); color: white; box-shadow: inset 4px 0 0 var(--accent-green);
        }
        .nav-links a i { margin-right: 15px; width: 20px; text-align: center; }

        .top-header {
            position: fixed; top: 0; left: var(--sidebar-width); right: 0; height: var(--header-height);
            background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border); display: flex; align-items: center;
            justify-content: flex-end; padding: 0 40px; z-index: 90;
        }

        /* --- TABLE STYLING --- */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 40px;
            height: calc(100vh - var(--header-height));
            overflow-y: auto;
        }

        .table-container {
            background: var(--glass-bg);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
        }

        h2 { font-weight: 300; margin-bottom: 25px; }

        table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }

        th {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px; text-align: left; font-size: 13px;
            text-transform: uppercase; letter-spacing: 1px;
        }

        th:first-child { border-radius: 10px 0 0 10px; }
        th:last-child { border-radius: 0 10px 10px 0; }

        td {
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border-top: 1px solid var(--glass-border);
            border-bottom: 1px solid var(--glass-border);
        }

        td:first-child { border-left: 1px solid var(--glass-border); border-radius: 10px 0 0 10px; }
        td:last-child { border-right: 1px solid var(--glass-border); border-radius: 0 10px 10px 0; }

        tr:hover td { background: rgba(255, 255, 255, 0.1); transition: 0.3s; }

        /* Action Buttons */
        .btn {
            padding: 7px 12px; border-radius: 6px; font-size: 12px;
            text-decoration: none; color: white; font-weight: bold;
            display: inline-flex; align-items: center; gap: 6px; transition: 0.3s;
        }
        .btn-delete { background: #ff5252; }
        .btn-delete:hover { background: #ff1744; box-shadow: 0 0 10px rgba(255, 82, 82, 0.4); }
        .btn-edit { background: #2196F3; }
        .btn-edit:hover { background: #1976D2; box-shadow: 0 0 10px rgba(33, 150, 243, 0.4); }

        .user-avatar {
            width: 35px; height: 35px; background: rgba(255,255,255,0.1);
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; margin-right: 12px; color: var(--accent-green);
        }

        .user-info-cell { display: flex; align-items: center; }
        .status-badge {
            background: rgba(76, 175, 80, 0.2); color: #81c784;
            padding: 4px 10px; border-radius: 20px; font-size: 11px;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
    </style>
</head>
<body>

<div class="bg-blur"></div>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-user-shield"></i> &nbsp; ADMIN PANEL
    </div>
    <nav class="nav-links">
        <a href="dashboard.php" style="background: rgba(255,255,255,0.05); color: white; box-shadow: inset 4px 0 0 var(--accent-color);">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="addbus.php"><i class="fas fa-plus-circle"></i> Add Bus</a>
        <a href="managebus.php"><i class="fas fa-bus"></i> Manage Buses</a>
        <a href="addroute.php"><i class="fas fa-route"></i> Add Route</a>
        <a href="manageroute.php"><i class="fas fa-directions"></i> Manage Routes</a>
        <a href="addschedule.php"><i class="fas fa-calendar-plus"></i> Add Schedule</a>
        <a href="viewschedule.php"><i class="fas fa-calendar-alt"></i> View Schedule</a>
        <a href="viewusers.php"><i class="fas fa-users"></i> View Users</a>
        <a href="viewbookings.php"><i class="fas fa-book"></i> View Bookings</a>
    </nav>
</div>

<header class="top-header">
    <div style="background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 20px; border: 1px solid var(--glass-border);">
        <span style="font-size: 14px;">Admin: <?php echo htmlspecialchars($admin_user); ?></span>
    </div>
    <a href="logout.php" style="margin-left: 20px; color: #ff5252; text-decoration: none; font-weight: bold; font-size: 14px;"><i class="fas fa-power-off"></i></a>
</header>

<div class="main-content">
    <div class="table-container">
        <h2><i class="fas fa-users-cog"></i> Registered Passengers</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Details</th>
                    <th>Contact Info</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($conn, "SELECT * FROM user");
                while($row = mysqli_fetch_array($q)){
                ?>
                <tr>
                    <td style="opacity: 0.6;">#<?php echo $row['id']; ?></td>
                    <td>
                        <div class="user-info-cell">
                            <div class="user-avatar"><i class="fas fa-user"></i></div>
                            <div>
                                <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                                <small style="opacity: 0.6;">Member</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <i class="fas fa-envelope" style="font-size: 12px; opacity: 0.5;"></i> <?php echo htmlspecialchars($row['email']); ?><br>
                        <i class="fas fa-phone" style="font-size: 12px; opacity: 0.5;"></i> <?php echo htmlspecialchars($row['phone']); ?>
                    </td>
                    <td><span class="status-badge">Active</span></td>
                    <td style="text-align: right;">
                        <a class="btn btn-edit" href="edituser.php?id=<?php echo $row['id']; ?>">
                            <i class="fas fa-user-edit"></i> Edit
                        </a>
                        <a class="btn btn-delete" href="viewusers.php?delete=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this user? This cannot be undone.')">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>