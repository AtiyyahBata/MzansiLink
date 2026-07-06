<?php
session_start();

require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$message = "";
$password_message = "";

// GET USER INFO
$result = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($result);

// UPDATE ACCOUNT DETAILS
if (isset($_POST['save_details'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = strtolower(trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $zone = mysqli_real_escape_string($conn, $_POST['zone']);

    mysqli_query($conn, "

    UPDATE users

    SET

    name='$name',
    email='$email',
    phone='$phone',
    zone='$zone'

    WHERE id='$user_id'

    ");

    $_SESSION['zone'] = $zone;

    $message = "Account details updated successfully.";

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE id='$user_id'"
    );

    $user = mysqli_fetch_assoc($result);
}

// CHANGE PASSWORD
if (isset($_POST['change_password'])) {

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (!password_verify(
        $current_password,
        $user['password']
    )) {

        $password_message =
        "Current password is incorrect.";

    }
    elseif ($new_password != $confirm_password) {

        $password_message =
        "New passwords do not match.";

    }
    else {

        $hashed_password =
        password_hash(
            $new_password,
            PASSWORD_DEFAULT
        );

        mysqli_query($conn, "

        UPDATE users

        SET password='$hashed_password'

        WHERE id='$user_id'

        ");

        $password_message =
        "Password changed successfully.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Settings</title>

<link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="navbar">

    <h2>⚙️ Account Settings</h2>

    <a href="seller_dashboard.php">
        Dashboard
    </a>

</div>

<div class="page">

<!-- ACCOUNT DETAILS -->

<h2>Account Information</h2>

<?php if(!empty($message)){ ?>

<p>

    <?php echo $message; ?>

</p>

<?php } ?>

<form method="POST">

    <label>Full Name</label>

    <input
    type="text"
    name="name"
    value="<?php echo $user['name']; ?>"
    required>

    <label>Email</label>

    <input
    type="email"
    name="email"
    value="<?php echo $user['email']; ?>"
    required>

    <label>Phone Number</label>

    <input
    type="text"
    name="phone"
    value="<?php echo $user['phone']; ?>">

    <label>Area / Township</label>

    <input
    type="text"
    name="zone"
    value="<?php echo $user['zone']; ?>">

    <button
    type="submit"
    name="save_details">

        Save Changes

    </button>

</form>

<hr>

<!-- CHANGE PASSWORD -->

<h2>🔒 Change Password</h2>

<?php if(!empty($password_message)){ ?>

<p>

    <?php echo $password_message; ?>

</p>

<?php } ?>

<form method="POST">

    <label>Current Password</label>

    <input
    type="password"
    name="current_password"
    required>

    <label>New Password</label>

    <input
    type="password"
    name="new_password"
    required>

    <label>Confirm New Password</label>

    <input
    type="password"
    name="confirm_password"
    required>

    <button
    type="submit"
    name="change_password">

        Change Password

    </button>

</form>

</div>

</body>
</html>