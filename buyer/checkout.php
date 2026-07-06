<?php
session_start();

require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* GET USER BALANCE */

$user_query = mysqli_query($conn, "

SELECT balance

FROM users

WHERE id='$user_id'

");

$user = mysqli_fetch_assoc($user_query);

$balance = $user['balance'];

/* GET CART ITEMS */

$cart_query = mysqli_query($conn, "

SELECT products.*

FROM cart

JOIN products
ON cart.product_id = products.id

WHERE cart.user_id='$user_id'

");

/* CALCULATE TOTAL */

$total = 0;

while($item = mysqli_fetch_assoc($cart_query)){

    $total += $item['price'];
}

/* PAYMENT */

if(isset($_POST['pay'])){

    $delivery_method = $_POST['delivery_method'];

    $delivery_fee = 0;

    if($delivery_method == "Delivery"){

        $delivery_fee = 20;
    }

    $grand_total = $total + $delivery_fee;

    /* CHECK BALANCE */

    if($balance >= $grand_total){

        $new_balance = $balance - $grand_total;

        /* UPDATE WALLET */

        mysqli_query($conn, "

        UPDATE users

        SET balance='$new_balance'

        WHERE id='$user_id'

        ");

        /* SAVE TRANSACTION */

        mysqli_query($conn, "

        INSERT INTO transactions
        (
            user_id,
            amount,
            transaction_type
        )

        VALUES
        (
            '$user_id',
            '$grand_total',
            'Purchase'
        )

        ");

        /* GET CART ITEMS AGAIN */

        $cart_items = mysqli_query($conn, "

        SELECT products.*

        FROM cart

        JOIN products
        ON cart.product_id = products.id

        WHERE cart.user_id='$user_id'

        ");

        while($product = mysqli_fetch_assoc($cart_items)){

            mysqli_query($conn, "

            INSERT INTO orders
            (
                buyer_id,
                seller_id,
                product_id,
                total_price,
                status,
                delivery_method
            )

            VALUES
            (
                '$user_id',
                '{$product['user_id']}',
                '{$product['id']}',
                '{$product['price']}',
                'Pending',
                '$delivery_method'
            )

            ");
        }

        /* CLEAR CART */

        mysqli_query($conn, "

        DELETE FROM cart

        WHERE user_id='$user_id'

        ");

        $_SESSION['success'] =
        "Payment successful!";

        header("Location: buyer_orders.php");
        exit();

    }else{

        $error =
        "Insufficient funds. Please top up your wallet before checking out.";

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Checkout</title>

<link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="navbar">

    <h2>Checkout 💳</h2>

    <a href="buyer_home.php">
        Marketplace
    </a>

    <a href="cart.php">
        Back To Cart
    </a>

</div>

<div class="page">

    <div class="checkout-card">

        <h2>Order Summary</h2>

        <hr><br>

        <p>

            <strong>Cart Total:</strong>

            R<?php echo number_format($total,2); ?>

        </p>

        <p>

            <strong>Local Delivery Fee:</strong>

            R20.00

        </p>

        <p>

            <strong>Maximum Total:</strong>

            R<?php echo number_format($total + 20,2); ?>

        </p>

        <br>

        <?php
        if(isset($error)){
        ?>

        <div class="error-box">

            <?php echo $error; ?>

            <br><br>

            <a href="wallet.php" class="btn">

                Go To Wallet 💳

            </a>

        </div>

        <br>

        <?php
        }
        ?>

        <form method="POST">

            <label>

                Delivery Method

            </label>

            <select name="delivery_method" required>

                <option value="Collection">

                    Local Collection (Free)

                </option>

                <option value="Delivery">

                    Local Delivery (+R20)

                </option>

            </select>

            <br><br>

            <button
            type="submit"
            name="pay">

                Pay Now 💳

            </button>

        </form>

    </div>

</div>

</body>
</html>