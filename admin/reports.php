<?php

session_start(); // Start session

require_once __DIR__ . '/../config/config.php'; // Include database connection

// Retrieve all reported products with product and user details
$query = "

SELECT reports.*,
       products.title,
       users.name

FROM reports

JOIN products
ON reports.product_id = products.id

JOIN users
ON reports.reported_by = users.id

ORDER BY reports.report_date DESC

";

// Execute query
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>

<title>Reported Listings</title>

<link rel="stylesheet" href="../assets/style.css">

</head>
<body>
<div class="navbar">
    <h2>Reported Listings 🚨</h2>

    <a href="../admin/admin.php">
        Admin Panel
    </a>
</div>


<?php
while($row = mysqli_fetch_assoc($result)){
?>

<div class="product-card">

<h3>

<?php echo $row['title']; ?>

</h3>

<p>

<strong>Reported By:</strong>

<?php echo $row['name']; ?>

</p>

<p>

<strong>Reason:</strong>

<?php echo $row['reason']; ?>

</p>

<p>

<strong>Status:</strong>

<?php echo $row['status']; ?>

</p>
<br>
<a
href="delete_product.php?id=<?php echo $row['product_id']; ?>"
class="btn">

Delete Listing

</a>

</div>

<br>

<?php
}
?>

</body>
</html>