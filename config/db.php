<?php
// Project root URL
$base_url = "http://localhost/metro_style"; // Change for live server

$img_url = "http://localhost/metro_style/uploads/"; // Change for live server

$img_url_product = "http://localhost/metro_style/uploads/products/"; // Change for live server


// DB Connection
$servername = "localhost";
$username = "root";
$password = "root123";
$dbname = "metro_style";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>