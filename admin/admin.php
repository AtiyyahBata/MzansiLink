<?php
session_start();

require_once __DIR__ . '/../config/config.php';

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// CHECK ADMIN
if ($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

// DELETE USER
if (isset($_GET['delete_user'])) {

    $user_id = $_GET['delete_user'];

    mysqli_query(
        $conn,
        "DELETE FROM users WHERE id='$user_id'"
    );

    header("Location: admin.php");
    exit();
}

// DELETE PRODUCT
if (isset($_GET['delete_product'])) {

    $product_id = $_GET['delete_product'];

    mysqli_query(
        $conn,
        "DELETE FROM products WHERE id='$product_id'"
    );

    header("Location: admin.php");
    exit();
}


// GET USERS
$users = mysqli_query($conn,
"SELECT * FROM users ORDER BY id DESC");

// GET PRODUCTS
$products = mysqli_query($conn,
"SELECT * FROM products ORDER BY id DESC");

// TOTAL USERS
$total_users = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);

// TOTAL PRODUCTS
$total_products = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM products")
);

// TOTAL ORDERS
$total_orders = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM orders")
);

// TOTAL REPORTS
$total_reports = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM reports")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">

    <h1>MzansiLink Admin 👑</h1>

    <div class="dropdown">
        <button class="dropbtn">

            ☰ Menu

        </button>

        <div class="dropdown-content">
            <a href="reports.php">
                View Reports 🚨
            </a>

            <a href="settings.php">
                Settings ⚙️
            </a>

            <a href="../auth/logout.php">
                Logout
            </a>

        </div>

    </div>

</div>

<hr>

<h2>Dashboard Overview 📊</h2>

<div class="stats-container">

    <div class="stat-card">

        <h3><?php echo $total_users; ?></h3>

        <p>Total Users</p>

    </div>

    <div class="stat-card">

        <h3><?php echo $total_products; ?></h3>

        <p>Total Products</p>

    </div>

    <div class="stat-card">

        <h3><?php echo $total_orders; ?></h3>

        <p>Total Orders</p>

    </div>

    <div class="stat-card">

        <h3><?php echo $total_reports; ?></h3>

        <p>Total Reports</p>

    </div>

</div>

<hr>

<h2>Users</h2>

<table border="1">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
</tr>

<?php while($user = mysqli_fetch_assoc($users)) { ?>

<tr>

    <td><?php echo $user['id']; ?></td>

    <td><?php echo $user['name']; ?></td>

    <td><?php echo $user['email']; ?></td>

    <td><?php echo $user['role']; ?></td>

    <td>

        <a href="?delete_user=<?php echo $user['id']; ?>"
        onclick="return confirm('Delete this user?');">

        Delete

        </a>

    </td>

</tr>

<?php } ?>

</table>

<hr>

<h2>Products</h2>

<table border="1">

<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Title</th>
    <th>Price</th>
    <th>Action</th>
</tr>

<?php while($product = mysqli_fetch_assoc($products)) { ?>

<tr>

    <td><?php echo $product['id']; ?></td>

    <td>

        <img
        src="../<?php echo $product['image']; ?>"
        width="80">

    </td>

    <td><?php echo $product['title']; ?></td>

    <td>R<?php echo $product['price']; ?></td>

    <td>

        <a href="?delete_product=<?php echo $product['id']; ?>"
        onclick="return confirm('Delete this product?');">

        Delete

        </a>

    </td>

</tr>

<?php } ?>

</table>

</body>
</html>
