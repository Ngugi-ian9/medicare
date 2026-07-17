<?php
session_start();
$hospital_name = "Tokyo";
$hospital_phone = "(555) 333-3333";
$hospital_email = "tokyo@medicare.com";
$hospital_address = "1-1 Shibuya, Tokyo, Japan";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>iCare Hospital - <?php echo $hospital_name; ?></title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
    <!-- TOP BAR -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-left">
                <span><i class="fas fa-phone"></i> <?php echo $hospital_phone; ?></span>
                <span><i class="fas fa-envelope"></i> <?php echo $hospital_email; ?></span>
                <span><i class="fas fa-clock"></i> 24/7 Emergency Services</span>
            </div>
            <div class="top-bar-right">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_type'] === 'admin'): ?>
                        <a href="admin/admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <?php elseif ($_SESSION['user_type'] === 'doctor'): ?>
                        <a href="doctor-dashboard.php"><i class="fas fa-user-md"></i> Dashboard</a>
                    <?php else: ?>
                        <a href="patient-dashboard.php"><i class="fas fa-user"></i> Patient Portal</a>
                    <?php endif; ?>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="signup.php"><i class="fas fa-user-plus"></i> Sign Up</a>
                <?php endif; ?>
                <!-- ALL HOSPITALS LINK -->
                <a href="../../index.php" class="btn-top-appointment" style="background: #0077b6; color: #fff;"><i class="fas fa-globe"></i> All Hospitals</a>
                <a href="appointment.php" class="btn-top-appointment">Book Now</a>
            </div>
        </div>
    </div>

    <!-- HEADER -->
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="index.php">🏥 iCare Hospital <?php echo $hospital_name; ?></a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="doctors.php">Doctors</a></li>
                    <li><a href="appointment.php">Book Appointment</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-toggle" onclick="this.nextElementSibling.classList.toggle('open')">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Welcome to iCare Hospital <?php echo $hospital_name; ?></h1>
                <p>Providing compassionate, world-class healthcare to our community for over 30 years.</p>
                <div class="hero-buttons">
                    <a href="appointment.php" class="btn-primary">Book Appointment</a>
                    <a href="about.php" class="btn-secondary">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features">
        <div class="container">
            <div class="grid">
                <div class="feature-card">
                    <i class="fas fa-ambulance"></i>
                    <h3>24/7 Emergency</h3>
                    <p>Immediate care when you need it most.</p>
                    <a href="emergency.php">Learn More →</a>
                </div>
                <div class="feature-card">
                    <i class="fas fa-user-md"></i>
                    <h3>Expert Doctors</h3>
                    <p>Board-certified specialists across 50+ fields.</p>
                    <a href="doctors.php">Meet Our Team →</a>
                </div>
                <div class="feature-card">
                    <i class="fas fa-calendar-check"></i>
                    <h3>Online Booking</h3>
                    <p>Schedule appointments quickly from your phone.</p>
                    <a href="appointment.php">Book Now →</a>
                </div>
                <div class="feature-card">
                    <i class="fas fa-heartbeat"></i>
                    <h3>Patient Portal</h3>
                    <p>Access your medical records and test results.</p>
                    <a href="patient-dashboard.php">Login →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT PREVIEW -->
    <section class="about-preview">
        <div class="container">
            <div class="about-preview-text">
                <h2>Welcome to iCare Hospital <?php echo $hospital_name; ?></h2>
                <p>For over three decades, iCare Hospital <?php echo $hospital_name; ?> has been a beacon of health and healing. Our state-of-the-art facility combines cutting-edge technology with compassionate, patient-centered care.</p>
                <ul>
                    <li><i class="fas fa-check-circle"></i> 30+ Years of Excellence</li>
                    <li><i class="fas fa-check-circle"></i> 200+ Expert Doctors</li>
                    <li><i class="fas fa-check-circle"></i> 50+ Medical Specialties</li>
                    <li><i class="fas fa-check-circle"></i> 10,000+ Happy Patients</li>
                </ul>
                <a href="about.php" class="btn-primary">Learn More About Us</a>
            </div>
        </div>
    </section>

    <!-- SERVICES PREVIEW -->
    <section class="services-preview">
        <div class="container">
            <div class="section-header">
                <h2>Our Specialties</h2>
                <p>We offer comprehensive medical care across all major specialties</p>
            </div>
            <div class="service-grid">
                <a href="services.php" class="service-item">
                    <i class="fas fa-heart"></i>
                    <h4>Cardiology</h4>
                    <p>Heart care and vascular health</p>
                </a>
                <a href="services.php" class="service-item">
                    <i class="fas fa-brain"></i>
                    <h4>Neurology</h4>
                    <p>Brain and nervous system</p>
                </a>
                <a href="services.php" class="service-item">
                    <i class="fas fa-bone"></i>
                    <h4>Orthopedics</h4>
                    <p>Bone and joint care</p>
                </a>
                <a href="services.php" class="service-item">
                    <i class="fas fa-child"></i>
                    <h4>Pediatrics</h4>
                    <p>Child and adolescent care</p>
                </a>
                <a href="services.php" class="service-item">
                    <i class="fas fa-microscope"></i>
                    <h4>Oncology</h4>
                    <p>Cancer treatment</p>
                </a>
                <a href="emergency.php" class="service-item">
                    <i class="fas fa-ambulance"></i>
                    <h4>Emergency</h4>
                    <p>24/7 urgent care</p>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Need Medical Help?</h2>
                <p>Book an appointment online or visit our 24/7 emergency department.</p>
                <div class="cta-buttons">
                    <a href="appointment.php" class="btn-primary">Book Appointment</a>
                    <a href="emergency.php" class="btn-emergency">Emergency Care</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>🏥 iCare Hospital <?php echo $hospital_name; ?></h3>
                    <p><?php echo $hospital_address; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo $hospital_phone; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo $hospital_email; ?></p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="services.php">Our Services</a></li>
                        <li><a href="doctors.php">Find a Doctor</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Patient</h4>
                    <ul>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="signup.php">Sign Up</a></li>
                        <li><a href="appointment.php">Book Appointment</a></li>
                        <li><a href="patient-dashboard.php">Patient Portal</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Other Locations</h4>
                    <ul>
                        <!-- ALL HOSPITALS LINK -->
                        <li><a href="../../index.php" style="color: #00b4d8; font-weight: 600;"><i class="fas fa-globe"></i> 🌍 All Hospitals</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> iCare Hospital <?php echo $hospital_name; ?>. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="terms.php">Terms of Service</a>
                    <a href="../../index.php" style="color: #00b4d8;">← Back to All Hospitals</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
