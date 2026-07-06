<?php
session_start();

require_once __DIR__ . '/../config/config.php';

$id = $_GET['id'];

mysqli_query($conn, "

DELETE FROM wishlist

WHERE id='$id'

");

header("Location: wishlist.php");
exit();
?>