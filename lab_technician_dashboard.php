<?php
// ============================================
// Lab Technician Dashboard
// - Upload lab test results
// - View all lab reports
// - Link reports to patients
// ============================================
include 'header.php';
include 'db_connect.php';

// Check if user is logged in and is a lab technician
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'lab_technician') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get all patients (for upload form)
$patients_list = mysqli_query($conn, "SELECT patients.id, users.name FROM patients JOIN users ON patients.user_id = users.id ORDER BY users.name");

// Get all lab reports uploaded by this technician
$lab_reports = mysqli_query($conn, "
    SELECT lab_reports.*, users.name AS patient_name 
    FROM lab_reports 
    JOIN patients ON lab_reports.patient_id = patients.id 
    JOIN users ON patients.user_id = users.id 
    WHERE lab_reports.technician_id = $user_id 
    ORDER BY lab_reports.uploaded_at DESC
");

// Get stats for this technician
$total_reports = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM lab_reports WHERE technician_id = $user_id"))['count'];
$total_patients_served = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT patient_id) AS count FROM lab_reports WHERE technician_id = $user_id"))['count'];

// Check for messages
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<div class="container">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>Lab Technician Dashboard</h2>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! Upload and manage lab test results.</p>
    </div>

    <!-- Messages -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number"><?php echo $total_reports; ?></span>
            <span class="stat-label">Reports Uploaded</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $total_patients_served; ?></span>
            <span class="stat-label">Patients Served</span>
        </div>
    </div>

    <div class="dashboard-grid">

        <!-- Upload Lab Report Form -->
        <div class="card">
            <h3>Upload Lab Report</h3>
            <form method="POST" action="upload_lab_report.php" enctype="multipart/form-data" onsubmit="return validateUploadForm()">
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
                    <label for="test_name">Test Name</label>
                    <input type="text" id="test_name" name="test_name" placeholder="e.g. Complete Blood Count" required>
                </div>

                <div class="form-group">
                    <label for="report_file">Report File (PDF, Image)</label>
                    <input type="file" id="report_file" name="report_file" required>
                </div>

                <div class="form-group">
                    <label for="notes">Notes / Observations</label>
                    <textarea id="notes" name="notes" placeholder="Add observations or notes..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Upload Report</button>
            </form>
        </div>

        <!-- Recent Uploads -->
        <div class="card">
            <h3>My Uploaded Lab Reports</h3>
            <?php if (mysqli_num_rows($lab_reports) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Test Name</th>
                            <th>Notes</th>
                            <th>Date</th>
                            <th>File</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($lab = mysqli_fetch_assoc($lab_reports)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($lab['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($lab['test_name']); ?></td>
                                <td><?php echo htmlspecialchars($lab['notes']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($lab['uploaded_at'])); ?></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars($lab['file_path']); ?>" 
                                       target="_blank" class="btn btn-primary btn-sm">View</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #888;">No lab reports uploaded yet.</p>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php include 'footer.php'; ?>
