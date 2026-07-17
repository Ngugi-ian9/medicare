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

$doctor = null;
if ($db && $id) {
    $stmt = $db->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $doctor = $stmt->get_result()->fetch_assoc();
}

if (!$doctor) {
    header('Location: admin-doctors.php?error=notfound');
    exit();
}

$page_title = 'View Doctor - Admin';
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
        .profile-header { display: flex; align-items: center; gap: 20px; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0; }
        .profile-avatar { width: 80px; height: 80px; border-radius: 50%; background: #28a745; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; }
        .profile-name h2 { font-size: 1.5rem; color: #1a1a2e; }
        .profile-name p { color: #888; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .info-item { padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
        .info-item label { display: block; font-size: 0.8rem; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-item .value { font-size: 1rem; color: #1a1a2e; margin-top: 2px; }
        .btn { display: inline-block; padding: 8px 20px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; border: none; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #1e7e34; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #b02a37; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; padding-top: 20px; border-top: 2px solid #f0f0f0; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .profile-header { flex-direction: column; text-align: center; }
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>👨‍⚕️ View Doctor</h1></div>
            <div>
                <a href="admin-doctors.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
                <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <div class="profile-header">
                <div class="profile-avatar"><?php echo strtoupper(substr($doctor['full_name'] ?? 'D', 0, 2)); ?></div>
                <div class="profile-name">
                    <h2><?php echo htmlspecialchars($doctor['full_name']); ?></h2>
                    <p><?php echo htmlspecialchars($doctor['email']); ?> • <?php echo htmlspecialchars($doctor['specialty']); ?></p>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <label>Full Name</label>
                    <div class="value"><?php echo htmlspecialchars($doctor['full_name']); ?></div>
                </div>
                <div class="info-item">
                    <label>Specialty</label>
                    <div class="value"><?php echo htmlspecialchars($doctor['specialty']); ?></div>
                </div>
                <div class="info-item">
                    <label>Email</label>
                    <div class="value"><?php echo htmlspecialchars($doctor['email']); ?></div>
                </div>
                <div class="info-item">
                    <label>Phone</label>
                    <div class="value"><?php echo htmlspecialchars($doctor['phone'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Experience</label>
                    <div class="value"><?php echo htmlspecialchars($doctor['experience'] ?? '0'); ?> years</div>
                </div>
                <div class="info-item">
                    <label>Rating</label>
                    <div class="value">⭐ <?php echo htmlspecialchars($doctor['rating'] ?? '0'); ?></div>
                </div>
                <div class="info-item">
                    <label>Education</label>
                    <div class="value"><?php echo htmlspecialchars($doctor['education'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Status</label>
                    <div class="value"><?php echo ($doctor['is_active'] ?? 1) ? '<span style="color:#28a745;">Active</span>' : '<span style="color:#dc3545;">Inactive</span>'; ?></div>
                </div>
                <div class="info-item">
                    <label>Available Days</label>
                    <div class="value"><?php echo htmlspecialchars($doctor['available_days'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-item">
                    <label>Available Hours</label>
                    <div class="value"><?php echo htmlspecialchars($doctor['available_hours'] ?? 'N/A'); ?></div>
                </div>
            </div>

            <?php if ($doctor['bio']): ?>
                <div style="margin-top:20px;padding-top:20px;border-top:2px solid #f0f0f0;">
                    <h3 style="color:#1a1a2e;margin-bottom:10px;">Biography</h3>
                    <p style="color:#555;line-height:1.8;"><?php echo nl2br(htmlspecialchars($doctor['bio'])); ?></p>
                </div>
            <?php endif; ?>

            <div class="actions">
                <a href="edit-doctor.php?id=<?php echo $doctor['id']; ?>" class="btn btn-success"><i class="fas fa-edit"></i> Edit Doctor</a>
                <a href="admin-doctors.php?delete=<?php echo $doctor['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this doctor?')"><i class="fas fa-trash"></i> Delete Doctor</a>
                <a href="admin-doctors.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to List</a>
            </div>
        </div>
    </div>
</body>
</html>
