<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: login.php');
    exit();
}

require_once '../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);
$patient_name = $_SESSION['user_name'] ?? 'Patient';
$patient_email = $_SESSION['user_email'] ?? '';

// Get doctors for dropdown
$doctors = [];
if ($db) {
    $result = $db->query("SELECT id, full_name FROM doctors WHERE is_active = 1");
    if ($result) $doctors = $result->fetch_all(MYSQLI_ASSOC);
}

// Handle refill request
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_refill'])) {
    $medication = $_POST['medication'] ?? '';
    $dosage = $_POST['dosage'] ?? '';
    $doctor_id = intval($_POST['doctor_id'] ?? 0);
    $doctor_name = $_POST['doctor_name'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    if ($medication && $doctor_id) {
        $stmt = $db->prepare("INSERT INTO refill_requests (patient_name, patient_email, medication_name, dosage, doctor_id, doctor_name, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("ssssiss", $patient_name, $patient_email, $medication, $dosage, $doctor_id, $doctor_name, $notes);
        if ($stmt->execute()) {
            $message = "✅ Refill request submitted! Doctor and Admin will review it.";
        } else {
            $error = "❌ Error submitting request.";
        }
    } else {
        $error = "⚠️ Please fill in medication and doctor.";
    }
}

$page_title = 'Request Refill - iCare Hospital';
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
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #1a1a2e; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        .btn-submit { background: #0077b6; color: #fff; padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 1rem; }
        .btn-submit:hover { background: #005f8a; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .message { padding: 12px 20px; border-radius: 8px; margin-bottom: 15px; }
        .message-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .message-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .patient-badge { background: #d4edda; color: #155724; padding: 2px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; margin-left: 10px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>💊 Request Refill <span class="patient-badge">Patient</span></h1></div>
            <div><a href="patient-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a></div>
        </div>
        <div class="content">
            <?php if ($message): ?><div class="message message-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="message message-error"><?php echo $error; ?></div><?php endif; ?>

            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label>Patient Name</label>
                        <input type="text" value="<?php echo htmlspecialchars($patient_name); ?>" readonly />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($patient_email); ?>" readonly />
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Medication Name *</label>
                        <input type="text" name="medication" placeholder="e.g., Amoxicillin" required />
                    </div>
                    <div class="form-group">
                        <label>Dosage</label>
                        <input type="text" name="dosage" placeholder="e.g., 500mg" />
                    </div>
                </div>
                <div class="form-group">
                    <label>Prescribing Doctor *</label>
                    <select name="doctor_id" id="doctorSelect" required onchange="document.getElementById('doctorName').value = this.options[this.selectedIndex]?.text || ''">
                        <option value="">Select Doctor</option>
                        <?php foreach ($doctors as $d): ?>
                            <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['full_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="doctor_name" id="doctorName" />
                </div>
                <div class="form-group">
                    <label>Additional Notes</label>
                    <textarea name="notes" rows="3" placeholder="Any additional information about the refill..."></textarea>
                </div>
                <button type="submit" name="request_refill" class="btn-submit">Submit Refill Request</button>
            </form>
        </div>
    </div>
</body>
</html>
