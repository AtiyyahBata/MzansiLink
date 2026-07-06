<?php
session_start(); // Start session

// Connect to the database
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Get current buyer ID
$buyer_id = $_SESSION['user_id'];

// Retrieve all orders placed by the buyer
$query = "
SELECT orders.*,
       products.title,
       products.price,
       products.image,
       users.name AS seller_name

FROM orders

JOIN products
ON orders.product_id = products.id

JOIN users
ON orders.seller_id = users.id

WHERE orders.buyer_id = '$buyer_id'

ORDER BY orders.order_date DESC
";

// Execute query
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>


<div class="navbar">

    <h2>My Orders 📦</h2>
    
    <a href="buyer_home.php">Marketplace</a>

</div>


<hr>

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<div style="
border:1px solid #ccc;
padding:15px;
margin-bottom:20px;
display:flex;
gap:20px;
align-items:center;
">

    <img
    src="../<?php echo $row['image']; ?>"
    width="120">

    <div>

        <h3>
            <?php echo $row['title']; ?>
        </h3>

        <p>
            Price: R<?php echo $row['price']; ?>
        </p>

        <p>
            Seller: <?php echo $row['seller_name']; ?>
        </p>

        <p>
            Status:
            <strong><?php echo $row['status']; ?></strong>
        </p>

        <p>
            <strong>Delivery Method:</strong>

            <?php echo $row['delivery_method']; ?>
        </p>

        <p>
            Ordered:
            <?php echo $row['order_date']; ?>
        </p>

    </div>

</div>

<?php
    }

} else {

    echo "<p>You have not placed any orders yet.</p>";
}
?>

</body>
</html>