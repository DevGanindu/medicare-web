<?php
// ============================================
// Database Connection File
// Simple mysqli connection to MySQL
// ============================================

$host = "localhost";
$username = "root";
$password = "";  // default XAMPP password is empty
$database = "medicare_plus";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
