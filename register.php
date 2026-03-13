<?php
// ============================================
// Register Page
// Only patients can register publicly
// Doctors, Receptionists, Lab Technicians are
// created by Admin from the admin dashboard
// ============================================
include 'header.php';
include 'db_connect.php';

$error = '';
$success = '';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: " . $_SESSION['role'] . "_dashboard.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = "Name, email and password are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already registered. Please login.";
        } else {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user as patient only
            $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_password', 'patient')";
            
            if (mysqli_query($conn, $sql)) {
                $user_id = mysqli_insert_id($conn);

                // Create patient record with extra info
                $dob_val = !empty($dob) ? "'$dob'" : "NULL";
                $phone_val = !empty($phone) ? "'$phone'" : "NULL";
                $address_val = !empty($address) ? "'$address'" : "NULL";
                mysqli_query($conn, "INSERT INTO patients (user_id, dob, phone, address) VALUES ($user_id, $dob_val, $phone_val, $address_val)");

                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Patient Registration</h2>
        <p class="subtitle">Create your MediCare Plus patient account</p>

        <!-- Show error or success message -->
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php" onsubmit="return validateRegisterForm()">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Minimum 6 characters" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number (Optional)</label>
                <input type="text" id="phone" name="phone" placeholder="Your phone number">
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth (Optional)</label>
                <input type="date" id="dob" name="dob">
            </div>

            <div class="form-group">
                <label for="address">Address (Optional)</label>
                <input type="text" id="address" name="address" placeholder="Your address">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Register as Patient</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
