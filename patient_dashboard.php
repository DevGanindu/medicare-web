<?php
// ============================================
// Patient Dashboard
// - View available services
// - Book appointments
// - View own appointments
// - View medical/lab reports
// ============================================
include 'header.php';
include 'db_connect.php';

// Check if user is logged in and is a patient
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get patient record
$patient_query = mysqli_query($conn, "SELECT * FROM patients WHERE user_id = $user_id");
$patient = mysqli_fetch_assoc($patient_query);
$patient_id = $patient['id'];

// Get all services
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY name");

// Get all doctors (for booking form)
$doctors = mysqli_query($conn, "SELECT doctors.id, users.name, doctors.specialization FROM doctors JOIN users ON doctors.user_id = users.id ORDER BY users.name");

// Get patient's appointments
$appointments = mysqli_query($conn, "
    SELECT appointments.*, users.name AS doctor_name, services.name AS service_name, doctors.specialization 
    FROM appointments 
    JOIN doctors ON appointments.doctor_id = doctors.id 
    JOIN users ON doctors.user_id = users.id 
    JOIN services ON appointments.service_id = services.id 
    WHERE appointments.patient_id = $patient_id 
    ORDER BY appointments.appointment_date DESC
");

// Get patient's medical reports
$reports = mysqli_query($conn, "
    SELECT medical_reports.*, users.name AS doctor_name 
    FROM medical_reports 
    JOIN doctors ON medical_reports.doctor_id = doctors.id 
    JOIN users ON doctors.user_id = users.id 
    WHERE medical_reports.patient_id = $patient_id 
    ORDER BY medical_reports.uploaded_at DESC
");

// Get patient's lab reports
$lab_reports = mysqli_query($conn, "
    SELECT lab_reports.*, users.name AS technician_name 
    FROM lab_reports 
    JOIN users ON lab_reports.technician_id = users.id 
    WHERE lab_reports.patient_id = $patient_id 
    ORDER BY lab_reports.uploaded_at DESC
");

// Check for success/error messages from redirects
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<div class="container">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
        <p>Manage your appointments and view your medical reports from your personal dashboard.</p>
    </div>

    <!-- Messages -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Available Services -->
    <div class="card">
        <h3>Available Services</h3>
        <div class="services-grid">
            <?php while ($service = mysqli_fetch_assoc($services)): ?>
                <div class="service-card">
                    <h4><?php echo htmlspecialchars($service['name']); ?></h4>
                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                    <span class="price">$<?php echo number_format($service['price'], 2); ?></span>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Dashboard Grid: Booking + Appointments -->
    <div class="dashboard-grid">

        <!-- Book Appointment Form -->
        <div class="card">
            <h3>Book an Appointment</h3>
            <form method="POST" action="book_appointment.php" onsubmit="return validateAppointmentForm()">
                <div class="form-group">
                    <label for="doctor_id">Select Doctor</label>
                    <select id="doctor_id" name="doctor_id" required>
                        <option value="">-- Choose a Doctor --</option>
                        <?php 
                        // Reset the doctors result pointer
                        mysqli_data_seek($doctors, 0);
                        while ($doc = mysqli_fetch_assoc($doctors)): 
                        ?>
                            <option value="<?php echo $doc['id']; ?>">
                                Dr. <?php echo htmlspecialchars($doc['name']); ?> (<?php echo htmlspecialchars($doc['specialization']); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="service_id">Select Service</label>
                    <select id="service_id" name="service_id" required>
                        <option value="">-- Choose a Service --</option>
                        <?php 
                        // Reset services pointer
                        mysqli_data_seek($services, 0);
                        while ($svc = mysqli_fetch_assoc($services)): 
                        ?>
                            <option value="<?php echo $svc['id']; ?>">
                                <?php echo htmlspecialchars($svc['name']); ?> ($<?php echo number_format($svc['price'], 2); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="appointment_date">Date</label>
                        <input type="date" id="appointment_date" name="appointment_date" required>
                    </div>
                    <div class="form-group">
                        <label for="appointment_time">Time</label>
                        <input type="time" id="appointment_time" name="appointment_time" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Book Appointment</button>
            </form>
        </div>

        <!-- My Appointments -->
        <div class="card">
            <h3>My Appointments</h3>
            <?php if (mysqli_num_rows($appointments) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($apt = mysqli_fetch_assoc($appointments)): ?>
                            <tr>
                                <td>Dr. <?php echo htmlspecialchars($apt['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($apt['service_name']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($apt['appointment_date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower($apt['status']); ?>">
                                        <?php echo $apt['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($apt['status'] == 'Pending' || $apt['status'] == 'Confirmed'): ?>
                                        <a href="cancel_appointment.php?id=<?php echo $apt['id']; ?>" 
                                           onclick="return confirmCancel()" 
                                           class="btn btn-danger btn-sm">Cancel</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #888;">No appointments yet. Book one above!</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Medical Reports -->
    <div class="card">
        <h3>My Medical Reports</h3>
        <?php if (mysqli_num_rows($reports) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Doctor</th>
                        <th>Notes</th>
                        <th>Date</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($report = mysqli_fetch_assoc($reports)): ?>
                        <tr>
                            <td>Dr. <?php echo htmlspecialchars($report['doctor_name']); ?></td>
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
            <p style="color: #888;">No medical reports yet.</p>
        <?php endif; ?>
    </div>

    <!-- Lab Reports -->
    <div class="card">
        <h3>My Lab Reports</h3>
        <?php if (mysqli_num_rows($lab_reports) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Test Name</th>
                        <th>Technician</th>
                        <th>Notes</th>
                        <th>Date</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($lab = mysqli_fetch_assoc($lab_reports)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($lab['test_name']); ?></td>
                            <td><?php echo htmlspecialchars($lab['technician_name']); ?></td>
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
            <p style="color: #888;">No lab reports yet.</p>
        <?php endif; ?>
    </div>

</div>

<?php include 'footer.php'; ?>
