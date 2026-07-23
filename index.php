<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MediCare Global - World-Class Healthcare Network</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; background: #f8f9fa; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        /* Top Bar */
        .top-bar {
            background: #1a1a2e;
            color: #fff;
            padding: 10px 0;
            font-size: 0.9rem;
        }
        .top-bar .container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .top-bar a { color: #fff; text-decoration: none; margin-left: 15px; }
        .top-bar a:hover { color: #00b4d8; }
        .btn-top-appointment { background: #0077b6; padding: 6px 18px; border-radius: 20px; font-weight: 600; }
        .btn-top-appointment:hover { background: #00b4d8; color: #fff !important; }
        
        /* Header */
        .main-header {
            background: #fff;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .main-header .container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .logo { font-size: 1.8rem; font-weight: 700; color: #0077b6; }
        .logo a { text-decoration: none; color: #0077b6; }
        .nav-links { display: flex; gap: 25px; list-style: none; }
        .nav-links a { text-decoration: none; color: #333; font-weight: 500; }
        .nav-links a:hover { color: #0077b6; }
        .nav-links a.active { color: #0077b6; font-weight: 600; }
        
        /* Hero */
        .hero {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: #fff;
            padding: 100px 0;
            text-align: center;
        }
        .hero h1 { font-size: 3.5rem; margin-bottom: 20px; }
        .hero p { font-size: 1.2rem; opacity: 0.85; max-width: 700px; margin: 0 auto 30px; }
        .btn-primary {
            display: inline-block;
            background: #0077b6;
            color: #fff;
            padding: 14px 35px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn-primary:hover { background: #005f8a; }
        .btn-secondary {
            display: inline-block;
            background: transparent;
            color: #fff;
            padding: 14px 35px;
            border-radius: 30px;
            border: 2px solid #fff;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-secondary:hover { background: #fff; color: #1a1a2e; }
        
        /* Section Title */
        .section-title { text-align: center; font-size: 2.5rem; margin: 50px 0 10px; color: #1a1a2e; }
        .section-subtitle { text-align: center; color: #666; margin-bottom: 40px; font-size: 1.1rem; }
        
        /* Hospital Grid - 3 Themes */
        .hospital-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            padding: 20px 0 60px;
        }
        .hospital-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            color: #333;
            display: block;
        }
        .hospital-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 40px rgba(0,0,0,0.2);
        }
        .hospital-card-header {
            padding: 30px;
            color: #fff;
            text-align: center;
        }
        .hospital-card-header .icon { 
            display: block; 
            margin-bottom: 10px; 
        }
        .hospital-card-header .icon img {
            height: 60px;
            width: auto;
            filter: brightness(0) invert(1);
        }
        .hospital-card-header h2 { font-size: 1.6rem; }
        .hospital-card-header p { opacity: 0.85; }
        .hospital-card-body { padding: 25px; }
        .hospital-card-body p { margin: 8px 0; display: flex; align-items: center; gap: 10px; color: #555; }
        .hospital-card-body .badges { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 15px; }
        .hospital-card-body .badges span {
            background: #f0f0f0;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        .visit-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 25px;
            background: #0077b6;
            color: #fff;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background 0.3s;
        }
        .visit-btn:hover { background: #005f8a; }
        
        /* Theme Colors */
        .theme-ny { background: #0077b6; }
        .theme-london { background: #c0392b; }
        .theme-tokyo { background: #27ae60; }
        
        /* Footer */
        footer {
            background: #1a1a2e;
            color: #ddd;
            padding: 40px 0 20px;
            margin-top: 40px;
        }
        .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; }
        .footer-col h3, .footer-col h4 { color: #fff; margin-bottom: 15px; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { padding: 5px 0; }
        .footer-col ul li a { color: #ddd; text-decoration: none; }
        .footer-col ul li a:hover { color: #00b4d8; }
        .footer-bottom { text-align: center; padding-top: 20px; border-top: 1px solid #333; margin-top: 20px; }
        
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.2rem; }
            .main-header .container { flex-wrap: wrap; gap: 15px; }
            .nav-links { flex-wrap: wrap; gap: 10px; }
            .hospital-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<div class="top-bar">
    <div class="container">
        <div>
            <span><i class="fas fa-phone"></i> Global: 0713632107</span>
            <span style="margin-left: 20px;"><i class="fas fa-envelope"></i> global@medicare.com</span>
        </div>
        
    </div>
</div>

<!-- ===== HEADER ===== -->
<header class="main-header">
    <div class="container">
        <div class="logo"><a href="index.php">🏥 MediCare Global</a></div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="#hospitals">Our Hospitals</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
          
        </ul>
    </div>
</header>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="container">
        <h1>🌍 World-Class Healthcare</h1>
        <p>Select your location and get access to premium medical care from our network of hospitals worldwide.</p>
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="#hospitals" class="btn-primary">Find a Hospital</a>
            <a href="about.php" class="btn-secondary">Learn More</a>
        </div>
    </div>
</section>

<!-- ===== HOSPITAL GRID - 3 THEMES ===== -->
<section id="hospitals" class="container">
    <h2 class="section-title">🏥 Our Hospitals</h2>
    <p class="section-subtitle">Choose a hospital to access services, book appointments, and manage your health</p>
    
    <div class="hospital-grid">
        <!-- New York Hospital - Blue Theme -->
        <a href="hospitals/newyork/" class="hospital-card">
            <div class="hospital-card-header theme-ny">
                <span class="icon">
                    <!-- "WE CARE HOSPITAL" logo from newyork/images/logo.png -->
                    <img src="newyork/images/logo.png" alt="We Care Hospital" style="height:50px;" />
                </span>
                <h2>MediCare Mombasa</h2>
                <p>Mombasa, Kenya</p>
            </div>
            <div class="hospital-card-body">
                <p><i class="fas fa-phone"></i> 0713456780</p>
                <p><i class="fas fa-envelope"></i> mombasa@medicare.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 1-1 Mombasa, Kenya</p>
                <div class="badges">
                    <span>🏥 50+ Doctors</span>
                    <span>🚨 24/7 Emergency</span>
                    <span>❤️ Cardiology Center</span>
                </div>
                <div style="text-align: center; margin-top: 15px;">
                    <span class="visit-btn">Visit Hospital →</span>
                </div>
            </div>
        </a>
        
        <!-- London Hospital - Red Theme -->
        <a href="hospitals/london/" class="hospital-card">
            <div class="hospital-card-header theme-london">
                <span class="icon">
                    <!-- "WE CARE HOSPITAL" logo from newyork/images/logo.png -->
                    <img src="newyork/images/logo.png" alt="We Care Hospital" style="height:50px;" />
                </span>
                <h2>MediCare Nairobi</h2>
                <p>Nairobi, Kenya</p>
            </div>
            <div class="hospital-card-body">
                <p><i class="fas fa-phone"></i>0782344670</p>
                <p><i class="fas fa-envelope"></i> nairobi@medicare.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 1-1 Nairobi, Kenya</p>
                <div class="badges">
                    <span>🏥 40+ Doctors</span>
                    <span>🚨 24/7 Emergency</span>
                    <span>🧠 Neurology Center</span>
                </div>
                <div style="text-align: center; margin-top: 15px;">
                    <span class="visit-btn">Visit Hospital →</span>
                </div>
            </div>
        </a>
        
        <!-- Tokyo Hospital - Green Theme -->
        <a href="hospitals/tokyo/" class="hospital-card">
            <div class="hospital-card-header theme-tokyo">
                  <span class="icon">
                    <!-- "WE CARE HOSPITAL" logo from newyork/images/logo.png -->
                    <img src="newyork/images/logo.png" alt="We Care Hospital" style="height:50px;" />
                </span>
                <h2>MediCare Eldoret</h2>
                <p>Eldoret, Kenya</p>
            </div>
            <div class="hospital-card-body">
                <p><i class="fas fa-phone"></i>0786435670</p>
                <p><i class="fas fa-envelope"></i> eldoret@medicare.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 1-1 Eldoret, Kenya</p>
                <div class="badges">
                    <span>🏥 35+ Doctors</span>
                    <span>🚨 24/7 Emergency</span>
                    <span>🔬 Advanced Imaging</span>
                </div>
                <div style="text-align: center; margin-top: 15px;">
                    <span class="visit-btn">Visit Hospital →</span>
                </div>
            </div>
        </a>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>🏥 MediCare Global</h3>
                <p>World-class healthcare across multiple locations. Your health is our priority.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    
                </ul>
            </div>
            <div class="footer-col">
                <h4>Our Locations</h4>
                <ul>
                    <li><a href="hospitals/newyork/">Mombasa</a></li>
                    <li><a href="hospitals/london/">Nairobi</a></li>
                    <li><a href="hospitals/tokyo/">Eldoret</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <p><i class="fas fa-phone"></i> 0745367890</p>
                <p><i class="fas fa-envelope"></i> global@medicare.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> MediCare Global. All rights reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>