<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php"); // Redirect if not logged in
    exit();
}

$user_id = $_SESSION['user_id']; // Current user ID

// GET ALL CONVERSATIONS FOR CURRENT USER
$result = mysqli_query($conn, "

SELECT DISTINCT

CASE

WHEN sender_id='$user_id'
THEN receiver_id

ELSE sender_id

END AS user_id

FROM messages

WHERE sender_id='$user_id'
OR receiver_id='$user_id'

");

?>

<!DOCTYPE html>
<html>
<head>

    <title>Inbox</title>

    <link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="navbar">

    <h2>Inbox 📩</h2>


    <?php if ($_SESSION['role'] == 'seller') { ?>

        <a href="../seller/seller_dashboard.php">
            Seller Dashboard
        </a>

    <?php } else { ?>

        <a href="../buyer/buyer_home.php">
            Marketplace
        </a>

    <?php } ?>

</div>

<div class="page">

<h2>Your Conversations</h2>

<?php

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){

        $other_user = $row['user_id'];

        $user_query = mysqli_query($conn, "

        SELECT *

        FROM users

        WHERE id='$other_user'

        ");

        $user = mysqli_fetch_assoc($user_query);

?>

<div class="chat-card">

    <a
    href="message.php?user_id=<?php echo $other_user; ?>"
    class="chat-link">

        <div class="chat-info">

            <h3>

                💬 <?php echo $user['name']; ?>

            </h3>

            <p>

                Click to open conversation

            </p>

        </div>

    </a>

</div>

<?php

    }

}else{

    echo "<p>No conversations yet.</p>";
}

?>

</div>

</body>
</html>