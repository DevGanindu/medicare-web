<?php
// ============================================
// Upload Lab Report (by Lab Technician)
// Moves uploaded file to /uploads/ folder
// ============================================
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'lab_technician') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $technician_id = $_SESSION['user_id'];
    $patient_id = (int)$_POST['patient_id'];
    $test_name = mysqli_real_escape_string($conn, $_POST['test_name']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    // Handle file upload
    if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] == 0) {
        // Create uploads folder if it doesn't exist
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Generate unique filename
        $file_name = time() . '_lab_' . basename($_FILES['report_file']['name']);
        $file_path = $upload_dir . $file_name;

        // Move the uploaded file
        if (move_uploaded_file($_FILES['report_file']['tmp_name'], $file_path)) {
            // Insert into database
            $sql = "INSERT INTO lab_reports (patient_id, technician_id, test_name, file_path, notes) 
                    VALUES ($patient_id, $technician_id, '$test_name', '$file_path', '$notes')";

            if (mysqli_query($conn, $sql)) {
                header("Location: lab_technician_dashboard.php?success=Lab report uploaded successfully!");
            } else {
                header("Location: lab_technician_dashboard.php?error=Database error. Please try again.");
            }
        } else {
            header("Location: lab_technician_dashboard.php?error=Failed to upload file.");
        }
    } else {
        header("Location: lab_technician_dashboard.php?error=Please select a file to upload.");
    }
} else {
    header("Location: lab_technician_dashboard.php");
}
exit();
?>
