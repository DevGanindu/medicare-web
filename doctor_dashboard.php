<?php
// ============================================
// Doctor Dashboard
// - View upcoming appointments
// - Upload medical reports
// - View uploaded reports
// - Error handling for missing doctor record
// ============================================
include 'header.php';
include 'db_connect.php';

// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get doctor record - with error handling
$doctor_query = mysqli_query($conn, "SELECT * FROM doctors WHERE user_id = $user_id");

// Check if doctor record exists
if (!$doctor_query || mysqli_num_rows($doctor_query) == 0) {
    // Doctor user exists but no doctor profile yet
    ?>
    <div class="container">
        <div class="welcome-banner">
            <h2>Doctor Dashboard</h2>
            <p>Welcome, Dr. <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>
        <div class="alert alert-danger">
            <strong>Profile Not Complete:</strong> Your doctor profile has not been set up yet. 
            Please contact the administrator to complete your profile with specialization and phone details.
        </div>
    </div>
    <?php
    include 'footer.php';
    exit();
}

$doctor = mysqli_fetch_assoc($doctor_query);
$doctor_id = $doctor['id'];

// Get upcoming appointments for this doctor - with error handling
$appointments = mysqli_query($conn, "
    SELECT appointments.*, users.name AS patient_name, services.name AS service_name 
    FROM appointments 
    JOIN patients ON appointments.patient_id = patients.id 
    JOIN users ON patients.user_id = users.id 
    JOIN services ON appointments.service_id = services.id 
    WHERE appointments.doctor_id = $doctor_id 
    ORDER BY appointments.appointment_date ASC, appointments.appointment_time ASC
");

// Handle query failure
if (!$appointments) {
    $appointments_error = true;
} else {
    $appointments_error = false;
}

// Get patients for report upload dropdown
$patients_list = mysqli_query($conn, "SELECT patients.id, users.name FROM patients JOIN users ON patients.user_id = users.id ORDER BY users.name");

if (!$patients_list) {
    $patients_list_error = true;
} else {
    $patients_list_error = false;
}

// Get uploaded reports by this doctor
$reports = mysqli_query($conn, "
    SELECT medical_reports.*, users.name AS patient_name 
    FROM medical_reports 
    JOIN patients ON medical_reports.patient_id = patients.id 
    JOIN users ON patients.user_id = users.id 
    WHERE medical_reports.doctor_id = $doctor_id 
    ORDER BY medical_reports.uploaded_at DESC
");

if (!$reports) {
    $reports_error = true;
} else {
    $reports_error = false;
}

// Check for messages
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<div class="container">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>Doctor Dashboard</h2>
        <p>Welcome, Dr. <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 
           Specialization: <?php echo htmlspecialchars($doctor['specialization']); ?> | 
           Phone: <?php echo htmlspecialchars($doctor['phone']); ?>
        </p>
    </div>

    <!-- Messages -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Upcoming Appointments -->
    <div class="card">
        <h3>Upcoming Appointments</h3>
        <?php if ($appointments_error): ?>
            <div class="alert alert-danger">Unable to load appointments. Please try again later.</div>
        <?php elseif (mysqli_num_rows($appointments) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($apt = mysqli_fetch_assoc($appointments)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars($apt['service_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($apt['appointment_date'])); ?></td>
                            <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($apt['status']); ?>">
                                    <?php echo $apt['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #888;">No upcoming appointments.</p>
        <?php endif; ?>
    </div>

    <div class="dashboard-grid">

        <!-- Upload Report Form -->
        <div class="card">
            <h3>Upload Medical Report</h3>
            <?php if ($patients_list_error): ?>
                <div class="alert alert-danger">Unable to load patient list. Please try again later.</div>
            <?php else: ?>
                <form method="POST" action="upload_report.php" enctype="multipart/form-data" onsubmit="return validateUploadForm()">
                    <div class="form-group">
                        <label for="patient_id">Select Patient</label>
                        <select id="patient_id" name="patient_id" required>
                            <option value="">-- Choose a Patient --</option>
                            <?php while ($p = mysqli_fetch_assoc($patients_list)): ?>
                                <option value="<?php echo $p['id']; ?>">
                                    <?php echo htmlspecialchars($p['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="report_file">Report File (PDF, Image)</label>
                        <input type="file" id="report_file" name="report_file" required>
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" placeholder="Add notes about this report..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Upload Report</button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Uploaded Reports -->
        <div class="card">
            <h3>My Uploaded Reports</h3>
            <?php if ($reports_error): ?>
                <div class="alert alert-danger">Unable to load reports. Please try again later.</div>
            <?php elseif (mysqli_num_rows($reports) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Notes</th>
                            <th>Date</th>
                            <th>File</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($report = mysqli_fetch_assoc($reports)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($report['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($report['notes']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($report['uploaded_at'])); ?></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars($report['file_path']); ?>" 
                                       target="_blank" class="btn btn-primary btn-sm">View</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #888;">No reports uploaded yet.</p>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php include 'footer.php'; ?>
