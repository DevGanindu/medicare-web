<?php
// ============================================
// Edit Service (Admin only)
// ============================================
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];

    $sql = "UPDATE services SET name = '$name', description = '$description', price = $price WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?success=Service updated successfully!");
    } else {
        header("Location: admin_dashboard.php?error=Failed to update service.");
    }
} else {
    header("Location: admin_dashboard.php");
}
exit();
?>
