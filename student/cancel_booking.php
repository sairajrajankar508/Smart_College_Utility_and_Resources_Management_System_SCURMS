<?php
session_start();
include("../config/db.php"); 

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])){

    $booking_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    
    $delete = "DELETE FROM bookings 
               WHERE booking_id='$booking_id' 
               AND user_id='$user_id'
               AND status='Pending'";

    if(mysqli_query($conn, $delete)){
        header("Location: my_bookings.php");
    } else {
        echo "Error cancelling booking.";
    }
}
?>
