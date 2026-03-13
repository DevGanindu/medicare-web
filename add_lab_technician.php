<?php
// ============================================
// Add Lab Technician (Admin only)
// Creates user account with lab_technician role
// ============================================
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");

    if (mysqli_num_rows($check) > 0) {
        header("Location: admin_dashboard.php?error=A user with this email already exists.");
    } else {
        $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'lab_technician')";

        if (mysqli_query($conn, $sql)) {
            header("Location: admin_dashboard.php?success=Lab Technician added successfully!");
        } else {
            header("Location: admin_dashboard.php?error=Failed to add lab technician.");
        }
    }
} else {
    header("Location: admin_dashboard.php");
}
exit();
?>
