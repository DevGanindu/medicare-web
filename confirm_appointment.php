<?php
// ============================================
// Confirm Appointment
// Sets appointment status to 'Confirmed'
// Used by receptionist
// ============================================
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $appointment_id = (int)$_GET['id'];

    $sql = "UPDATE appointments SET status = 'Confirmed' WHERE id = $appointment_id";

    if (mysqli_query($conn, $sql)) {
        header("Location: receptionist_dashboard.php?success=Appointment confirmed successfully.");
    } else {
        header("Location: receptionist_dashboard.php?error=Failed to confirm appointment.");
    }
} else {
    header("Location: receptionist_dashboard.php");
}
exit();
?>
