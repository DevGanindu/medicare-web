<?php
// ============================================
// Header file - included at the top of every page
// Contains navigation bar with role-based links
// ============================================
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Plus - Healthcare Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <a href="index.php" class="logo" style="color:#fff;">MediCare<span>+</span></a>
    <div class="nav-links">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="index.php">Home</a>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <!-- Admin Links -->
                <a href="admin_dashboard.php">Dashboard</a>
            <?php elseif ($_SESSION['role'] == 'doctor'): ?>
                <!-- Doctor Links -->
                <a href="doctor_dashboard.php">Dashboard</a>
            <?php elseif ($_SESSION['role'] == 'patient'): ?>
                <!-- Patient Links -->
                <a href="patient_dashboard.php">Dashboard</a>
            <?php elseif ($_SESSION['role'] == 'receptionist'): ?>
                <!-- Receptionist Links -->
                <a href="receptionist_dashboard.php">Dashboard</a>
            <?php elseif ($_SESSION['role'] == 'lab_technician'): ?>
                <!-- Lab Technician Links -->
                <a href="lab_technician_dashboard.php">Dashboard</a>
            <?php endif; ?>

            <span style="color: #d4e6f1; font-size: 14px;">
                Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                (<?php echo ucfirst(str_replace('_', ' ', $_SESSION['role'])); ?>)
            </span>
            <a href="logout.php" class="logout-btn">Logout</a>

        <?php else: ?>
            <!-- Not logged in -->
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>
