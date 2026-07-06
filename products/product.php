<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK PRODUCT ID
if (!isset($_GET['id'])) {

    header("Location: ../index.php"); // Return to homepage if no product selected
    exit();
}

$id = $_GET['id']; // Selected product ID

// FETCH PRODUCT, SELLER AND CATEGORY DETAILS
$query = "
SELECT products.*,
users.name AS seller_name,
users.phone,
categories.name AS category_name

FROM products

JOIN users
ON products.user_id = users.id

JOIN categories
ON products.category_id = categories.id

WHERE products.id='$id'
";

$result = mysqli_query($conn, $query);

// FETCH PRODUCT DATA
$product = mysqli_fetch_assoc($result);

// CHECK IF PRODUCT EXISTS
if (!$product) {

    echo "Product not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>
        <?php echo $product['title']; ?>
    </title>
        <link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

    <h2>MzansiLink 🏘️</h2>

    <a href="../buyer/buyer_home.php">
        Marketplace
    </a>

    <a href="../auth/logout.php">
        Logout
    </a>

</div>

<hr>

<!-- PRODUCT -->

<h2>
    <?php echo $product['title']; ?>
</h2>

<!-- IMAGE -->

<img
src="../<?php echo $product['image']; ?>"
width="400">

<br><br>

<!-- CATEGORY -->

<p>

    <strong>Category:</strong>

    <?php echo $product['category_name']; ?>

</p>

<!-- PRICE -->

<p>

    <strong>Price:</strong>

    R<?php echo $product['price']; ?>

</p>

<!-- DESCRIPTION -->

<p>

    <strong>Description:</strong>

    <?php echo $product['description']; ?>

</p>

<!-- ZONE -->

<p>

    <strong>Area:</strong>

    <?php echo $product['zone']; ?>

</p>

<hr>

<!-- SELLER INFO -->

<h3>Seller Information</h3>

<p>

    <strong>Seller:</strong>

    <?php echo $product['seller_name']; ?>

</p>

<p>

    <strong>Phone:</strong>

    <?php echo $product['phone']; ?>

</p>

<hr>

<!-- ACTIONS -->
<div class="product-buttons">

    <a
    href="../buyer/add_to_cart.php?id=<?php echo $product['id']; ?>"
    class="btn-cart">

        🛒 Add To Cart

    </a>

    <a
    href="../buyer/add_to_wishlist.php?id=<?php echo $product['id']; ?>"
    class="btn-wishlist">

        ❤️ Wishlist

    </a>

    <a
    href="../messages/message.php?seller_id=<?php echo $product['user_id']; ?>&product_id=<?php echo $product['id']; ?>"
    class="btn-message">

        💬 Message Seller

    </a>

    <a
    href="../reports/report_product.php?id=<?php echo $product['id']; ?>"
    class="btn">

    🚨 Report Listing

    </a>

</div>
</body>
</html>