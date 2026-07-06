<?php
session_start(); // Start session management

// Connect to the database
require_once __DIR__ . '/../config/config.php';

// Check if database connection exists
if (!isset($conn)) {
    die('Database connection not configured.');
}

// Variables to store validation errors
$emailErr = "";
$passwordErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get user input from login form
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate email field
    if (empty($email)) {
        $emailErr = "Email is required";
    }

    // Validate password field
    if (empty($password)) {
        $passwordErr = "Password is required";
    }

    // Continue only if there are no validation errors
    if (empty($emailErr) && empty($passwordErr)) {

        // Search for user by email
        $result = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($result) > 0) {

            // Fetch user details
            $user = mysqli_fetch_assoc($result);

            // Verify entered password against hashed password
            if (password_verify($password, $user['password'])) {

                // Store user information in session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['zone'] = $user['zone'];

                // Redirect user based on their role
                if ($user['role'] == 'seller') {

                    header("Location: ../seller/seller_dashboard.php");

                } else if ($user['role'] == 'admin') {

                    header("Location: ../admin/admin.php");

                } else {

                    header("Location: ../buyer/buyer_home.php");

                }

                exit();

            } else {

                // Incorrect password entered
                $passwordErr = "Incorrect password";
            }

        } else {

            // Email not found in database
            $emailErr = "No account found";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class = "navbar">
    <h2>Login</h2>
</div>

<div class= "auth-container">
  
    <form method="POST">

        <input type="email"
        name="email"
        placeholder="Email">

        <p><?php echo $emailErr; ?></p>

        <input type="password"
        name="password"
        placeholder="Password">

        <p><?php echo $passwordErr; ?></p>

        <button type="submit">
            Login
        </button>

    </form>


</div>


<p>
    Don't have an account?

    <a href="register.php">
        Register
    </a>
</p>

</body>
</html>