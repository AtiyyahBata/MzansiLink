<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

// CHECK IF USER IS A SELLER
if ($_SESSION['role'] != 'seller') {

    header("Location: ../buyer/buyer_home.php");
    exit();
}

// GET ALL PRODUCT CATEGORIES
$categories = mysqli_query($conn, 
"SELECT * FROM categories");

// ADD PRODUCT
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $category_id = $_POST['category_id'];

    $user_id = $_SESSION['user_id'];
    $zone = $_SESSION['zone'];

    // GET IMAGE DETAILS
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    // CREATE IMAGE PATH
    $image_path = "uploads/" . $image_name;

    // SAVE IMAGE TO UPLOADS FOLDER
    move_uploaded_file(
        $image_tmp,
        "../uploads/" . $image_name
    );

    // INSERT PRODUCT INTO DATABASE
    mysqli_query($conn, "
    INSERT INTO products
    (user_id, category_id, title, description, price, image, zone)
    VALUES
    ('$user_id', '$category_id', '$title', '$description', '$price', '$image_path', '$zone')
    ");

    // RETURN TO SELLER DASHBOARD
    header("Location: seller_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
        <link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

    <h2>MzansiLink 🏘️</h2>

    <a href="seller_dashboard.php">
        Dashboard
    </a>

    |

    <a href="../auth/logout.php">
        Logout
    </a>

</div>

<hr>

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

    <!-- TITLE -->

    <input type="text"
    name="title"
    placeholder="Product Title"
    required>

    <br><br>

    <!-- DESCRIPTION -->

    <textarea
    name="description"
    placeholder="Product Description"
    required></textarea>

    <br><br>

    <!-- PRICE -->

    <input type="number"
    step="0.01"
    name="price"
    placeholder="Price"
    required>

    <br><br>

    <!-- CATEGORY -->

    <select name="category_id" required>

        <option value="">
            Select Category
        </option>

        <?php
        while ($category = mysqli_fetch_assoc($categories)) {
        ?>

        <option value="<?php echo $category['id']; ?>">

            <?php echo $category['name']; ?>

        </option>

        <?php
        }
        ?>

    </select>

    <br><br>

    <!-- IMAGE -->

    <input type="file"
    name="image"
    required>

    <br><br>

    <!-- BUTTON -->

    <button type="submit">

        Add Product

    </button>

</form>

</body>
</html>