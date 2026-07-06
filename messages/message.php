<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$current_user = $_SESSION['user_id']; // Logged-in user ID

// GET RECEIVER ID
if (isset($_GET['seller_id'])) {

    $receiver_id = $_GET['seller_id'];

} elseif (isset($_GET['user_id'])) {

    $receiver_id = $_GET['user_id'];

} else {

    die("No user selected."); // Stop if no recipient is chosen
}

// SEND MESSAGE
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $message = $_POST['message']; // Get message from form

    // Save message to database
    mysqli_query($conn, "

    INSERT INTO messages
    (
        sender_id,
        receiver_id,
        message
    )

    VALUES
    (
        '$current_user',
        '$receiver_id',
        '$message'
    )

    ");
}

// GET CONVERSATION HISTORY
$result = mysqli_query($conn, "

SELECT *

FROM messages

WHERE

(sender_id='$current_user'
AND receiver_id='$receiver_id')

OR

(sender_id='$receiver_id'
AND receiver_id='$current_user')

ORDER BY created_at ASC

");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Messages</title>
     <link rel="stylesheet" href="../assets/style.css">

</head>
<body>



<div class="navbar">
    <h2>Conversation</h2>
    
    <a href="inbox.php">
    Back to Inbox
    </a>

   <a href="../buyer/buyer_home.php">
        Marketplace
    </a> 

     <a href="../seller/seller_dashboard.php">
        seller Dashboard
    </a>

</div>


<hr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<p>

<strong>

<?php

if($row['sender_id'] == $current_user){

    echo "You";

}else{

    echo "Them";
}

?>

:</strong>

<?php echo $row['message']; ?>

</p>

<?php
}
?>

<hr>

<form method="POST">

<textarea
name="message"
required>

</textarea>

<br>

<button type="submit">

Send

</button>

</form>

</body>
</html>