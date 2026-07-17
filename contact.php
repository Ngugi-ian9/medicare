<?php
session_start();
$page_title = 'Contact Us - iCare Hospital';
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
        .contact-section { padding: 60px 0; }
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        .contact-info { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .contact-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .contact-card i { font-size: 2rem; color: #0077b6; margin-bottom: 10px; }
        .contact-card h3 { color: #1a1a2e; margin-bottom: 10px; }
        .contact-card p { color: #555; margin: 5px 0; }
        .contact-card a { color: #0077b6; font-weight: 500; text-decoration: none; }
        .contact-card a:hover { text-decoration: underline; }
        .contact-form { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .contact-form h2 { color: #1a1a2e; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #1a1a2e; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #0077b6; outline: none; }
        .btn-primary { display: inline-block; background: #0077b6; color: #fff; padding: 14px 35px; border-radius: 30px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; transition: background 0.3s; width: 100%; font-size: 1.1rem; }
        .btn-primary:hover { background: #005f8a; }
        .footer { background: #1a1a2e; color: #ddd; padding: 50px 0 20px; }
        .footer .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; margin-bottom: 30px; }
        .footer h3, .footer h4 { color: #fff; margin-bottom: 15px; }
        .footer ul { list-style: none; }
        .footer ul li { padding: 5px 0; }
        .footer ul li a { color: #ddd; text-decoration: none; }
        .footer ul li a:hover { color: #00b4d8; }
        .footer-bottom { text-align: center; padding-top: 20px; border-top: 1px solid #333; }
        .map-container { margin-top: 40px; border-radius: 12px; overflow: hidden; }
        .map-container iframe { width: 100%; height: 350px; border: 0; }
        @media (max-width: 768px) {
            .mobile-menu-toggle { display: block; }
            .main-nav { display: none; width: 100%; }
            .main-nav.open { display: block; }
            .main-nav ul { flex-direction: column; padding: 20px 0; gap: 10px; }
            .contact-grid { grid-template-columns: 1fr; }
            .contact-info { grid-template-columns: 1fr; }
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
                    <li><a href="contact.php" class="active">Contact</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-toggle" onclick="this.nextElementSibling.classList.toggle('open')"><i class="fas fa-bars"></i></div>
        </div>
    </header>

    <section class="page-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p>We're here to help. Reach out to us anytime.</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>Address</h3>
                        <p>123 Health Lane</p>
                        <p>Wellness City</p>
                        <a href="https://maps.google.com" target="_blank">Get Directions →</a>
                    </div>
                    <div class="contact-card">
                        <i class="fas fa-phone"></i>
                        <h3>Phone</h3>
                        <p><strong>General:</strong> (555) 123-4567</p>
                        <p><strong>Emergency:</strong> (555) 999-9999</p>
                    </div>
                    <div class="contact-card">
                        <i class="fas fa-envelope"></i>
                        <h3>Email</h3>
                        <p><strong>General:</strong> info@medicare.com</p>
                        <p><strong>Appointments:</strong> appointments@medicare.com</p>
                    </div>
                    <div class="contact-card">
                        <i class="fas fa-clock"></i>
                        <h3>Hours</h3>
                        <p><strong>Mon-Fri:</strong> 8:00 AM – 8:00 PM</p>
                        <p><strong>Emergency:</strong> 24/7</p>
                    </div>
                </div>
                <div class="contact-form">
                    <h2>Send Us a Message</h2>
                    <form id="contactForm">
                        <div class="form-group">
                            <label>Your Name *</label>
                            <input type="text" required />
                        </div>
                        <div class="form-group">
                            <label>Your Email *</label>
                            <input type="email" required />
                        </div>
                        <div class="form-group">
                            <label>Subject *</label>
                            <select required>
                                <option value="">Select Subject</option>
                                <option value="appointment">Appointment Inquiry</option>
                                <option value="billing">Billing Question</option>
                                <option value="feedback">Feedback</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Message *</label>
                            <textarea rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.1!2d-74.006!3d40.7128!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQyJzQ2LjAiTiA3NMKwMDMnMjEuNiJX!5e0!3m2!1sen!2sus!4v1234567890" allowfullscreen="" loading="lazy"></iframe>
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
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('✅ Message sent! We will respond within 24 hours.');
            this.reset();
        });
    </script>
</body>
</html>
