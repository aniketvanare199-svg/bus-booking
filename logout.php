<?php
session_start();

// Destroy specifically the admin session
if(isset($_SESSION['admin'])){
    unset($_SESSION['admin']);
}

// Redirect back to admin login
header("Location: login.php");
exit();
?>
