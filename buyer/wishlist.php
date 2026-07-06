<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php"); // Redirect if not logged in
    exit();
}

$user_id = $_SESSION['user_id']; // Current user ID

// GET ALL PRODUCTS SAVED IN USER'S WISHLIST
$result = mysqli_query($conn, "

SELECT wishlist.id AS wishlist_id,
       products.*

FROM wishlist

JOIN products
ON wishlist.product_id = products.id

WHERE wishlist.user_id='$user_id'

ORDER BY wishlist.id DESC

");
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Wishlist</title>

    <link rel="stylesheet" href="../assets/style.css">

</head>
<body>


<div class="navbar">

   <h2>❤️ My Wishlist</h2>

    <a href="../buyer/buyer_home.php">
        Marketplace
    </a>

</div>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<div class="product-card">

    <img
    src="../<?php echo $row['image']; ?>"
    class="product-image">

    <h3>

        <?php echo $row['title']; ?>

    </h3>

    <p class="price">

        R<?php echo $row['price']; ?>

    </p>

    <a href="../products/product.php?id=<?php echo $row['id']; ?>">
        View Product
    </a>

    |

    <a href="remove_wishlist.php?id=<?php echo $row['wishlist_id']; ?>">
        Remove
    </a>

</div>

<?php
}
?>

</body>
</html>