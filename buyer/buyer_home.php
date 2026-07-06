<?php
session_start(); // Start session

// Connect to the database
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

// Get user's zone from session
$zone = $_SESSION['zone'];

// Store search value
$search = "";

// Check if user entered a search term
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// Retrieve products based on zone and search term
$query = "
SELECT *
FROM products
WHERE zone='$zone'
AND title LIKE '%$search%'
ORDER BY id DESC
";

// Execute query
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Marketplace</title>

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

            <a href="buyer_home.php">
                Home
            </a>

            <a href="cart.php">
                Cart
            </a>

            <a href="buyer_orders.php">
                Orders
            </a>

            <a href="wallet.php">
                Wallet 💳
            </a>

            <a href="wishlist.php">
                 Wishlist ❤️
            </a>

            <a href="../messages/inbox.php">
                Inbox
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

<!-- PAGE -->

<div class="page">

    <h2>
        Products Near You (<?php echo $zone; ?>)
    </h2>

    <!-- SEARCH -->

    <form method="GET" class="search-form">

        <input
        type="text"
        name="search"
        placeholder="Search products..."
        value="<?php echo $search; ?>">

        <button type="submit">
            Search
        </button>

    </form>

    <!-- PRODUCTS -->

    <?php if(mysqli_num_rows($result) > 0){ ?>

    <div class="product-grid">

        <?php while($row = mysqli_fetch_assoc($result)){ ?>

        <div class="product-card">

            <img
            src="../<?php echo $row['image']; ?>"
            class="product-image"
            alt="Product Image">

            <h3 class="product-title">

                <?php echo $row['title']; ?>

            </h3>

            <p class="price">

                R<?php echo number_format($row['price'], 2); ?>

            </p>
            <br>
            <a
            href="../products/product.php?id=<?php echo $row['id']; ?>"
            class="btn">

                View Product

            </a>

        </div>

        <?php } ?>

    </div>

    <?php } else { ?>

        <p>
            No products available in your area.
        </p>

    <?php } ?>

</div>

<script src="../assets/search.js"></script>

</body>
</html>