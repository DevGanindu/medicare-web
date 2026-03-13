<?php
// ============================================
// Upload Medical Report (by Doctor)
// Moves uploaded file to /uploads/ folder
// ============================================
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $patient_id = (int)$_POST['patient_id'];
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    // Get doctor_id from user_id
    $doc_query = mysqli_query($conn, "SELECT id FROM doctors WHERE user_id = $user_id");
    $doctor = mysqli_fetch_assoc($doc_query);
    $doctor_id = $doctor['id'];

    // Handle file upload
    if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] == 0) {
        // Create uploads folder if it doesn't exist
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Generate unique filename
        $file_name = time() . '_' . basename($_FILES['report_file']['name']);
        $file_path = $upload_dir . $file_name;

        // Move the uploaded file
        if (move_uploaded_file($_FILES['report_file']['tmp_name'], $file_path)) {
            // Insert into database
            $sql = "INSERT INTO medical_reports (patient_id, doctor_id, file_path, notes) 
                    VALUES ($patient_id, $doctor_id, '$file_path', '$notes')";

            if (mysqli_query($conn, $sql)) {
                header("Location: doctor_dashboard.php?success=Report uploaded successfully!");
            } else {
                header("Location: doctor_dashboard.php?error=Database error. Please try again.");
            }
        } else {
            header("Location: doctor_dashboard.php?error=Failed to upload file.");
        }
    } else {
        header("Location: doctor_dashboard.php?error=Please select a file to upload.");
    }
} else {
    header("Location: doctor_dashboard.php");
}
exit();
?>
