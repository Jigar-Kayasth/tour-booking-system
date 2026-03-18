<?php
include("connect.php");
$id=$_GET['id'];
$qry="delete from destination where dest_id='$id'";
mysqli_query($conn,$qry) or die(mysqli_error($conn));
$qry2 = "ALTER TABLE destination AUTO_INCREMENT=1;";
mysqli_query($conn, $qry2) or die(mysqli_error($conn));
header('location:table-datatable.php');
?>