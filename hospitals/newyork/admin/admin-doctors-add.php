<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '/opt/lampp/htdocs/medicare-global/config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $experience = intval($_POST['experience'] ?? 0);
    $education = trim($_POST['education'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $available_days = trim($_POST['available_days'] ?? '');
    $available_hours = trim($_POST['available_hours'] ?? '');
    
    if (empty($full_name) || empty($specialty) || empty($email)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if email already exists
        $check = $db->prepare("SELECT id FROM doctors WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'A doctor with this email already exists.';
        } else {
            // Insert new doctor
            $stmt = $db->prepare("INSERT INTO doctors (full_name, specialty, email, phone, experience, education, bio, available_days, available_hours, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
            $stmt->bind_param("ssssissss", $full_name, $specialty, $email, $phone, $experience, $education, $bio, $available_days, $available_hours);
            
            if ($stmt->execute()) {
                $message = 'Doctor added successfully!';
                // Clear form after successful submission
                $full_name = $specialty = $email = $phone = $education = $bio = $available_days = $available_hours = '';
                $experience = 0;
            } else {
                $error = 'Error adding doctor: ' . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}

$page_title = 'Add Doctor - iCare Hospital';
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
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: #fff; padding: 20px 25px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .header h1 { font-size: 1.5rem; }
        .btn-back { padding: 8px 20px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; }
        .btn-back:hover { background: #5a6268; }
        .btn-logout { padding: 8px 20px; background: #dc3545; color: #fff; text-decoration: none; border-radius: 6px; margin-left: 10px; }
        .btn-logout:hover { background: #b02a37; }
        .content { background: #fff; padding: 30px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #1a1a2e; }
        .form-group label .required { color: #dc3545; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; transition: border-color 0.3s; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #0077b6; outline: none; box-shadow: 0 0 0 3px rgba(0,119,182,0.1); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn-submit { background: #0077b6; color: #fff; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: background 0.3s; }
        .btn-submit:hover { background: #005f8a; }
        .btn-submit i { margin-right: 8px; }
        .btn-cancel { background: #6c757d; color: #fff; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: background 0.3s; text-decoration: none; display: inline-block; }
        .btn-cancel:hover { background: #5a6268; }
        .message { padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; }
        .message-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .message-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .form-actions { display: flex; gap: 15px; margin-top: 10px; flex-wrap: wrap; }
        .form-actions .btn { padding: 12px 30px; border-radius: 6px; font-weight: 600; font-size: 1rem; border: none; cursor: pointer; text-decoration: none; display: inline-block; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .form-row { grid-template-columns: 1fr; }
            .form-actions { flex-direction: column; }
            .form-actions .btn { text-align: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>👨‍⚕️ Add New Doctor</h1></div>
            <div>
                <a href="admin-doctors.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Doctors</a>
                <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <?php if ($message): ?>
                <div class="message message-success">✅ <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="message message-error">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name <span class="required">*</span></label>
                        <input type="text" name="full_name" placeholder="Dr. John Doe" value="<?php echo htmlspecialchars($full_name ?? ''); ?>" required />
                    </div>
                    <div class="form-group">
                        <label>Specialty <span class="required">*</span></label>
                        <select name="specialty" required>
                            <option value="">Select Specialty</option>
                            <option value="Cardiology" <?php echo (isset($specialty) && $specialty == 'Cardiology') ? 'selected' : ''; ?>>Cardiology</option>
                            <option value="Neurology" <?php echo (isset($specialty) && $specialty == 'Neurology') ? 'selected' : ''; ?>>Neurology</option>
                            <option value="Orthopedics" <?php echo (isset($specialty) && $specialty == 'Orthopedics') ? 'selected' : ''; ?>>Orthopedics</option>
                            <option value="Pediatrics" <?php echo (isset($specialty) && $specialty == 'Pediatrics') ? 'selected' : ''; ?>>Pediatrics</option>
                            <option value="Oncology" <?php echo (isset($specialty) && $specialty == 'Oncology') ? 'selected' : ''; ?>>Oncology</option>
                            <option value="Dermatology" <?php echo (isset($specialty) && $specialty == 'Dermatology') ? 'selected' : ''; ?>>Dermatology</option>
                            <option value="Ophthalmology" <?php echo (isset($specialty) && $specialty == 'Ophthalmology') ? 'selected' : ''; ?>>Ophthalmology</option>
                            <option value="General" <?php echo (isset($specialty) && $specialty == 'General') ? 'selected' : ''; ?>>General</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" placeholder="doctor@medicare.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required />
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" placeholder="(555) 123-4567" value="<?php echo htmlspecialchars($phone ?? ''); ?>" />
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Experience (Years)</label>
                        <input type="number" name="experience" placeholder="10" min="0" max="50" value="<?php echo htmlspecialchars($experience ?? 0); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Education</label>
                        <input type="text" name="education" placeholder="MD, Harvard Medical School" value="<?php echo htmlspecialchars($education ?? ''); ?>" />
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Available Days</label>
                        <select name="available_days">
                            <option value="">Select Days</option>
                            <option value="Mon-Fri" <?php echo (isset($available_days) && $available_days == 'Mon-Fri') ? 'selected' : ''; ?>>Monday - Friday</option>
                            <option value="Mon-Sat" <?php echo (isset($available_days) && $available_days == 'Mon-Sat') ? 'selected' : ''; ?>>Monday - Saturday</option>
                            <option value="Mon-Sun" <?php echo (isset($available_days) && $available_days == 'Mon-Sun') ? 'selected' : ''; ?>>Monday - Sunday</option>
                            <option value="Tue-Sat" <?php echo (isset($available_days) && $available_days == 'Tue-Sat') ? 'selected' : ''; ?>>Tuesday - Saturday</option>
                            <option value="Custom" <?php echo (isset($available_days) && $available_days == 'Custom') ? 'selected' : ''; ?>>Custom</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Available Hours</label>
                        <select name="available_hours">
                            <option value="">Select Hours</option>
                            <option value="8AM-4PM" <?php echo (isset($available_hours) && $available_hours == '8AM-4PM') ? 'selected' : ''; ?>>8:00 AM - 4:00 PM</option>
                            <option value="9AM-5PM" <?php echo (isset($available_hours) && $available_hours == '9AM-5PM') ? 'selected' : ''; ?>>9:00 AM - 5:00 PM</option>
                            <option value="10AM-6PM" <?php echo (isset($available_hours) && $available_hours == '10AM-6PM') ? 'selected' : ''; ?>>10:00 AM - 6:00 PM</option>
                            <option value="8AM-2PM" <?php echo (isset($available_hours) && $available_hours == '8AM-2PM') ? 'selected' : ''; ?>>8:00 AM - 2:00 PM</option>
                            <option value="Custom" <?php echo (isset($available_hours) && $available_hours == 'Custom') ? 'selected' : ''; ?>>Custom</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Bio / About</label>
                    <textarea name="bio" rows="4" placeholder="Enter doctor's biography..."><?php echo htmlspecialchars($bio ?? ''); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Save Doctor</button>
                    <a href="admin-doctors.php" class="btn-cancel"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
