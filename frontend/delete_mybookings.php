<?php
include("connect.php");

$id=$_GET['id'];
$qry="delete from bookings where booking_id='$id'";
mysqli_query($conn,$qry) or die(mysqli_error($conn));
header('location:mybookings.php');
?>