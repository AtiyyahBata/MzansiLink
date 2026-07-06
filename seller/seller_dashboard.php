<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

// CHECK IF USER IS A SELLER
if ($_SESSION['role'] != 'seller') {

    header("Location: ../buyer/buyer_home.php");
    exit();
}

// GET CURRENT SELLER ID
$user_id = $_SESSION['user_id'];

// FETCH ALL PRODUCTS ADDED BY THIS SELLER
$result = mysqli_query($conn, 
"SELECT * FROM products
WHERE user_id='$user_id'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Dashboard</title>
        <link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

    <h2>MzansiLink 🏘️</h2>

    <div class="dropdown">

        <button class="dropbtn">

            ☰ Menu

        </button>

        <div class="dropdown-content">

            <a href="seller_dashboard.php">
                Dashboard
            </a>

            <a href="add_product.php">
                Add Product
            </a>

            <a href="seller_orders.php">
                Orders
            </a>

            <a href="../messages/inbox.php">
                Inbox 📩
            </a>

             <a href="settings.php">
                Settings
            </a>

            <a href="../auth/logout.php">
                Logout
            </a>
            
        </div>

    </div>

    
    
</div>

<hr>

<h2>
    Seller Dashboard
</h2>

<p>
    Welcome,
    <?php echo $_SESSION['user_name']; ?>
</p>

<hr>

<h3>
    Your Products
</h3>

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<div style="border:1px solid #ccc; padding:15px; margin-bottom:20px; width:300px; ">

    <!-- PRODUCT IMAGE -->

    <img
    src="../<?php echo $row['image']; ?>"
    width="250">

    <!-- PRODUCT TITLE -->

    <h3>
        <?php echo $row['title']; ?>
    </h3>

    <!-- PRODUCT PRICE -->

    <p>
        R<?php echo $row['price']; ?>
    </p>

    <!-- EDIT PRODUCT -->

    <a href="edit_product.php?id=<?php echo $row['id']; ?>">
        Edit Product
    </a>

</div>

<?php
    }

} else {

    echo "<p>No products added yet.</p>";
}
?>

</body>
</html>