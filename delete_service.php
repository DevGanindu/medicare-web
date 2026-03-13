<?php
// ============================================
// Delete Service (Admin only)
// ============================================
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $sql = "DELETE FROM services WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?success=Service deleted successfully!");
    } else {
        header("Location: admin_dashboard.php?error=Failed to delete service. It may be linked to appointments.");
    }
} else {
    header("Location: admin_dashboard.php");
}
exit();
?>
