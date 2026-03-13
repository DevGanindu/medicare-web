// ============================================
// MediCare Plus - JavaScript Functions
// Form validation and confirm popups
// ============================================

/**
 * Validate email format
 * Returns true if email looks valid
 */
function isValidEmail(email) {
    var pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}

/**
 * Validate the registration form
 * Checks: name not empty, valid email, password length
 */
function validateRegisterForm() {
    var name = document.getElementById('name').value.trim();
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value;
    var confirmPassword = document.getElementById('confirm_password').value;

    // Check if name is empty
    if (name === '') {
        alert('Please enter your name.');
        return false;
    }

    // Check if email is valid
    if (!isValidEmail(email)) {
        alert('Please enter a valid email address.');
        return false;
    }

    // Check password length
    if (password.length < 6) {
        alert('Password must be at least 6 characters long.');
        return false;
    }

    // Check if passwords match
    if (password !== confirmPassword) {
        alert('Passwords do not match.');
        return false;
    }

    return true;
}

/**
 * Validate the login form
 * Checks: valid email and password not empty
 */
function validateLoginForm() {
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value;

    if (!isValidEmail(email)) {
        alert('Please enter a valid email address.');
        return false;
    }

    if (password === '') {
        alert('Please enter your password.');
        return false;
    }

    return true;
}

/**
 * Confirm before cancelling/deleting something
 * Shows a browser confirm popup
 */
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this?');
}

/**
 * Confirm before cancelling an appointment
 */
function confirmCancel() {
    return confirm('Are you sure you want to cancel this appointment?');
}

/**
 * Validate appointment booking form
 */
function validateAppointmentForm() {
    var doctor = document.getElementById('doctor_id').value;
    var service = document.getElementById('service_id').value;
    var date = document.getElementById('appointment_date').value;
    var time = document.getElementById('appointment_time').value;

    if (doctor === '') {
        alert('Please select a doctor.');
        return false;
    }

    if (service === '') {
        alert('Please select a service.');
        return false;
    }

    if (date === '') {
        alert('Please select a date.');
        return false;
    }

    if (time === '') {
        alert('Please select a time.');
        return false;
    }

    return true;
}

/**
 * Validate report upload form
 */
function validateUploadForm() {
    var fileInput = document.getElementById('report_file');

    if (!fileInput || fileInput.files.length === 0) {
        alert('Please select a file to upload.');
        return false;
    }

    return true;
}
