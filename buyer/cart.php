<?php

session_start();

require_once __DIR__ . '/../config/config.php';

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// GET USER BALANCE
$user_query = mysqli_query($conn, "
SELECT balance
FROM users
WHERE id='$user_id'
");

$user = mysqli_fetch_assoc($user_query);

// FETCH CART PRODUCTS
$query = "
SELECT cart.id AS cart_id,
products.*

FROM cart

JOIN products
ON cart.product_id = products.id

WHERE cart.user_id='$user_id'
";

$result = mysqli_query($conn, $query);

// TOTAL
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Cart</title>

    <link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

    <h2>MzansiLink 🏘️</h2>

    <div>

        <a href="buyer_home.php">
            Marketplace
        </a>

        <a href="wishlist.php">
            Wishlist ❤️
        </a>

        <a href="buyer_orders.php">
            Orders 📦
        </a>

        <a href="../auth/logout.php">
            Logout
        </a>

    </div>

</div>

<div class="page">

<h2>My Cart 🛒</h2>

<p>

<hr>

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        $total += $row['price'];
?>

<div class="cart-item">

    <img
    src="../<?php echo $row['image']; ?>"
    alt="Product">

    <div>

        <h3>
            <?php echo $row['title']; ?>
        </h3>

        <p class="price">
            R<?php echo number_format($row['price'], 2); ?>
        </p>

        <a
        href="remove_from_cart.php?id=<?php echo $row['cart_id']; ?>"
        class="btn">

            Remove ❌

        </a>

    </div>

</div>

<?php
    }

} else {

    echo "<p>Your cart is empty.</p>";
}
?>

<hr>

<h3>

    Cart Total:
    R<?php echo number_format($total, 2); ?>

</h3>
<br><br>
<?php if($total > 0){ ?>

<a
href="checkout.php"
class="btn">

    Proceed To Checkout 💳

</a>

<?php } ?>

</div>

</body>
</html>