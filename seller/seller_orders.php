<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

$seller_id = $_SESSION['user_id']; // Current seller ID

// GET ALL ORDERS FOR THIS SELLER
$query = "

SELECT orders.*,
       products.title,
       products.price,
       products.image,
       users.name AS buyer_name

FROM orders

JOIN products
ON orders.product_id = products.id

JOIN users
ON orders.buyer_id = users.id

WHERE orders.seller_id = '$seller_id'

ORDER BY orders.order_date DESC

";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Seller Orders</title>

    <link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="navbar">

    <h2>Orders Received 📦</h2>

    <div>

        <a href="seller_dashboard.php">
            Dashboard
        </a>

        <a href="../auth/logout.php">
            Logout
        </a>

    </div>

</div>

<div class="page">

<h2>Customer Orders</h2>

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<div class="product-card">

    <img
    src="../<?php echo $row['image']; ?>"
    class="product-image">

    <h3>

        <?php echo $row['title']; ?>

    </h3>

    <p>

        <strong>Buyer:</strong>

        <?php echo $row['buyer_name']; ?>

    </p>

    <p>

        <strong>Price:</strong>

        R<?php echo number_format($row['price'], 2); ?>

    </p>

    <p>
        <strong>Delivery Method:</strong>
        <?php echo $row['delivery_method']; ?>
    </p>

    <p>

        <strong>Date:</strong>

        <?php echo $row['order_date']; ?>

    </p>

    <p>

        <strong>Status:</strong>

        <?php

        if($row['status'] == 'Pending'){

            echo "<span style='color:orange;font-weight:bold;'>Pending ⏳</span>";

        }elseif($row['status'] == 'Approved'){

            echo "<span style='color:green;font-weight:bold;'>Approved ✅</span>";

        }elseif($row['status'] == 'Completed'){

            echo "<span style='color:blue;font-weight:bold;'>Completed 📦</span>";

        }else{

            echo $row['status'];
        }

        ?>

    </p>

    <br>

    <?php if($row['status'] == 'Pending'){ ?>

        <a
        href="approve_order.php?id=<?php echo $row['id']; ?>"
        class="btn">

            Approve Order ✅

        </a>

    <?php } ?>

</div>

<br>

<?php
    }

} else {

    echo "<p>No orders received yet.</p>";
}
?>

</div>

</body>
</html>