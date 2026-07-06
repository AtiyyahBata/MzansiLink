<?php
session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Database connection

// CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Current seller ID

// CHECK PRODUCT ID
if (!isset($_GET['id'])) {
    header("Location: seller_dashboard.php");
    exit();
}

$product_id = $_GET['id']; // Product to edit

// GET PRODUCT DETAILS
$query = "
SELECT *
FROM products
WHERE id='$product_id'
AND user_id='$user_id'
";

$result = mysqli_query($conn, $query);

$product = mysqli_fetch_assoc($result);

// CHECK PRODUCT EXISTS
if (!$product) {
    die("Product not found.");
}

// DELETE PRODUCT
if (isset($_GET['delete'])) {

    mysqli_query(
        $conn,
        "DELETE FROM products
        WHERE id='$product_id'
        AND user_id='$user_id'"
    );

    header("Location: seller_dashboard.php");
    exit();
}

// UPDATE PRODUCT
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get updated form values
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // Keep current image by default
    $image_path = $product['image'];

    // Check if a new image was uploaded
    if (!empty($_FILES['image']['name'])) {

        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];

        $image_path = "uploads/" . $image_name;

        // Save new image
        move_uploaded_file(
            $image_tmp,
            "../uploads/" . $image_name
        );
    }

    // Update product details in database
    $update = "
    UPDATE products
    SET
        title='$title',
        description='$description',
        price='$price',
        image='$image_path'
    WHERE id='$product_id'
    ";

    mysqli_query($conn, $update);

    header("Location: seller_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
        <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">

    <h2>Edit Product ✏️</h2>

    <a href="seller_dashboard.php">
        Dashboard
    </a>

    |

    <a href="../auth/logout.php">
        Logout
    </a>

</div>

<hr>

<form method="POST" enctype="multipart/form-data">

    <label>Product Title</label>
    <br>

    <input
        type="text"
        name="title"
        value="<?php echo $product['title']; ?>"
        required>

    <br><br>

    <label>Description</label>
    <br>

    <textarea
        name="description"
        rows="5"
        cols="40"
        required><?php echo $product['description']; ?></textarea>

    <br><br>

    <label>Price</label>
    <br>

    <input
        type="number"
        step="0.01"
        name="price"
        value="<?php echo $product['price']; ?>"
        required>

    <br><br>

    <label>Current Image</label>
    <br>

    <img
        src="../<?php echo $product['image']; ?>"
        width="200">

    <br><br>

    <label>Upload New Image (Optional)</label>
    <br>

    <input
        type="file"
        name="image">

    <br><br>
    <div class="product-buttons">

    <button type="submit">

        Save Changes 💾

    </button>

    <a
    href="edit_product.php?id=<?php echo $product_id; ?>&delete=1"
    class="btn-delete"
    onclick="return confirm('Are you sure you want to delete this product?');">

        🗑️ Delete Product
    </a>

</div>

</form>

</body>
</html>