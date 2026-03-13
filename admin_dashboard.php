<?php
// ============================================
// Admin Dashboard
// - View stats (total patients, doctors, appointments)
// - Add new doctors, receptionists, lab technicians
// - Manage services (add, edit, delete)
// Only admin can create staff accounts
// ============================================
include 'header.php';
include 'db_connect.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get stats
$total_patients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM patients"))['count'];
$total_doctors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM doctors"))['count'];
$total_appointments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM appointments"))['count'];
$total_services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM services"))['count'];
$total_receptionists = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM users WHERE role = 'receptionist'"))['count'];
$total_lab_techs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM users WHERE role = 'lab_technician'"))['count'];

// Get all doctors
$doctors = mysqli_query($conn, "
    SELECT doctors.*, users.name, users.email 
    FROM doctors 
    JOIN users ON doctors.user_id = users.id 
    ORDER BY users.name
");

// Get all receptionists
$receptionists = mysqli_query($conn, "SELECT * FROM users WHERE role = 'receptionist' ORDER BY name");

// Get all lab technicians
$lab_techs = mysqli_query($conn, "SELECT * FROM users WHERE role = 'lab_technician' ORDER BY name");

// Get all services
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY name");

// Check if we are editing a service
$edit_service = null;
if (isset($_GET['edit_service'])) {
    $edit_id = (int)$_GET['edit_service'];
    $edit_result = mysqli_query($conn, "SELECT * FROM services WHERE id = $edit_id");
    $edit_service = mysqli_fetch_assoc($edit_result);
}

// Check for messages
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<div class="container">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>Admin Dashboard</h2>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! Manage the entire healthcare system from here.</p>
    </div>

    <!-- Messages -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number"><?php echo $total_patients; ?></span>
            <span class="stat-label">Patients</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $total_doctors; ?></span>
            <span class="stat-label">Doctors</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $total_appointments; ?></span>
            <span class="stat-label">Appointments</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $total_services; ?></span>
            <span class="stat-label">Services</span>
        </div>
    </div>

    <!-- ====== STAFF MANAGEMENT SECTION ====== -->

    <div class="dashboard-grid">

        <!-- Add Doctor Form -->
        <div class="card">
            <h3>Add New Doctor</h3>
            <form method="POST" action="add_doctor.php">
                <div class="form-group">
                    <label for="doc_name">Full Name</label>
                    <input type="text" id="doc_name" name="name" placeholder="Doctor's name" required>
                </div>

                <div class="form-group">
                    <label for="doc_email">Email</label>
                    <input type="email" id="doc_email" name="email" placeholder="Doctor's email" required>
                </div>

                <div class="form-group">
                    <label for="doc_password">Password</label>
                    <input type="password" id="doc_password" name="password" placeholder="Account password" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="specialization">Specialization</label>
                        <input type="text" id="specialization" name="specialization" placeholder="e.g. Cardiology" required>
                    </div>
                    <div class="form-group">
                        <label for="doc_phone">Phone</label>
                        <input type="text" id="doc_phone" name="phone" placeholder="Phone number" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Add Doctor</button>
            </form>
        </div>

        <!-- Add Receptionist Form -->
        <div class="card">
            <h3>Add New Receptionist</h3>
            <form method="POST" action="add_receptionist.php">
                <div class="form-group">
                    <label for="rec_name">Full Name</label>
                    <input type="text" id="rec_name" name="name" placeholder="Receptionist's name" required>
                </div>

                <div class="form-group">
                    <label for="rec_email">Email</label>
                    <input type="email" id="rec_email" name="email" placeholder="Receptionist's email" required>
                </div>

                <div class="form-group">
                    <label for="rec_password">Password</label>
                    <input type="password" id="rec_password" name="password" placeholder="Account password" required>
                </div>

                <button type="submit" class="btn btn-success">Add Receptionist</button>
            </form>
        </div>

    </div>

    <div class="dashboard-grid">

        <!-- Add Lab Technician Form -->
        <div class="card">
            <h3>Add New Lab Technician</h3>
            <form method="POST" action="add_lab_technician.php">
                <div class="form-group">
                    <label for="lab_name">Full Name</label>
                    <input type="text" id="lab_name" name="name" placeholder="Technician's name" required>
                </div>

                <div class="form-group">
                    <label for="lab_email">Email</label>
                    <input type="email" id="lab_email" name="email" placeholder="Technician's email" required>
                </div>

                <div class="form-group">
                    <label for="lab_password">Password</label>
                    <input type="password" id="lab_password" name="password" placeholder="Account password" required>
                </div>

                <button type="submit" class="btn btn-success">Add Lab Technician</button>
            </form>
        </div>

        <!-- Add/Edit Service Form -->
        <div class="card">
            <h3><?php echo $edit_service ? 'Edit Service' : 'Add New Service'; ?></h3>
            <form method="POST" action="<?php echo $edit_service ? 'edit_service.php' : 'add_service.php'; ?>">
                <?php if ($edit_service): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_service['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="service_name">Service Name</label>
                    <input type="text" id="service_name" name="name" 
                           value="<?php echo $edit_service ? htmlspecialchars($edit_service['name']) : ''; ?>" 
                           placeholder="e.g. Blood Test" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" 
                              placeholder="Describe the service..."><?php echo $edit_service ? htmlspecialchars($edit_service['description']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Price ($)</label>
                    <input type="number" id="price" name="price" step="0.01" 
                           value="<?php echo $edit_service ? $edit_service['price'] : ''; ?>" 
                           placeholder="0.00" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_service ? 'Update Service' : 'Add Service'; ?>
                </button>
                <?php if ($edit_service): ?>
                    <a href="admin_dashboard.php" class="btn btn-warning" style="margin-left:10px;">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

    </div>

    <!-- Doctors List -->
    <div class="card">
        <h3>Registered Doctors</h3>
        <?php if (mysqli_num_rows($doctors) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Specialization</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($doc = mysqli_fetch_assoc($doctors)): ?>
                        <tr>
                            <td>Dr. <?php echo htmlspecialchars($doc['name']); ?></td>
                            <td><?php echo htmlspecialchars($doc['email']); ?></td>
                            <td><?php echo htmlspecialchars($doc['specialization']); ?></td>
                            <td><?php echo htmlspecialchars($doc['phone']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #888;">No doctors registered yet.</p>
        <?php endif; ?>
    </div>

    <!-- Receptionists & Lab Technicians -->
    <div class="dashboard-grid">
        <div class="card">
            <h3>Receptionists (<?php echo $total_receptionists; ?>)</h3>
            <?php if (mysqli_num_rows($receptionists) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($rec = mysqli_fetch_assoc($receptionists)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($rec['name']); ?></td>
                                <td><?php echo htmlspecialchars($rec['email']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($rec['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #888;">No receptionists yet.</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Lab Technicians (<?php echo $total_lab_techs; ?>)</h3>
            <?php if (mysqli_num_rows($lab_techs) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($lt = mysqli_fetch_assoc($lab_techs)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($lt['name']); ?></td>
                                <td><?php echo htmlspecialchars($lt['email']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($lt['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #888;">No lab technicians yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Services List -->
    <div class="card">
        <h3>All Services</h3>
        <?php if (mysqli_num_rows($services) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($services, 0);
                    while ($svc = mysqli_fetch_assoc($services)): 
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($svc['name']); ?></td>
                            <td><?php echo htmlspecialchars($svc['description']); ?></td>
                            <td>$<?php echo number_format($svc['price'], 2); ?></td>
                            <td>
                                <a href="admin_dashboard.php?edit_service=<?php echo $svc['id']; ?>" 
                                   class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_service.php?id=<?php echo $svc['id']; ?>" 
                                   onclick="return confirmDelete('Are you sure you want to delete this service?')"
                                   class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #888;">No services added yet.</p>
        <?php endif; ?>
    </div>

</div>

<?php include 'footer.php'; ?>
