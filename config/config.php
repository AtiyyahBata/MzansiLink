<?php

//database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mzansilink";

//database configuration for infinity free
//$servername = "sql206.infinityfree.com";
//$username = "if0_42139599";
//$password = "Trouble2027";
//$dbname = "if0_42139599_mzansilink";


//create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

//check connection
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());

}

?>