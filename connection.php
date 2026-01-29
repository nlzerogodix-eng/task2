<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "galvez_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("DB Connection failed: " . mysqli_connect_error());
}
?>