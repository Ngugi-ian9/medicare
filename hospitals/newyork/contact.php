<?php
session_start();

require_once '../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);

$message = '';
$error = '';
$is_patient = isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'patient';
$is_logged_in = isset($_SESSION['user_id']);

// Handle message sending
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = $_POST['name'] ?? $_SESSION['user_name'] ?? '';
    $email = $_POST['email'] ?? $_SESSION['user_email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $msg = $_POST['message'] ?? '';
    
    if ($name && $email && $subject && $msg) {
        // Save to database
        $stmt = $db->prepare("INSERT INTO messages (name, email, subject, message, status) VALUES (?, ?, ?, ?, 'unread')");
        $stmt->bind_param("ssss", $name, $email, $subject, $msg);
        if ($stmt->execute()) {
            $message = "✅ Message sent successfully! Doctor and Admin will see it.";
        } else {
            $error = "❌ Error sending message.";
        }
    } else {
        $error = "⚠️ Please fill in all fields.";
    }
}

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
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f0f0; }
        .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: #fff; padding: 20px 25px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .header h1 { font-size: 1.5rem; }
        .btn-back { padding: 8px 20px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; }
        .btn-back:hover { background: #5a6268; }
        .content { background: #fff; padding: 30px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .contact-info { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .contact-card { background: #f8f9fa; padding: 20px; border-radius: 8px; }
        .contact-card i { font-size: 2rem; color: #0077b6; margin-bottom: 10px; }
        .contact-card h3 { color: #1a1a2e; margin-bottom: 5px; }
        .contact-card p { color: #555; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #1a1a2e; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        .btn-submit { background: #0077b6; color: #fff; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 1rem; }
        .btn-submit:hover { background: #005f8a; }
        .message { padding: 12px 20px; border-radius: 8px; margin-bottom: 15px; }
        .message-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .message-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .patient-badge { background: #d4edda; color: #155724; padding: 2px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; margin-left: 10px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .contact-grid { grid-template-columns: 1fr; }
            .contact-info { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>💬 Send Message <?php if ($is_patient): ?><span class="patient-badge">Patient Portal</span><?php endif; ?></h1></div>
            <div>
                <?php if ($is_patient): ?>
                    <a href="patient-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                <?php else: ?>
                    <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Home</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="content">
            <?php if ($message): ?><div class="message message-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="message message-error"><?php echo $error; ?></div><?php endif; ?>

            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>Address</h3>
                        <p>123 Health Lane</p>
                        <p>Wellness City</p>
                    </div>
                    <div class="contact-card">
                        <i class="fas fa-phone"></i>
                        <h3>Phone</h3>
                        <p>(555) 123-4567</p>
                        <p>Emergency: (555) 999-9999</p>
                    </div>
                    <div class="contact-card">
                        <i class="fas fa-envelope"></i>
                        <h3>Email</h3>
                        <p>info@medicare.com</p>
                        <p>appointments@medicare.com</p>
                    </div>
                    <div class="contact-card">
                        <i class="fas fa-clock"></i>
                        <h3>Hours</h3>
                        <p>Mon-Fri: 8AM - 8PM</p>
                        <p>Emergency: 24/7</p>
                    </div>
                </div>
                <div>
                    <h2 style="margin-bottom: 20px;">Send Us a Message</h2>
                    <form method="POST" action="">
                        <?php if ($is_patient && isset($_SESSION['user_name'])): ?>
                            <div class="form-group">
                                <label>Your Name</label>
                                <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" readonly style="background:#f8f9fa;" />
                            </div>
                            <div class="form-group">
                                <label>Your Email</label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>" readonly style="background:#f8f9fa;" />
                            </div>
                        <?php else: ?>
                            <div class="form-group">
                                <label>Your Name *</label>
                                <input type="text" name="name" required />
                            </div>
                            <div class="form-group">
                                <label>Your Email *</label>
                                <input type="email" name="email" required />
                            </div>
                        <?php endif; ?>
                        <div class="form-group">
                            <label>Subject *</label>
                            <select name="subject" required>
                                <option value="">Select Subject</option>
                                <option value="Appointment Inquiry">Appointment Inquiry</option>
                                <option value="Billing Question">Billing Question</option>
                                <option value="Feedback">Feedback</option>
                                <option value="Medical Question">Medical Question</option>
                                <option value="Refill Request">Refill Request</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Message *</label>
                            <textarea name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" name="send_message" class="btn-submit">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
