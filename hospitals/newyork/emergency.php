<?php
$page_title = 'Emergency Care - iCare Hospital';
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Emergency Care - iCare Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="style.css"><link rel="stylesheet" href="css/style.css" /> <style>
        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background: #f8f9fa;
            line-height: 1.6;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== HEADER (simulated for demo) ===== */
        .site-header {
            background: #fff;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .site-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .site-logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #c0392b;
            text-decoration: none;
        }
        .site-logo i {
            color: #c0392b;
        }
        .nav-links {
            display: flex;
            gap: 25px;
            list-style: none;
        }
        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }
        .nav-links a:hover {
            color: #c0392b;
        }
        .nav-links a.active {
            color: #c0392b;
            font-weight: 600;
        }

        /* ===== EMERGENCY HEADER ===== */
        .page-header {
            background: linear-gradient(135deg, #c0392b, #e74c3c);
            color: #fff;
            padding: 80px 0 60px;
            text-align: center;
        }
        .page-header h1 {
            font-size: 3.5rem;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        .page-header p {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        .btn-emergency {
            display: inline-block;
            background: #fff;
            color: #c0392b;
            padding: 18px 45px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        .btn-emergency:hover {
            background: #ffeaa7;
            transform: scale(1.05);
            box-shadow: 0 6px 30px rgba(0, 0, 0, 0.3);
        }
        .btn-emergency i {
            margin-right: 12px;
        }

        /* ===== EMERGENCY CONTENT ===== */
        .emergency-content {
            padding: 60px 0 80px;
        }
        .emergency-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
        }

        /* --- Left Column --- */
        .emergency-info h2 {
            font-size: 2rem;
            color: #c0392b;
            margin-bottom: 20px;
            border-left: 5px solid #c0392b;
            padding-left: 15px;
        }
        .emergency-info>p {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: #555;
        }
        .emergency-info ul {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .emergency-info ul li {
            background: #fff;
            padding: 14px 18px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            transition: transform 0.2s;
        }
        .emergency-info ul li:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .emergency-info ul li i {
            color: #e74c3c;
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .emergency-tips {
            background: #fff;
            padding: 30px 35px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border-left: 5px solid #c0392b;
            margin-top: 10px;
        }
        .emergency-tips h3 {
            font-size: 1.4rem;
            color: #c0392b;
            margin-bottom: 15px;
        }
        .emergency-tips ul {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .emergency-tips ul li {
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #555;
        }
        .emergency-tips ul li::before {
            content: "✓";
            color: #27ae60;
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* --- Right Column (Sidebar) --- */
        .emergency-sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .emergency-card {
            background: #fff;
            padding: 25px 28px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border-top: 4px solid #c0392b;
            transition: transform 0.2s;
        }
        .emergency-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 30px rgba(0, 0, 0, 0.1);
        }
        .emergency-card h3 {
            font-size: 1.2rem;
            color: #c0392b;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .emergency-card p {
            color: #555;
            margin-bottom: 6px;
        }
        .emergency-card ul {
            list-style: none;
            padding: 0;
        }
        .emergency-card ul li {
            padding: 6px 0;
            color: #555;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .emergency-card ul li::before {
            content: "•";
            color: #c0392b;
            font-weight: 700;
            font-size: 1.5rem;
        }

        /* ===== FOOTER (simulated) ===== */
        .site-footer {
            background: #1a1a2e;
            color: #ddd;
            padding: 40px 0 20px;
            margin-top: 20px;
        }
        .site-footer .container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
        }
        .site-footer .footer-col h4 {
            color: #fff;
            margin-bottom: 15px;
        }
        .site-footer .footer-col ul {
            list-style: none;
        }
        .site-footer .footer-col ul li {
            padding: 5px 0;
        }
        .site-footer .footer-col ul li a {
            color: #ddd;
            text-decoration: none;
        }
        .site-footer .footer-col ul li a:hover {
            color: #e74c3c;
        }
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #333;
            margin-top: 20px;
            width: 100%;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .emergency-grid {
                grid-template-columns: 1fr;
            }
            .emergency-info ul {
                grid-template-columns: 1fr;
            }
            .emergency-tips ul {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.2rem;
            }
            .btn-emergency {
                font-size: 1rem;
                padding: 14px 30px;
            }
            .site-header .container {
                flex-direction: column;
                text-align: center;
            }
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }
            .emergency-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- ===== EMERGENCY HEADER ===== -->
    <section class="page-header emergency-header">
        <div class="container">
            <h1>🚨 Emergency Care</h1>
            <p>24/7 Immediate Attention When You Need It Most</p>
            <a href="tel:0734214359" class="btn-emergency btn-large">
                <i class="fas fa-phone"></i> Call Emergency: 0734214359
            </a>
        </div>
    </section>

    <!-- ===== EMERGENCY CONTENT ===== -->
    <section class="emergency-content">
        <div class="container">
            <div class="emergency-grid">
                <!-- Left Column -->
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

                <!-- Right Column (Sidebar) -->
                <div class="emergency-sidebar">
                    <div class="emergency-card">
                        <h3><i class="fas fa-map-marker-alt" style="color:#c0392b;"></i> Location</h3>
                        <p>123 Main St, Mombasa, Kenya</p>
                        <p><strong>Entrance:</strong> East Wing, Ground Floor</p>
                    </div>

                    <div class="emergency-card">
                        <h3><i class="fas fa-clock" style="color:#c0392b;"></i> Hours</h3>
                        <p><strong>Open:</strong> 24/7, 365 days</p>
                        <p>No appointment needed</p>
                    </div>

                    <div class="emergency-card">
                        <h3><i class="fas fa-car" style="color:#c0392b;"></i> Parking</h3>
                        <p>Free parking available</p>
                        <p>Valet service: 7AM – 11PM</p>
                    </div>

                    <div class="emergency-card">
                        <h3><i class="fas fa-stethoscope" style="color:#c0392b;"></i> Services</h3>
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

    <!-- ===== FOOTER (simulated) ===== -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-col">
                <h4><i class="fas fa-hospital"></i> iCare Hospital</h4>
                <p>Your health, our priority.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Emergency</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <p><i class="fas fa-phone"></i> (555) 999-9999</p>
                <p><i class="fas fa-envelope"></i> emergency@icare.com</p>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 iCare Hospital. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>