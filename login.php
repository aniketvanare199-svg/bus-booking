<?php
session_start();

$default_username = "admin";
$default_password = "admin123";

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == $default_username && $password == $default_password){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
    }
    else{
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>
        body{
            margin:0;
            padding:0;
            background:linear-gradient(135deg,#1e3c72,#2a5298);
            
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial;
        }

        .login-box{
            background:white;
            padding:40px;
            border-radius:15px;
            width:350px;
            text-align:center;
            box-shadow:0px 0px 20px rgba(0,0,0,0.4);
        }

        h2{
            margin-bottom:20px;
            color:#2a5298;
        }

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
            border:1px solid #ccc;
            border-radius:8px;
        }

        button{
            width:100%;
            padding:10px;
            background:#2a5298;
            color:white;
            border:none;
            border-radius:8px;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#1e3c72;
        }

        .error{
            color:red;
            margin-top:10px;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <div style="margin-top: 20px; font-size: 14px;">
        <a href="../index.php" style="color: #2a5298; text-decoration: none; opacity: 0.7;">← Go back to Home Page</a>
    </div>

    <?php
    if($error != ""){
        echo "<div class='error'>$error</div>";
    }
    ?>
</div>

</body>
</html>