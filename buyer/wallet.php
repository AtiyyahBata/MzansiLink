<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php"); // Redirect if not logged in
    exit();
}

$user_id = $_SESSION['user_id']; // Current user ID

// GET USER WALLET DETAILS
$user = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$user_id'"
);

// FETCH USER DATA
$user = mysqli_fetch_assoc($user);
?>

<!DOCTYPE html>
<html>
<head>

<title>My Wallet</title>

<link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="navbar">

    <h2>My Wallet 💳</h2>

    <a href="buyer_home.php">
        Marketplace
    </a>

</div>

<div class="page">

    <div class="wallet-card">

        <h3>Available Balance</h3>

        <h1>
            R<?php echo number_format($user['balance'], 2); ?>
        </h1>

    </div>

    <br>

    <div class="wallet-actions">

        <a
        href="topup.php?amount=500"
        class="btn">

            Top Up R500

        </a>

        <a
        href="topup.php?amount=1000"
        class="btn">

            Top Up R1000

        </a>

    </div>

</div>

</body>
</html>