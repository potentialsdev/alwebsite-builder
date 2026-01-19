<?php 
$host = "localhost";
$user = "root";
$password = ""; // no password by default in XAMPP
$dbname = "uai_ai_website_builder"; // make sure this matches your phpMyAdmin DB name

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>
