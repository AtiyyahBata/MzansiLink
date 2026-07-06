<?php
session_start();

require_once __DIR__ . '/config/config.php';

// GET FEATURED PRODUCTS
$result = mysqli_query($conn, "
SELECT * FROM products
ORDER BY id DESC
LIMIT 6
");
?>


<!DOCTYPE html>
<html>
<head>
    <title>MzansiLink</title>
    <link rel="stylesheet" href="assets/style.css">

</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

    <h1>MzansiLink 🏘️</h1>

    <div>

        <a href="index.php">Home</a>

        <a href="auth/login.php">Login</a>

        <a href="auth/register.php">Register</a>

    </div>

</div>

<!-- HERO -->

<div class="hero">

    <h1>Buy & Sell in Your Community</h1>

    <p>

        MzansiLink connects township buyers and sellers,
        helping local businesses grow while making
        products more accessible to everyone.

    </p>

    <br>

    <a href="auth/register.php" class="btn">
        Get Started
    </a>

</div>

<!-- WHY CHOOSE US -->

<div class="page">

    <h2>Why Choose MzansiLink?</h2>

    <div class="product-container">

        <div class="product-card">
            <h3>🏘️ Local Marketplace</h3>
            <p>Buy and sell within your community.</p>
        </div>

        <div class="product-card">
            <h3>💰 Affordable Deals</h3>
            <p>Find products at competitive prices.</p>
        </div>

        <div class="product-card">
            <h3>🤝 Support Small Businesses</h3>
            <p>Help local entrepreneurs grow.</p>
        </div>

        <div class="product-card">
            <h3>📱 Easy To Use</h3>
            <p>Simple buying and selling experience.</p>
        </div>

    </div>

</div>

<!-- CATEGORIES -->

<div class="page">

    <h2>Popular Categories</h2>

    <div class="product-container">

        <div class="product-card">
            <h3>📱 Electronics</h3>
        </div>

        <div class="product-card">
            <h3>👕 Fashion</h3>
        </div>

        <div class="product-card">
            <h3>🛋️ Furniture</h3>
        </div>

        <div class="product-card">
            <h3>🛒 Groceries</h3>
        </div>

        <div class="product-card">
            <h3>💄 Beauty</h3>
        </div>

    </div>

</div>

<!-- FEATURED PRODUCTS -->

<div class="page">

    <h2>🔥 Latest Products</h2>

    <div class="product-container">

    <?php
    if(mysqli_num_rows($result) > 0){

        while($row = mysqli_fetch_assoc($result)){
    ?>

        <div class="product-card">

            <img
            src="<?php echo $row['image']; ?>">

            <h3>

                <?php echo $row['title']; ?>

            </h3>

            <p class="price">

                R<?php echo $row['price']; ?>

            </p>

            <p>

                Login to view more

            </p>

        </div>

    <?php
        }
    }
    ?>

    </div>

</div>

<!-- HOW IT WORKS -->

<div class="page">

    <h2>How It Works</h2>

    <div class="product-container">

        <div class="product-card">

            <h3>1️⃣ Register</h3>

            <p>
                Create a free account.
            </p>

        </div>

        <div class="product-card">

            <h3>2️⃣ Browse Or Sell</h3>

            <p>
                Find products or list your own.
            </p>

        </div>

        <div class="product-card">

            <h3>3️⃣ Connect</h3>

            <p>
                Contact sellers and place orders.
            </p>

        </div>

    </div>

</div>


<!-- FOOTER -->

<div class="footer">

    <p>

        MzansiLink - Connecting Township Buyers and Sellers

    </p>

    <br>

    <p>

        © 2026 MzansiLink

    </p>

</div>

</body>
</html>