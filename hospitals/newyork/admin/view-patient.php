<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);
$id = intval($_GET['id'] ?? 0);
$patient = null;

if ($id && $db) {
    $stmt = $db->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $patient = $stmt->get_result()->fetch_assoc();
}

if (!$patient) {
    header('Location: admin-patients.php');
    exit();
}

$page_title = 'View Patient - Admin';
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
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .info-item { padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
        .info-item label { font-weight: 600; color: #555; display: block; font-size: 0.85rem; }
        .info-item .value { font-size: 1rem; color: #1a1a2e; margin-top: 3px; }
        .btn { display: inline-block; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #1e7e34; }
        .btn-actions { display: flex; gap: 15px; margin-top: 20px; flex-wrap: wrap; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>👤 Patient Details</h1></div>
            <div>
                <a href="admin-patients.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Patients</a>
                <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <h2><?php echo htmlspecialchars($patient['full_name']); ?></h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Email</label>
                    <div class="value"><?php echo htmlspecialchars($patient['email']); ?></div>
                </div>
                <div class="info-item">
                    <label>Phone</label>
                    <div class="value"><?php echo htmlspecialchars($patient['phone'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Date of Birth</label>
                    <div class="value"><?php echo htmlspecialchars($patient['dob'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Gender</label>
                    <div class="value"><?php echo htmlspecialchars($patient['gender'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Blood Group</label>
                    <div class="value"><?php echo htmlspecialchars($patient['blood_group'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Address</label>
                    <div class="value"><?php echo htmlspecialchars($patient['address'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Allergies</label>
                    <div class="value"><?php echo htmlspecialchars($patient['allergies'] ?? 'None'); ?></div>
                </div>
                <div class="info-item">
                    <label>Emergency Contact</label>
                    <div class="value"><?php echo htmlspecialchars($patient['emergency_contact'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Emergency Phone</label>
                    <div class="value"><?php echo htmlspecialchars($patient['emergency_phone'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Registered</label>
                    <div class="value"><?php echo date('M d, Y h:i A', strtotime($patient['created_at'] ?? 'now')); ?></div>
                </div>
            </div>
            <div class="btn-actions">
                <a href="edit-patient.php?id=<?php echo $patient['id']; ?>" class="btn btn-primary"><i class="fas fa-edit"></i> Edit Patient</a>
                <a href="admin-patients.php" class="btn btn-success"><i class="fas fa-arrow-left"></i> Back to List</a>
            </div>
        </div>
    </div>
</body>
</html>
