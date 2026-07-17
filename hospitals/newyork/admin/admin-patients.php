<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($db) {
        $stmt = $db->prepare("DELETE FROM patients WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "✅ Patient deleted successfully!";
        }
    }
}

// Handle Status Toggle
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    if ($db) {
        $db->query("UPDATE patients SET is_active = NOT is_active WHERE id = $id");
        $message = "✅ Status toggled!";
    }
}

$patients = [];
if ($db) {
    $result = $db->query("SELECT * FROM patients ORDER BY created_at DESC");
    if ($result) $patients = $result->fetch_all(MYSQLI_ASSOC);
}

$page_title = 'Manage Patients - Admin';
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
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: #fff; padding: 20px 25px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .header h1 { font-size: 1.5rem; }
        .btn-back { padding: 8px 20px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; }
        .btn-back:hover { background: #5a6268; }
        .btn-logout { padding: 8px 20px; background: #dc3545; color: #fff; text-decoration: none; border-radius: 6px; margin-left: 10px; }
        .btn-logout:hover { background: #b02a37; }
        .content { background: #fff; padding: 25px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .btn { display: inline-block; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem; border: none; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #1e7e34; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #b02a37; }
        .btn-warning { background: #ffc107; color: #333; }
        .btn-warning:hover { background: #e0a800; }
        .btn-sm { padding: 4px 8px; font-size: 0.75rem; }
        .btn-add { background: #28a745; color: #fff; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; }
        .btn-add:hover { background: #1e7e34; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th { background: #f8f9fa; text-align: left; padding: 10px 12px; border-bottom: 2px solid #e0e0e0; font-size: 0.85rem; }
        .table td { padding: 10px 12px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        .table tr:hover { background: #f8f9fa; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; }
        .badge-active { background: #d4edda; color: #155724; }
        .badge-inactive { background: #f8d7da; color: #721c24; }
        .count-badge { background: #0077b6; color: #fff; padding: 2px 10px; border-radius: 20px; font-size: 0.8rem; margin-left: 10px; }
        .actions { display: flex; gap: 4px; flex-wrap: wrap; }
        .alert { padding: 12px 20px; border-radius: 8px; margin-bottom: 15px; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .patient-avatar { width: 35px; height: 35px; border-radius: 50%; background: #0077b6; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; margin-right: 8px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .table { font-size: 0.8rem; }
            .table th, .table td { padding: 6px 8px; }
            .actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>👤 Manage Patients <span class="count-badge"><?php echo count($patients); ?></span></h1></div>
            <div>
                <a href="admin-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
                <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <?php if (isset($message)): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <button class="btn-add" onclick="window.location.href='admin-patients-add.php'"><i class="fas fa-plus"></i> Add New Patient</button>

            <table class="table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($patients)): ?>
                        <tr><td colspan="6" style="text-align:center;color:#888;padding:20px;">No patients found</td></tr>
                    <?php else: ?>
                        <?php foreach ($patients as $p): ?>
                            <tr>
                                <td><span class="patient-avatar"><?php echo strtoupper(substr($p['full_name'], 0, 2)); ?></span> <?php echo htmlspecialchars($p['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($p['email']); ?></td>
                                <td><?php echo htmlspecialchars($p['phone'] ?? 'N/A'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($p['created_at'] ?? 'now')); ?></td>
                                <td><span class="badge <?php echo ($p['is_active'] ?? 1) ? 'badge-active' : 'badge-inactive'; ?>"><?php echo ($p['is_active'] ?? 1) ? 'Active' : 'Inactive'; ?></span></td>
                                <td class="actions">
                                    <a href="view-patient.php?id=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> View</a>
                                    <a href="edit-patient.php?id=<?php echo $p['id']; ?>" class="btn btn-success btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="?delete=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this patient?')"><i class="fas fa-trash"></i> Delete</a>
                                    <a href="?toggle=<?php echo $p['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-toggle-<?php echo ($p['is_active'] ?? 1) ? 'on' : 'off'; ?>"></i> Toggle</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <div style="margin-top:15px;text-align:center;color:#888;">Showing <?php echo count($patients); ?> patients</div>
        </div>
    </div>
</body>
</html>
