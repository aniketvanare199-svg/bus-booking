<?php
session_start();
include('../db/connection.php');

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$pnr = $_GET['pnr'];

// Update status to 'Cancelled' via Admin
$q = "UPDATE booking SET status = 'Cancelled' WHERE pnr = '$pnr'";

if(mysqli_query($conn, $q)){
    header("Location: viewbookings.php?msg=cancelledbyadmin");
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
?>
