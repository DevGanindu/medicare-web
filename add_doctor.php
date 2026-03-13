<?php
// ============================================
// Add Doctor (Admin only)
// Creates user account + doctor record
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
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");

    if (mysqli_num_rows($check) > 0) {
        header("Location: admin_dashboard.php?error=A user with this email already exists.");
    } else {
        // Create user account with doctor role
        $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'doctor')";

        if (mysqli_query($conn, $sql)) {
            $user_id = mysqli_insert_id($conn);

            // Create doctor record
            $sql2 = "INSERT INTO doctors (user_id, specialization, phone) VALUES ($user_id, '$specialization', '$phone')";
            mysqli_query($conn, $sql2);

            header("Location: admin_dashboard.php?success=Doctor added successfully!");
        } else {
            header("Location: admin_dashboard.php?error=Failed to add doctor.");
        }
    }
} else {
    header("Location: admin_dashboard.php");
}
exit();
?>
