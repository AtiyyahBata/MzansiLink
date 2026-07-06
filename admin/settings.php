<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Include database connection

// Verify that the user is logged in
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

// Restrict access to administrators only
if ($_SESSION['role'] != 'admin') {

    die("Access Denied");
}

$user_id = $_SESSION['user_id'];

$message = "";
$password_message = "";

// Retrieve current admin information
$result = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($result);

// Update admin account details
if (isset($_POST['save_details'])) {

    $name = mysqli_real_escape_string(
        $conn,
        $_POST['name']
    );

    $email = strtolower(
        trim($_POST['email'])
    );

    $phone = mysqli_real_escape_string(
        $conn,
        $_POST['phone']
    );

    mysqli_query($conn, "

    UPDATE users

    SET

    name='$name',
    email='$email',
    phone='$phone'

    WHERE id='$user_id'

    ");

    $message =
    "Account details updated successfully.";

    // Refresh user information after update
    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE id='$user_id'"
    );

    $user = mysqli_fetch_assoc($result);
}

// Change admin password
if (isset($_POST['change_password'])) {

    $current_password =
    $_POST['current_password'];

    $new_password =
    $_POST['new_password'];

    $confirm_password =
    $_POST['confirm_password'];

    // Verify current password
    if (!password_verify(
        $current_password,
        $user['password']
    )) {

        $password_message =
        "Current password is incorrect.";

    }

    // Check if new passwords match
    elseif (
        $new_password !=
        $confirm_password
    ) {

        $password_message =
        "New passwords do not match.";

    }

    else {

        // Encrypt new password before storing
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

<title>Admin Settings</title>

<link rel="stylesheet"
href="../assets/style.css">

</head>
<body>

<div class="navbar">

    <h2>⚙️ Admin Settings</h2>

    <a href="admin.php">

        Admin Panel

    </a>

</div>

<div class="page">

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

    <button
    type="submit"
    name="save_details">

        Save Changes

    </button>

</form>

<hr>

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