<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: login.php');
    exit();
}

require_once '../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);
$patient_email = $_SESSION['user_email'] ?? '';
$patient_name = $_SESSION['user_name'] ?? 'Patient';

// Get patient data
$profile = [];
if ($db) {
    $result = $db->query("SELECT * FROM patients WHERE email = '$patient_email'");
    if ($result) $profile = $result->fetch_assoc();
}

// Handle profile update
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $phone = $_POST['phone'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $address = $_POST['address'] ?? '';
    $blood_group = $_POST['blood_group'] ?? '';
    $allergies = $_POST['allergies'] ?? '';
    $emergency_contact = $_POST['emergency_contact'] ?? '';
    $emergency_phone = $_POST['emergency_phone'] ?? '';
    
    if ($db) {
        $stmt = $db->prepare("UPDATE patients SET phone=?, dob=?, address=?, blood_group=?, allergies=?, emergency_contact=?, emergency_phone=? WHERE email=?");
        $stmt->bind_param("ssssssss", $phone, $dob, $address, $blood_group, $allergies, $emergency_contact, $emergency_phone, $patient_email);
        if ($stmt->execute()) {
            $message = "✅ Profile updated successfully! Doctor and Admin can see the changes.";
        } else {
            $error = "❌ Error updating profile.";
        }
    }
}

$page_title = 'My Profile - iCare Hospital';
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
        .content { background: #fff; padding: 30px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .profile-avatar { width: 100px; height: 100px; border-radius: 50%; background: #0077b6; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; margin: 0 auto 20px; }
        .profile-name { text-align: center; font-size: 1.5rem; color: #1a1a2e; }
        .profile-role { text-align: center; color: #666; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #1a1a2e; }
        .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        .btn-submit { background: #0077b6; color: #fff; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 1rem; }
        .btn-submit:hover { background: #005f8a; }
        .profile-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .message { padding: 12px 20px; border-radius: 8px; margin-bottom: 15px; }
        .message-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .message-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .patient-badge { background: #d4edda; color: #155724; padding: 2px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; margin-left: 10px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .profile-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>⚙️ My Profile <span class="patient-badge">Patient</span></h1></div>
            <div><a href="patient-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a></div>
        </div>
        <div class="content">
            <?php if ($message): ?><div class="message message-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="message message-error"><?php echo $error; ?></div><?php endif; ?>

            <div class="profile-avatar"><?php echo strtoupper(substr($patient_name, 0, 1)); ?></div>
            <div class="profile-name"><?php echo htmlspecialchars($patient_name); ?></div>
            <div class="profile-role"><span style="background:#d4edda;color:#155724;padding:4px 12px;border-radius:20px;">Patient</span></div>
            <hr style="margin: 20px 0;" />

            <form method="POST" action="">
                <div class="profile-grid">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" value="<?php echo htmlspecialchars($patient_name); ?>" readonly />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($patient_email); ?>" readonly />
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" value="<?php echo htmlspecialchars($profile['dob'] ?? ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" value="<?php echo htmlspecialchars($profile['address'] ?? ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Blood Group</label>
                        <input type="text" name="blood_group" value="<?php echo htmlspecialchars($profile['blood_group'] ?? ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Allergies</label>
                        <input type="text" name="allergies" value="<?php echo htmlspecialchars($profile['allergies'] ?? ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Emergency Contact</label>
                        <input type="text" name="emergency_contact" value="<?php echo htmlspecialchars($profile['emergency_contact'] ?? ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Emergency Phone</label>
                        <input type="tel" name="emergency_phone" value="<?php echo htmlspecialchars($profile['emergency_phone'] ?? ''); ?>" />
                    </div>
                </div>
                <button type="submit" name="update_profile" class="btn-submit">Save Changes</button>
            </form>
        </div>
    </div>
</body>
</html>
