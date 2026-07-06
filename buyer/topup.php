<?php
session_start(); // Start session

// Connect to the database
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

// Get current user ID
$user_id = $_SESSION['user_id'];

// Get top-up amount from URL
$amount = (int)$_GET['amount'];

// Add amount to user's wallet balance
mysqli_query($conn, "

UPDATE users

SET balance = balance + $amount

WHERE id='$user_id'

");

// Redirect back to wallet page
header("Location: wallet.php");
exit();
?>