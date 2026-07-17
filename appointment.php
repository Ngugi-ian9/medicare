<?php
session_start();
$page_title = 'Book Appointment - iCare Hospital';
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
        .appointment-section { padding: 60px 0; }
        .appointment-form-wrapper { max-width: 800px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .appointment-form-wrapper h2 { text-align: center; color: #1a1a2e; margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #1a1a2e; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #0077b6; outline: none; }
        .btn-primary { display: inline-block; background: #0077b6; color: #fff; padding: 14px 35px; border-radius: 30px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; transition: background 0.3s; width: 100%; font-size: 1.1rem; }
        .btn-primary:hover { background: #005f8a; }
        .appointment-info { margin-top: 20px; padding: 20px; background: #f8f9fa; border-radius: 8px; text-align: center; }
        .appointment-info p { margin: 5px 0; color: #555; }
        .footer { background: #1a1a2e; color: #ddd; padding: 50px 0 20px; }
        .footer .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; margin-bottom: 30px; }
        .footer h3, .footer h4 { color: #fff; margin-bottom: 15px; }
        .footer ul { list-style: none; }
        .footer ul li { padding: 5px 0; }
        .footer ul li a { color: #ddd; text-decoration: none; }
        .footer ul li a:hover { color: #00b4d8; }
        .footer-bottom { text-align: center; padding-top: 20px; border-top: 1px solid #333; }
        .checkbox-group { display: flex; align-items: center; gap: 10px; margin: 15px 0; }
        .checkbox-group input { width: auto; }
        .checkbox-group label { font-weight: 400; font-size: 0.95rem; }
        @media (max-width: 768px) {
            .mobile-menu-toggle { display: block; }
            .main-nav { display: none; width: 100%; }
            .main-nav.open { display: block; }
            .main-nav ul { flex-direction: column; padding: 20px 0; gap: 10px; }
            .form-row { grid-template-columns: 1fr; }
            .page-header h1 { font-size: 2rem; }
            .appointment-form-wrapper { padding: 20px; }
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
                    <li><a href="appointment.php" class="active">Book Appointment</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-toggle" onclick="this.nextElementSibling.classList.toggle('open')"><i class="fas fa-bars"></i></div>
        </div>
    </header>

    <section class="page-header">
        <div class="container">
            <h1>Book an Appointment</h1>
            <p>Schedule your visit online in just a few clicks</p>
        </div>
    </section>

    <section class="appointment-section">
        <div class="container">
            <div class="appointment-form-wrapper">
                <h2>📋 Schedule Your Visit</h2>
                <form id="appointmentForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" placeholder="Enter your full name" required />
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" placeholder="you@example.com" required />
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" placeholder="(555) 123-4567" required />
                        </div>
                        <div class="form-group">
                            <label>Department *</label>
                            <select required>
                                <option value="">Select Department</option>
                                <option value="cardiology">❤️ Cardiology</option>
                                <option value="neurology">🧠 Neurology</option>
                                <option value="orthopedics">🦴 Orthopedics</option>
                                <option value="pediatrics">👶 Pediatrics</option>
                                <option value="oncology">🔬 Oncology</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Preferred Doctor</label>
                            <select>
                                <option value="">Any Available Doctor</option>
                                <option value="smith">Dr. Sarah Smith</option>
                                <option value="johnson">Dr. Michael Johnson</option>
                                <option value="chen">Dr. Emily Chen</option>
                                <option value="patel">Dr. David Patel</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Preferred Date *</label>
                            <input type="date" required />
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Preferred Time</label>
                            <select>
                                <option value="">Select Time</option>
                                <option value="9am">9:00 AM</option>
                                <option value="10am">10:00 AM</option>
                                <option value="11am">11:00 AM</option>
                                <option value="2pm">2:00 PM</option>
                                <option value="3pm">3:00 PM</option>
                                <option value="4pm">4:00 PM</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Additional Notes</label>
                            <textarea rows="4" placeholder="Any special requests or symptoms..."></textarea>
                        </div>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" id="terms" required />
                        <label for="terms">I agree to the Terms of Service and Privacy Policy</label>
                    </div>
                    <button type="submit" class="btn-primary">✅ Book Appointment</button>
                </form>
                <div class="appointment-info">
                    <p><i class="fas fa-phone"></i> Or call us: <strong>(555) 123-4567</strong></p>
                    <p><i class="fas fa-clock"></i> Monday–Friday: 8AM – 8PM | Saturday: 9AM – 5PM</p>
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
    <script>
        document.getElementById('appointmentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('✅ Appointment request submitted! We will contact you within 24 hours.');
            this.reset();
        });
    </script>
</body>
</html>
