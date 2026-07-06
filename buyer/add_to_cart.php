<?php
session_start(); // Start session

// Connect to the database
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

// Check if a product ID was provided
if (!isset($_GET['id'])) {

    header("Location: buyer_home.php");
    exit();
}

// Store user and product IDs
$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'];

// Check if product already exists in cart
$check = mysqli_query($conn, "
SELECT * FROM cart
WHERE user_id='$user_id'
AND product_id='$product_id'
");

// Add product only if it is not already in cart
if (mysqli_num_rows($check) == 0) {

    mysqli_query($conn, "
    INSERT INTO cart (user_id, product_id)
    VALUES ('$user_id', '$product_id')
    ");
}

// Redirect user to cart page
header("Location: cart.php");
exit();
?>