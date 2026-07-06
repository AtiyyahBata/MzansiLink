<?php
session_start(); // Start session

// Connect to the database
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

// Get current user and selected product IDs
$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'];

// Check if product is already in wishlist
$check = mysqli_query($conn, "

SELECT *
FROM wishlist

WHERE user_id='$user_id'
AND product_id='$product_id'

");

// Add product to wishlist if not already saved
if (mysqli_num_rows($check) == 0) {

    mysqli_query($conn, "

    INSERT INTO wishlist
    (
        user_id,
        product_id
    )

    VALUES
    (
        '$user_id',
        '$product_id'
    )

    ");
}

// Redirect user to wishlist page
header("Location: wishlist.php");
exit();
?>