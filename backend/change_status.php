<?php
// Connect to the database
include("connect.php");



// Check if the order ID and status are set
if (isset($_GET['booking_id']) && isset($_GET['b_status'])) {
    $booking_id = $_GET['booking_id'];
    $b_status = $_GET['b_status'];

    if($b_status==0)
    {
    // Update the order status
    $qry = "UPDATE bookings SET status = 1 WHERE booking_id = '$booking_id'";
    mysqli_query($conn, $qry) or die(mysqli_error($conn));
    header('Location: table-bookings.php');
    exit;
    }
    else{
        $qry = "UPDATE bookings SET status = 0 WHERE booking_id = '$booking_id'";
        mysqli_query($conn, $qry) or die(mysqli_error($conn));   
        header('Location: table-bookings.php');
        exit; 
    }
   

    // Redirect back to the order list page
    
}
?>