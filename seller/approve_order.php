<?php

session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

// CHECK ORDER ID
if (!isset($_GET['id'])) {

    header("Location: seller_orders.php");
    exit();
}

$order_id = $_GET['id']; // Get selected order ID

// UPDATE ORDER STATUS TO APPROVED
mysqli_query($conn, "

UPDATE orders

SET status='Approved'

WHERE id='$order_id'

");

// RETURN TO ORDERS PAGE
header("Location: seller_orders.php");
exit();

?>