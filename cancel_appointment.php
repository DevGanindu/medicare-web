<?php
// ============================================
// Cancel Appointment
// Sets appointment status to 'Cancelled'
// ============================================
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $appointment_id = (int)$_GET['id'];

    // Update status to Cancelled
    $sql = "UPDATE appointments SET status = 'Cancelled' WHERE id = $appointment_id";

    // Determine where to redirect
    if (isset($_GET['from']) && $_GET['from'] == 'receptionist') {
        $redirect = 'receptionist_dashboard.php';
    } else {
        $redirect = 'patient_dashboard.php';
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: $redirect?success=Appointment cancelled successfully.");
    } else {
        header("Location: $redirect?error=Failed to cancel appointment.");
    }
} else {
    header("Location: login.php");
}
exit();
?>
