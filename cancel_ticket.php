<?php
session_start();
include('../db/connection.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pnr = $_GET['pnr'];

// Update status to 'Cancelled'
$q = "UPDATE booking SET status = 'Cancelled' WHERE pnr = '$pnr' AND user_id = '$user_id'";

if(mysqli_query($conn, $q)){
    header("Location: mybookings.php?msg=cancelled");
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
?>
