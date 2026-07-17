<?php
session_start();
$page_title = 'Emergency Care - iCare Hospital';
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
        .page-header { background: linear-gradient(135deg, #8b0000, #dc3545); color: #fff; padding: 60px 0; text-align: center; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .page-header p { font-size: 1.2rem; opacity: 0.8; }
        .page-header .btn-emergency { display: inline-block; background: #fff; color: #dc3545; padding: 14px 35px; border-radius: 30px; text-decoration: none; font-weight: 700; font-size: 1.2rem; transition: all 0.3s; margin-top: 15px; }
        .page-header .btn-emergency:hover { background: #f0f0f0; transform: scale(1.05); }
        .page-header .btn-emergency i { margin-right: 10px; }
        .emergency-content { padding: 60px 0; }
        .emergency-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 40px; }
        .emergency-info h2 { color: #1a1a2e; margin-bottom: 20px; }
        .emergency-info ul { list-style: none; margin-bottom: 30px; }
        .emergency-info ul li { padding: 10px 0; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #f0f0f0; }
        .emergency-info ul li i { color: #dc3545; font-size: 1.2rem; width: 25px; }
        .emergency-tips { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .emergency-tips h3 { color: #1a1a2e; margin-bottom: 15px; }
        .emergency-tips ul li { border-bottom: none; padding: 5px 0; }
        .emergency-sidebar { display: flex; flex-direction: column; gap: 20px; }
        .emergency-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .emergency-card h3 { color: #1a1a2e; margin-bottom: 10px; }
        .emergency-card ul { list-style: none; margin-top: 10px; }
        .emergency-card ul li { padding: 5px 0; color: #555; }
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
            .emergency-grid { grid-template-columns: 1fr; }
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
            <h1>🚨 Emergency Care</h1>
            <p>24/7 Immediate Attention When You Need It Most</p>
            <a href="tel:5559999999" class="btn-emergency"><i class="fas fa-phone"></i> Call Emergency: (555) 999-9999</a>
        </div>
    </section>

    <section class="emergency-content">
        <div class="container">
            <div class="emergency-grid">
                <div class="emergency-info">
                    <h2>When to Visit the ER</h2>
                    <p>Call 911 or visit our emergency department immediately if you experience:</p>
                    <ul>
                        <li><i class="fas fa-exclamation-triangle"></i> Chest pain or difficulty breathing</li>
                        <li><i class="fas fa-exclamation-triangle"></i> Severe bleeding or head injury</li>
                        <li><i class="fas fa-exclamation-triangle"></i> Sudden weakness or numbness</li>
                        <li><i class="fas fa-exclamation-triangle"></i> Severe allergic reactions</li>
                        <li><i class="fas fa-exclamation-triangle"></i> Burns or fractures</li>
                        <li><i class="fas fa-exclamation-triangle"></i> Loss of consciousness</li>
                    </ul>
                    <div class="emergency-tips">
                        <h3>What to Bring</h3>
                        <ul>
                            <li>ID and insurance card</li>
                            <li>List of medications</li>
                            <li>Emergency contacts</li>
                            <li>Medical history summary</li>
                        </ul>
                    </div>
                </div>
                <div class="emergency-sidebar">
                    <div class="emergency-card">
                        <h3>📍 Location</h3>
                        <p>123 Health Lane, Wellness City</p>
                        <p><strong>Entrance:</strong> East Wing, Ground Floor</p>
                    </div>
                    <div class="emergency-card">
                        <h3>⏰ Hours</h3>
                        <p><strong>Open:</strong> 24/7, 365 days</p>
                        <p>No appointment needed</p>
                    </div>
                    <div class="emergency-card">
                        <h3>🚗 Parking</h3>
                        <p>Free parking available</p>
                        <p>Valet service: 7AM – 11PM</p>
                    </div>
                    <div class="emergency-card">
                        <h3>🏥 Services</h3>
                        <ul>
                            <li>Trauma care</li>
                            <li>Stroke center</li>
                            <li>Cardiac emergency</li>
                            <li>Pediatric emergency</li>
                        </ul>
                    </div>
                </div>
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
