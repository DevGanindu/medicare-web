<?php
// ============================================
// MediCare Plus - Landing Page
// Public homepage for the healthcare system
// ============================================
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Welcome to <span>MediCare<em>+</em></span></h1>
        <p>Your trusted healthcare management platform. Book appointments, access medical reports, and connect with top doctors — all in one place.</p>
        <div class="hero-buttons">
            <a href="login.php" class="btn btn-primary btn-lg">Login</a>
            <a href="register.php" class="btn btn-success btn-lg">Register as Patient</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <h2 class="section-title">Why Choose MediCare+?</h2>
        <p class="section-subtitle">We provide a complete healthcare management experience</p>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🩺</div>
                <h3>Expert Doctors</h3>
                <p>Access qualified medical professionals across multiple specializations for your healthcare needs.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📅</div>
                <h3>Easy Appointments</h3>
                <p>Book, reschedule, or cancel appointments with just a few clicks from your dashboard.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Medical Reports</h3>
                <p>Receive and view your medical and lab reports securely online anytime, anywhere.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔬</div>
                <h3>Lab Services</h3>
                <p>Comprehensive lab testing with quick turnaround times and digital result delivery.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🏥</div>
                <h3>Multiple Services</h3>
                <p>From general checkups to specialized procedures, we offer a wide range of healthcare services.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Secure & Private</h3>
                <p>Your health data is protected with secure authentication and role-based access control.</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview Section -->
<section class="services-preview">
    <div class="container">
        <h2 class="section-title">Our Services</h2>
        <p class="section-subtitle">Quality healthcare services at affordable prices</p>

        <div class="services-grid">
            <?php
            include 'db_connect.php';
            $services = mysqli_query($conn, "SELECT * FROM services ORDER BY name LIMIT 6");
            if ($services && mysqli_num_rows($services) > 0):
                while ($service = mysqli_fetch_assoc($services)):
            ?>
                <div class="service-card">
                    <h4><?php echo htmlspecialchars($service['name']); ?></h4>
                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                    <span class="price">LKR <?php echo number_format($service['price'], 2); ?></span>
                </div>
            <?php 
                endwhile;
            else:
            ?>
                <p style="color: #888; grid-column: 1/-1; text-align:center;">Services coming soon!</p>
            <?php endif; ?>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="register.php" class="btn btn-primary btn-lg">Get Started Today</a>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works">
    <div class="container">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">Getting started is simple</p>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Create Account</h3>
                <p>Register as a patient with your basic details in just a minute.</p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Book Appointment</h3>
                <p>Choose your doctor, service, and preferred date and time.</p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Get Treatment</h3>
                <p>Visit the clinic and receive quality healthcare from our professionals.</p>
            </div>

            <div class="step-card">
                <div class="step-number">4</div>
                <h3>View Reports</h3>
                <p>Access your medical and lab reports online from your dashboard.</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact / Info Section -->
<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Contact Us</h2>
                <p>Have questions? We're here to help.</p>
                <div class="contact-item">
                    <strong>📍 Address:</strong>
                    <span>123 </span>
                </div>
                <div class="contact-item">
                    <strong>📞 Phone:</strong>
                    <span>+94 4 123 4567</span>
                </div>
                <div class="contact-item">
                    <strong>✉️ Email:</strong>
                    <span>info@medicareplus.com</span>
                </div>
                <div class="contact-item">
                    <strong>🕐 Hours:</strong>
                    <span>Mon - Sat: 8:00 AM - 8:00 PM</span>
                </div>
            </div>
            <div class="contact-map">
                <div class="map-placeholder">
                    <span>🏥</span>
                    <p>MediCare Plus</p>
                    <small>Healthcare Management System</small>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
