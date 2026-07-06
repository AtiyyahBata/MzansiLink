<?php

session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();
}

// CHECK PRODUCT ID
if(!isset($_GET['id'])){

    header("Location: ../buyer/buyer_home.php");
    exit();
}

$product_id = $_GET['id']; // Product being reported
$user_id = $_SESSION['user_id']; // User submitting report

// SUBMIT REPORT
if(isset($_POST['submit'])){

    // Get report reason
    $reason = mysqli_real_escape_string(
        $conn,
        $_POST['reason']
    );

    // Save report to database
    mysqli_query($conn, "

    INSERT INTO reports
    (
        product_id,
        reported_by,
        reason
    )

    VALUES
    (
        '$product_id',
        '$user_id',
        '$reason'
    )

    ");

    // Show success message and redirect
    echo "<script>
    alert('Report submitted successfully.');
    window.location='../buyer/buyer_home.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Report Listing</title>

<link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="page">

<div class="navbar">

    <h2>Report Listing 🚨</h2>

    <a href="../buyer/buyer_home.php">
        Marketplace
    </a>

</div>


<form method="POST">

<label>

Reason for Report

</label>

<textarea
name="reason"
required>

</textarea>

<br><br>

<button
type="submit"
name="submit">

Submit Report

</button>

</form>

</div>

</body>
</html>