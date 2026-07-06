<?php
session_start();

require_once __DIR__ . '/../config/config.php';

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];

// GET ITEMS IN CART
$query = "
SELECT cart.*,
       products.user_id AS seller_id

FROM cart

JOIN products
ON cart.product_id = products.id

WHERE cart.user_id='$buyer_id'
";

$result = mysqli_query($conn, $query);

// CREATE ORDERS
while ($row = mysqli_fetch_assoc($result)) {

    $seller_id = $row['seller_id'];
    $product_id = $row['product_id'];

    mysqli_query($conn, "

    INSERT INTO orders
    (
        buyer_id,
        seller_id,
        product_id,
        status
    )

    VALUES
    (
        '$buyer_id',
        '$seller_id',
        '$product_id',
        'Pending'
    )

    ");
}

// CLEAR CART
mysqli_query(
    $conn,
    "DELETE FROM cart WHERE user_id='$buyer_id'"
);

// GO TO BUYER ORDERS
header("Location: buyer_orders.php");
exit();
?>