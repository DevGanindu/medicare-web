<?php
// ============================================
// Book Appointment
// Handles POST from patient or receptionist dashboard
// ============================================
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = (int)$_POST['doctor_id'];
    $service_id = (int)$_POST['service_id'];
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $appointment_time = mysqli_real_escape_string($conn, $_POST['appointment_time']);

    // Determine patient_id based on who is booking
    if (isset($_POST['booked_by']) && $_POST['booked_by'] == 'receptionist') {
        // Receptionist selects the patient
        $patient_id = (int)$_POST['patient_id'];
        $redirect = 'receptionist_dashboard.php';
    } else {
        // Patient is booking for themselves
        $user_id = $_SESSION['user_id'];
        $patient_query = mysqli_query($conn, "SELECT id FROM patients WHERE user_id = $user_id");
        $patient = mysqli_fetch_assoc($patient_query);
        $patient_id = $patient['id'];
        $redirect = 'patient_dashboard.php';
    }

    // Insert the appointment
    $sql = "INSERT INTO appointments (patient_id, doctor_id, service_id, appointment_date, appointment_time, status) 
            VALUES ($patient_id, $doctor_id, $service_id, '$appointment_date', '$appointment_time', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        header("Location: $redirect?success=Appointment booked successfully!");
    } else {
        header("Location: $redirect?error=Failed to book appointment. Please try again.");
    }
} else {
    header("Location: login.php");
}
exit();
?>
