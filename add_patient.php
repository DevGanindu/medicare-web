<?php
// ============================================
// Add Patient (Receptionist)
// Creates patient user account + patient record
// ============================================
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receptionist') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");

    if (mysqli_num_rows($check) > 0) {
        header("Location: receptionist_dashboard.php?error=A user with this email already exists.");
    } else {
        // Create user account
        $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'patient')";

        if (mysqli_query($conn, $sql)) {
            $user_id = mysqli_insert_id($conn);

            // Create patient record
            $dob_val = !empty($dob) ? "'$dob'" : "NULL";
            $phone_val = !empty($phone) ? "'$phone'" : "NULL";
            $address_val = !empty($address) ? "'$address'" : "NULL";
            mysqli_query($conn, "INSERT INTO patients (user_id, dob, phone, address) VALUES ($user_id, $dob_val, $phone_val, $address_val)");

            header("Location: receptionist_dashboard.php?success=Patient registered successfully!");
        } else {
            header("Location: receptionist_dashboard.php?error=Failed to register patient.");
        }
    }
} else {
    header("Location: receptionist_dashboard.php");
}
exit();
?>
