<?php
session_start(); // Start session

// Connect to the database
require_once __DIR__ . '/../config/config.php';

// Variables to store validation errors
$nameErr = "";
$emailErr = "";
$passwordErr = "";
$confirmPasswordErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form input values
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $phone = trim($_POST['phone']);
    $role = trim($_POST['role']);

    $zone = trim($_POST['zone']);

    // Allow custom zone selection
    if ($zone == "Other") {
        $zone = trim($_POST['other_zone']);
    }

    // Validate name field
    if (empty($name)) {
        $nameErr = "Full name is required";
    }

    // Validate email field
    if (empty($email)) {
        $emailErr = "Email is required";
    }

    // Validate password field
    if (empty($password)) {
        $passwordErr = "Password is required";
    }

    // Check if passwords match
    if ($password != $confirm_password) {
        $confirmPasswordErr = "Passwords do not match";
    }

    // Check if email already exists
    $check = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if (mysqli_num_rows($check) > 0) {
        $emailErr = "Email already exists";
    }

    // Register user if validation passes
    if (
        empty($nameErr) &&
        empty($emailErr) &&
        empty($passwordErr) &&
        empty($confirmPasswordErr)
    ) {

        // Hash password before storing
        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Insert new user into database
        mysqli_query($conn, "

        INSERT INTO users
        (
            name,
            email,
            password,
            phone,
            zone,
            role
        )

        VALUES
        (
            '$name',
            '$email',
            '$hashed_password',
            '$phone',
            '$zone',
            '$role'
        )

        ");

        // Redirect user to login page
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Register</title>

    <link rel="stylesheet" href="../assets/style.css">

</head>
<body>
<div class="navbar">
    <h2>Create Account</h2>
</div>
<div class= "auth-container">
    <form method="POST">

    <input
    type="text"
    name="name"
    placeholder="Full Name"
    required>

    <p><?php echo $nameErr; ?></p>

    <input
    type="email"
    name="email"
    placeholder="Email Address"
    required>

    <p><?php echo $emailErr; ?></p>

    <input
    type="text"
    name="phone"
    placeholder="Phone Number"
    required>

    <input
    type="password"
    name="password"
    placeholder="Password"
    required>

    <p><?php echo $passwordErr; ?></p>

    <input
    type="password"
    name="confirm_password"
    placeholder="Confirm Password"
    required>

    <p><?php echo $confirmPasswordErr; ?></p>

    <!-- AREA -->

    <select
    name="zone"
    id="zone"
    required>

        <option value="">
            Select Your Area
        </option>

        <option value="Thabong">
            Thabong
        </option>

        <option value="Bronville">
            Bronville
        </option>

        <option value="Hani Park">
            Hani Park
        </option>

        <option value="Kutlwanong">
            Kutlwanong
        </option>

        <option value="Welkom CBD">
            Welkom CBD
        </option>

        <option value="Virginia">
            Virginia
        </option>

        <option value="Odendaalsrus">
            Odendaalsrus
        </option>

        <option value="Allanridge">
            Allanridge
        </option>

        <option value="Other">
            Other
        </option>

    </select>

    <!-- SHOW ONLY IF OTHER IS SELECTED -->

    <input
    type="text"
    name="other_zone"
    id="other_zone"
    placeholder="Enter Your Area"
    style="display:none;">

    <select name="role" required>

        <option value="">
            Select Account Type
        </option>

        <option value="buyer">
            Buyer
        </option>

        <option value="seller">
            Seller
        </option>

    </select>

    <br><br>

    <button type="submit">
        Register
    </button>

</form>

</div>

<p>

    Already have an account?

    <a href="login.php">
        Login
    </a>

</p>

<script>

document.getElementById("zone").addEventListener("change", function() {

    let otherField =
    document.getElementById("other_zone");

    if (this.value === "Other") {

        otherField.style.display = "block";

    } else {

        otherField.style.display = "none";
        otherField.value = "";

    }

});

</script>

</body>
</html>