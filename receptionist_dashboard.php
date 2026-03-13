<?php
// ============================================
// Receptionist Dashboard
// - Create patient accounts
// - View all appointments
// - Create appointments for patients
// - Confirm / Cancel appointments
// ============================================
include 'header.php';
include 'db_connect.php';

// Check if user is logged in and is a receptionist
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receptionist') {
    header("Location: login.php");
    exit();
}

// Get all appointments
$appointments = mysqli_query($conn, "
    SELECT appointments.*, 
           u_patient.name AS patient_name, 
           u_doctor.name AS doctor_name, 
           services.name AS service_name
    FROM appointments 
    JOIN patients ON appointments.patient_id = patients.id 
    JOIN users AS u_patient ON patients.user_id = u_patient.id 
    JOIN doctors ON appointments.doctor_id = doctors.id 
    JOIN users AS u_doctor ON doctors.user_id = u_doctor.id 
    JOIN services ON appointments.service_id = services.id 
    ORDER BY appointments.appointment_date DESC, appointments.appointment_time ASC
");

// Get all patients (for booking form)
$patients_list = mysqli_query($conn, "SELECT patients.id, users.name FROM patients JOIN users ON patients.user_id = users.id ORDER BY users.name");

// Get all doctors (for booking form)
$doctors_list = mysqli_query($conn, "SELECT doctors.id, users.name, doctors.specialization FROM doctors JOIN users ON doctors.user_id = users.id ORDER BY users.name");

// Get all services
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY name");

// Check for messages
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<div class="container">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>Receptionist Dashboard</h2>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! Manage patient accounts and appointments from here.</p>
    </div>

    <!-- Messages -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="dashboard-grid">

        <!-- Register New Patient -->
        <div class="card">
            <h3>Register New Patient</h3>
            <form method="POST" action="add_patient.php">
                <div class="form-group">
                    <label for="pat_name">Full Name</label>
                    <input type="text" id="pat_name" name="name" placeholder="Patient's full name" required>
                </div>

                <div class="form-group">
                    <label for="pat_email">Email</label>
                    <input type="email" id="pat_email" name="email" placeholder="Patient's email" required>
                </div>

                <div class="form-group">
                    <label for="pat_password">Password</label>
                    <input type="password" id="pat_password" name="password" placeholder="Account password" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pat_phone">Phone (Optional)</label>
                        <input type="text" id="pat_phone" name="phone" placeholder="Phone number">
                    </div>
                    <div class="form-group">
                        <label for="pat_dob">Date of Birth (Optional)</label>
                        <input type="date" id="pat_dob" name="dob">
                    </div>
                </div>

                <div class="form-group">
                    <label for="pat_address">Address (Optional)</label>
                    <input type="text" id="pat_address" name="address" placeholder="Patient's address">
                </div>

                <button type="submit" class="btn btn-success">Register Patient</button>
            </form>
        </div>

        <!-- Create Appointment for Patient -->
        <div class="card">
            <h3>Create Appointment</h3>
            <form method="POST" action="book_appointment.php">
                <input type="hidden" name="booked_by" value="receptionist">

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
                    <label for="doctor_id">Select Doctor</label>
                    <select id="doctor_id" name="doctor_id" required>
                        <option value="">-- Choose a Doctor --</option>
                        <?php while ($doc = mysqli_fetch_assoc($doctors_list)): ?>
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
                        <?php while ($svc = mysqli_fetch_assoc($services)): ?>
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

                <button type="submit" class="btn btn-primary">Create Appointment</button>
            </form>
        </div>

    </div>

    <!-- All Appointments Table -->
    <div class="card">
        <h3>All Appointments</h3>
        <?php if ($appointments && mysqli_num_rows($appointments) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($apt = mysqli_fetch_assoc($appointments)): ?>
                        <tr>
                            <td>#<?php echo $apt['id']; ?></td>
                            <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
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
                                <?php if ($apt['status'] == 'Pending'): ?>
                                    <a href="confirm_appointment.php?id=<?php echo $apt['id']; ?>" 
                                       class="btn btn-success btn-sm">Confirm</a>
                                <?php endif; ?>
                                <?php if ($apt['status'] != 'Cancelled' && $apt['status'] != 'Completed'): ?>
                                    <a href="cancel_appointment.php?id=<?php echo $apt['id']; ?>&from=receptionist" 
                                       onclick="return confirmCancel()" 
                                       class="btn btn-danger btn-sm">Cancel</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #888;">No appointments found.</p>
        <?php endif; ?>
    </div>

</div>

<?php include 'footer.php'; ?>
