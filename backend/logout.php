<?php
session_start(); // Start the session

// Check if the user is logged in
if(isset($_SESSION['admin_id'])) {
    // Remove the session variables
    unset($_SESSION['admin_id']);
    session_destroy(); // Destroy the session

    // Redirect to the login page
    header('Location: index.php');
    exit;
} else {
    // If the user is not logged in, redirect to the login page
    header('Location: index.php');
    exit;
}
?>