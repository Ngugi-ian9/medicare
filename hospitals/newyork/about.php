<?php
session_start();
$page_title = 'About Us - iCare Hospital';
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
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; }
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
        .about-content { padding: 60px 0; }
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 50px; }
        .about-grid h2 { color: #0077b6; margin-bottom: 15px; }
        .about-grid p { line-height: 1.8; color: #555; }
        .about-grid ul { list-style: none; padding: 0; }
        .about-grid ul li { padding: 8px 0; border-bottom: 1px solid #f0f0f0; }
        .about-grid ul li:last-child { border-bottom: none; }
        .about-grid ul li strong { color: #1a1a2e; }
        .about-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; text-align: center; padding: 30px 0; border-top: 1px solid #e0e0e0; }
        .about-stats .stat-item .number { font-size: 2.5rem; font-weight: 700; color: #0077b6; display: block; }
        .about-stats .stat-item .label { color: #666; }
        .footer { background: #1a1a2e; color: #ddd; padding: 50px 0 20px; }
        .footer .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; margin-bottom: 30px; }
        .footer h3, .footer h4 { color: #fff; margin-bottom: 15px; }
        .footer ul { list-style: none; }
        .footer ul li { padding: 5px 0; }
        .footer ul li a { color: #ddd; text-decoration: none; }
        .footer ul li a:hover { color: #00b4d8; }
        .footer-bottom { text-align: center; padding-top: 20px; border-top: 1px solid #333; }
        .btn-primary { display: inline-block; background: #0077b6; color: #fff; padding: 12px 28px; border-radius: 30px; text-decoration: none; font-weight: 600; transition: background 0.3s; }
        .btn-primary:hover { background: #005f8a; }
        .btn-secondary { display: inline-block; background: transparent; color: #0077b6; padding: 12px 28px; border-radius: 30px; border: 2px solid #0077b6; text-decoration: none; font-weight: 600; transition: all 0.3s; }
        .btn-secondary:hover { background: #0077b6; color: #fff; }
        @media (max-width: 768px) {
            .mobile-menu-toggle { display: block; }
            .main-nav { display: none; width: 100%; }
            .main-nav.open { display: block; }
            .main-nav ul { flex-direction: column; padding: 20px 0; gap: 10px; }
            .about-grid { grid-template-columns: 1fr; }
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
                    <li><a href="about.php" class="active">About</a></li>
                    <li><a href="services.php">Services</a></li>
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
            <h1>About iCare Hospital</h1>
            <p>Over 30 Years of Compassionate Care</p>
        </div>
    </section>

    <section class="about-content">
        <div class="container">
            <div class="about-grid">
                <div>
                    <h2>Our Mission</h2>
                    <p>To provide compassionate, high-quality healthcare to every patient who walks through our doors. We treat each person with dignity, respect, and personalized attention.</p>
                </div>
                <div>
                    <h2>Our Vision</h2>
                    <p>To be the most trusted healthcare provider in the region, recognized for excellence in patient care, medical innovation, and community service.</p>
                </div>
            </div>
            <div class="about-grid">
                <div>
                    <h2>Our Values</h2>
                    <ul>
                        <li><strong>Compassion:</strong> Treating every patient with kindness and empathy</li>
                        <li><strong>Excellence:</strong> Pursuing the highest standards of medical care</li>
                        <li><strong>Integrity:</strong> Being honest and transparent in everything we do</li>
                        <li><strong>Innovation:</strong> Embracing cutting-edge technology and treatments</li>
                    </ul>
                </div>
                <div>
                    <h2>Our History</h2>
                    <p>Founded in 1995, iCare Hospital started as a small community clinic. Today, we've grown into a world-class medical facility serving thousands of patients each year.</p>
                </div>
            </div>
            <div class="about-stats">
                <div class="stat-item"><span class="number">30+</span><span class="label">Years of Excellence</span></div>
                <div class="stat-item"><span class="number">200+</span><span class="label">Expert Doctors</span></div>
                <div class="stat-item"><span class="number">50+</span><span class="label">Medical Specialties</span></div>
                <div class="stat-item"><span class="number">10,000+</span><span class="label">Patients Served</span></div>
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
