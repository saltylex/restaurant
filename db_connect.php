<?php
/**
 * Database Connection for Restaurant Management System
 * Compatible with XAMPP MySQL
 */

$servername = "localhost";
$username = "root";
$password = "";
$database = "restaurant_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set to UTF-8
$conn->set_charset("utf8");
?>
