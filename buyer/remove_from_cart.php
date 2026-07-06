<?php
session_start();

require_once __DIR__ . '/../config/config.php';

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

// CHECK ID
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    mysqli_query($conn,
    "DELETE FROM cart WHERE id='$id'");
}

// REDIRECT
header("Location: cart.php");
exit();
?>