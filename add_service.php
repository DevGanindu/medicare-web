<?php
// ============================================
// Add Service (Admin only)
// ============================================
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];

    $sql = "INSERT INTO services (name, description, price) VALUES ('$name', '$description', $price)";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?success=Service added successfully!");
    } else {
        header("Location: admin_dashboard.php?error=Failed to add service.");
    }
} else {
    header("Location: admin_dashboard.php");
}
exit();
?>
