<?php
session_start();
$page_title = 'Our Services - iCare Hospital';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; background: #f8f9fa; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .top-bar { background: #1a1a2e; color: #fff; padding: 8px 0; font-size: 0.9rem; }
        .top-bar .container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .top-bar a { color: #fff; text-decoration: none; margin-left: 15px; }
        .top-bar a:hover { color: #00b4d8; }
        .btn-top-appointment { background: #0077b6; padding: 6px 18px; border-radius: 20px; font-weight: 600; }
        .btn-top-appointment:hover { background: #00b4d8; color: #fff !important; }
        .main-header { background: #fff; padding: 15px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
        .main-header .container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .logo a { font-size: 1.5rem; font-weight: 700; color: #0077b6; text-decoration: none; }
        .main-nav ul { list-style: none; display: flex; gap: 25px; align-items: center; }
        .main-nav ul li a { color: #333; font-weight: 500; text-decoration: none; padding: 5px 0; border-bottom: 2px solid transparent; }
        .main-nav ul li a:hover, .main-nav ul li a.active { color: #0077b6; border-bottom-color: #0077b6; }
        .mobile-menu-toggle { display: none; font-size: 1.5rem; cursor: pointer; color: #0077b6; }
        .page-header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: #fff; padding: 60px 0; text-align: center; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .page-header p { font-size: 1.2rem; opacity: 0.8; }
        .services-full { padding: 60px 0; }
        .service-grid-full { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
        .service-card { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; border: 1px solid #eee; transition: all 0.3s; }
        .service-card:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.12); transform: translateY(-3px); }
        .service-card i { font-size: 3rem; color: #0077b6; margin-bottom: 15px; }
        .service-card h3 { color: #1a1a2e; margin-bottom: 10px; }
        .service-card p { color: #666; margin-bottom: 20px; }
        .service-card .btn { display: inline-block; padding: 8px 20px; border-radius: 25px; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-emergency { background: #dc3545; color: #fff; }
        .btn-emergency:hover { background: #b02a37; }
        .emergency-card { background: #fff5f5; border-color: #dc3545; }
        .emergency-card i { color: #dc3545; }
        .footer { background: #1a1a2e; color: #ddd; padding: 50px 0 20px; }
        .footer .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; margin-bottom: 30px; }
        .footer h3, .footer h4 { color: #fff; margin-bottom: 15px; }
        .footer ul { list-style: none; }
        .footer ul li { padding: 5px 0; }
        .footer ul li a { color: #ddd; text-decoration: none; }
        .footer ul li a:hover { color: #00b4d8; }
        .footer-bottom { text-align: center; padding-top: 20px; border-top: 1px solid #333; }
        @media (max-width: 768px) {
            .mobile-menu-toggle { display: block; }
            .main-nav { display: none; width: 100%; }
            .main-nav.open { display: block; }
            .main-nav ul { flex-direction: column; padding: 20px 0; gap: 10px; }
            .page-header h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <div class="container">
            <div><span><i class="fas fa-phone"></i> (555) 123-4567</span><span style="margin-left:20px;"><i class="fas fa-envelope"></i> info@medicare.com</span></div>
            <div>
                <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="signup.php"><i class="fas fa-user-plus"></i> Sign Up</a>
                <a href="../../index.php"><i class="fas fa-globe"></i> All Hospitals</a>
                <a href="appointment.php" class="btn-top-appointment">Book Now</a>
            </div>
        </div>
    </div>
    <header class="main-header">
        <div class="container">
            <div class="logo"><a href="index.php">🏥 iCare Hospital</a></div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="services.php" class="active">Services</a></li>
                    <li><a href="doctors.php">Doctors</a></li>
                    <li><a href="appointment.php">Book Appointment</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-toggle" onclick="this.nextElementSibling.classList.toggle('open')"><i class="fas fa-bars"></i></div>
        </div>
    </header>

    <section class="page-header">
        <div class="container">
            <h1>Our Services</h1>
            <p>Comprehensive medical care across all major specialties</p>
        </div>
    </section>

    <section class="services-full">
        <div class="container">
            <div class="service-grid-full">
                <div class="service-card"><i class="fas fa-heart"></i><h3>Cardiology</h3><p>Heart care, vascular health, and cardiac surgery.</p><a href="appointment.php" class="btn btn-primary">Learn More</a></div>
                <div class="service-card"><i class="fas fa-brain"></i><h3>Neurology</h3><p>Brain, spinal cord, and nervous system disorders.</p><a href="appointment.php" class="btn btn-primary">Learn More</a></div>
                <div class="service-card"><i class="fas fa-bone"></i><h3>Orthopedics</h3><p>Bone, joint, and musculoskeletal care.</p><a href="appointment.php" class="btn btn-primary">Learn More</a></div>
                <div class="service-card"><i class="fas fa-child"></i><h3>Pediatrics</h3><p>Child and adolescent medical care.</p><a href="appointment.php" class="btn btn-primary">Learn More</a></div>
                <div class="service-card"><i class="fas fa-microscope"></i><h3>Oncology</h3><p>Cancer prevention, diagnosis, and treatment.</p><a href="appointment.php" class="btn btn-primary">Learn More</a></div>
                <div class="service-card emergency-card"><i class="fas fa-ambulance"></i><h3>Emergency Care</h3><p>24/7 emergency and trauma services.</p><a href="emergency.php" class="btn btn-emergency">Visit ER</a></div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="grid">
                <div><h3>🏥 iCare Hospital</h3><p>123 Health Lane, Wellness City</p><p><i class="fas fa-phone"></i> (555) 123-4567</p><p><i class="fas fa-envelope"></i> info@medicare.com</p></div>
                <div><h4>Quick Links</h4><ul><li><a href="index.php">Home</a></li><li><a href="about.php">About</a></li><li><a href="services.php">Services</a></li><li><a href="contact.php">Contact</a></li></ul></div>
                <div><h4>Patient</h4><ul><li><a href="login.php">Login</a></li><li><a href="signup.php">Sign Up</a></li><li><a href="appointment.php">Book Appointment</a></li></ul></div>
                <div><h4>Other Locations</h4><ul><li><a href="../../index.php">🌍 All Hospitals</a></li></ul></div>
            </div>
            <div class="footer-bottom"><p>&copy; <?php echo date('Y'); ?> iCare Hospital. All rights reserved.</p></div>
        </div>
    </footer>
</body>
</html>
