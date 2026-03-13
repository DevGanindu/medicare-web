<?php
// ============================================
// One-time script to set up admin password
// Run this once, then delete this file
// ============================================
include 'db_connect.php';

$admin_email = 'admin@medicare.com';
$admin_password = 'admin123';

// Generate proper hash
$hashed = password_hash($admin_password, PASSWORD_DEFAULT);

// Update the admin user's password
$sql = "UPDATE users SET password = '" . mysqli_real_escape_string($conn, $hashed) . "' WHERE email = '$admin_email'";

if (mysqli_query($conn, $sql)) {
    if (mysqli_affected_rows($conn) > 0) {
        echo "<h2>Admin password updated successfully!</h2>";
        echo "<p>Email: <strong>$admin_email</strong></p>";
        echo "<p>Password: <strong>$admin_password</strong></p>";
        echo "<p><a href='login.php'>Go to Login</a></p>";
    } else {
        echo "<h2>No admin user found. Creating one...</h2>";
        $sql2 = "INSERT INTO users (name, email, password, role) VALUES ('Admin', '$admin_email', '" . mysqli_real_escape_string($conn, $hashed) . "', 'admin')";
        if (mysqli_query($conn, $sql2)) {
            echo "<p>Admin account created!</p>";
            echo "<p>Email: <strong>$admin_email</strong></p>";
            echo "<p>Password: <strong>$admin_password</strong></p>";
            echo "<p><a href='login.php'>Go to Login</a></p>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
