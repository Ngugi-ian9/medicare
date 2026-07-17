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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $blood_group = trim($_POST['blood_group'] ?? '');
    $allergies = trim($_POST['allergies'] ?? '');
    $emergency_contact = trim($_POST['emergency_contact'] ?? '');
    $emergency_phone = trim($_POST['emergency_phone'] ?? '');
    
    if (empty($full_name) || empty($email)) {
        $error = 'Please fill in all required fields.';
    } else {
        $check = $db->prepare("SELECT id FROM patients WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'A patient with this email already exists.';
        } else {
            $stmt = $db->prepare("INSERT INTO patients (full_name, email, phone, dob, gender, address, blood_group, allergies, emergency_contact, emergency_phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssss", $full_name, $email, $phone, $dob, $gender, $address, $blood_group, $allergies, $emergency_contact, $emergency_phone);
            
            if ($stmt->execute()) {
                $message = 'Patient added successfully!';
                $full_name = $email = $phone = $dob = $gender = $address = $blood_group = $allergies = $emergency_contact = $emergency_phone = '';
            } else {
                $error = 'Error adding patient: ' . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}

$page_title = 'Add Patient - iCare Hospital';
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
        .btn-cancel { background: #6c757d; color: #fff; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: background 0.3s; text-decoration: none; display: inline-block; }
        .btn-cancel:hover { background: #5a6268; }
        .message { padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; }
        .message-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .message-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .form-actions { display: flex; gap: 15px; margin-top: 10px; flex-wrap: wrap; }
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
            <div><h1>👤 Add New Patient</h1></div>
            <div>
                <a href="admin-patients.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Patients</a>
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
                        <input type="text" name="full_name" placeholder="John Doe" value="<?php echo htmlspecialchars($full_name ?? ''); ?>" required />
                    </div>
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" placeholder="patient@example.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required />
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" placeholder="(555) 123-4567" value="<?php echo htmlspecialchars($phone ?? ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" value="<?php echo htmlspecialchars($dob ?? ''); ?>" />
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo (isset($gender) && $gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo (isset($gender) && $gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo (isset($gender) && $gender == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Blood Group</label>
                        <select name="blood_group">
                            <option value="">Select Blood Group</option>
                            <option value="A+" <?php echo (isset($blood_group) && $blood_group == 'A+') ? 'selected' : ''; ?>>A+</option>
                            <option value="A-" <?php echo (isset($blood_group) && $blood_group == 'A-') ? 'selected' : ''; ?>>A-</option>
                            <option value="B+" <?php echo (isset($blood_group) && $blood_group == 'B+') ? 'selected' : ''; ?>>B+</option>
                            <option value="B-" <?php echo (isset($blood_group) && $blood_group == 'B-') ? 'selected' : ''; ?>>B-</option>
                            <option value="AB+" <?php echo (isset($blood_group) && $blood_group == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                            <option value="AB-" <?php echo (isset($blood_group) && $blood_group == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                            <option value="O+" <?php echo (isset($blood_group) && $blood_group == 'O+') ? 'selected' : ''; ?>>O+</option>
                            <option value="O-" <?php echo (isset($blood_group) && $blood_group == 'O-') ? 'selected' : ''; ?>>O-</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" placeholder="123 Main St, City" value="<?php echo htmlspecialchars($address ?? ''); ?>" />
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Allergies</label>
                        <input type="text" name="allergies" placeholder="Penicillin, Latex, etc." value="<?php echo htmlspecialchars($allergies ?? ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Emergency Contact</label>
                        <input type="text" name="emergency_contact" placeholder="Jane Doe" value="<?php echo htmlspecialchars($emergency_contact ?? ''); ?>" />
                    </div>
                </div>

                <div class="form-group">
                    <label>Emergency Phone</label>
                    <input type="tel" name="emergency_phone" placeholder="(555) 999-9999" value="<?php echo htmlspecialchars($emergency_phone ?? ''); ?>" />
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Save Patient</button>
                    <a href="admin-patients.php" class="btn-cancel"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
