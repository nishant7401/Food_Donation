<?php
session_start();

$host = "localhost";
$username = "root";
$password = "";
$database = "food_donation_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
