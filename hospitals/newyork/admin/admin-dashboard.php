<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);

// Get real-time stats
$total_patients = 0;
$total_doctors = 0;
$total_appointments = 0;
$total_messages = 0;
$total_records = 0;
$total_refills = 0;
$pending_appointments = 0;
$pending_refills = 0;
$unread_messages = 0;
$recent_appointments = [];
$recent_records = [];

if ($db) {
    try {
        $result = $db->query("SELECT COUNT(*) as total FROM patients");
        if ($result) $total_patients = $result->fetch_assoc()['total'];
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT COUNT(*) as total FROM doctors");
        if ($result) $total_doctors = $result->fetch_assoc()['total'];
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT COUNT(*) as total FROM appointments");
        if ($result) $total_appointments = $result->fetch_assoc()['total'];
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT COUNT(*) as total FROM appointments WHERE status = 'pending'");
        if ($result) $pending_appointments = $result->fetch_assoc()['total'];
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT COUNT(*) as total FROM messages");
        if ($result) $total_messages = $result->fetch_assoc()['total'];
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT COUNT(*) as total FROM messages WHERE status = 'unread'");
        if ($result) $unread_messages = $result->fetch_assoc()['total'];
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT COUNT(*) as total FROM medical_records");
        if ($result) $total_records = $result->fetch_assoc()['total'];
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT COUNT(*) as total FROM refill_requests");
        if ($result) $total_refills = $result->fetch_assoc()['total'];
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT COUNT(*) as total FROM refill_requests WHERE status = 'pending'");
        if ($result) $pending_refills = $result->fetch_assoc()['total'];
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 5");
        if ($result) $recent_appointments = $result->fetch_all(MYSQLI_ASSOC);
    } catch (Exception $e) {}
    
    try {
        $result = $db->query("SELECT * FROM medical_records ORDER BY created_at DESC LIMIT 5");
        if ($result) $recent_records = $result->fetch_all(MYSQLI_ASSOC);
    } catch (Exception $e) {}
}

$page_title = 'Admin Dashboard - iCare Hospital';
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
        .header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: #fff; padding: 25px 30px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .header h1 { font-size: 1.8rem; }
        .header .user { color: #00b4d8; }
        .btn-logout { padding: 8px 20px; background: #dc3545; color: #fff; text-decoration: none; border-radius: 6px; }
        .btn-logout:hover { background: #b02a37; }
        .btn-back { padding: 8px 20px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; margin-right: 10px; }
        .btn-back:hover { background: #5a6268; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-top: 20px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); text-align: center; transition: all 0.3s; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.12); }
        .stat-card .number { font-size: 2.2rem; font-weight: 700; color: #0077b6; }
        .stat-card .label { color: #666; margin-top: 5px; font-size: 0.9rem; }
        .stat-card .icon { font-size: 1.8rem; color: #0077b6; margin-bottom: 10px; }
        .stat-card .sub { font-size: 0.75rem; color: #888; margin-top: 3px; }
        .badge-pulse { display: inline-block; background: #dc3545; color: #fff; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; animation: pulse 2s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }
        .welcome-section { background: #fff; padding: 20px 25px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .welcome-section h2 { color: #1a1a2e; font-size: 1.3rem; }
        .welcome-section p { color: #666; margin-top: 5px; }
        .role-badge { display: inline-block; padding: 2px 12px; border-radius: 20px; background: #f8d7da; color: #721c24; font-size: 0.75rem; text-transform: uppercase; font-weight: 700; }
        .grid-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-top: 20px; }
        .action-card { background: #fff; padding: 20px; border-radius: 12px; text-align: center; text-decoration: none; color: #1a1a2e; box-shadow: 0 2px 10px rgba(0,0,0,0.08); transition: all 0.3s; border: 2px solid transparent; cursor: pointer; display: block; }
        .action-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.12); border-color: #0077b6; }
        .action-card .icon { font-size: 2rem; margin-bottom: 8px; display: block; }
        .action-card .label { font-weight: 600; font-size: 0.95rem; }
        .action-card .desc { font-size: 0.8rem; color: #666; margin-top: 3px; }
        .action-card .badge-count { background: #dc3545; color: #fff; padding: 2px 8px; border-radius: 10px; font-size: 0.65rem; margin-left: 5px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th { background: #f8f9fa; text-align: left; padding: 10px 12px; border-bottom: 2px solid #e0e0e0; font-size: 0.85rem; color: #555; }
        .table td { padding: 10px 12px; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; }
        .table tr:hover { background: #f8f9fa; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; }
        .badge-confirmed { background: #d4edda; color: #155724; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-completed { background: #cce5ff; color: #004085; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .section-title { margin: 20px 0 10px; color: #1a1a2e; font-size: 1.1rem; border-bottom: 2px solid #e0e0e0; padding-bottom: 8px; }
        .btn-sm { display: inline-block; padding: 4px 10px; border-radius: 4px; text-decoration: none; font-size: 0.75rem; border: none; cursor: pointer; transition: all 0.3s; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #1e7e34; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #b02a37; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .last-updated { text-align: right; color: #888; font-size: 0.8rem; margin-top: 10px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .grid-actions { grid-template-columns: 1fr 1fr; }
            .table { font-size: 0.8rem; }
            .table th, .table td { padding: 6px 8px; }
        }
        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
            .grid-actions { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>🏥 Admin Dashboard</h1>
                <p>Welcome, <span class="user"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></span></p>
                <p style="font-size:0.8rem;opacity:0.7;margin-top:5px;">
                    <span style="color:#28a745;">●</span> Live data from database
                </p>
            </div>
            <div>
                <a href="../index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
                <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="welcome-section">
            <h2>👋 Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?>!</h2>
            <p>Real-time hospital management dashboard. All data is live from the database.</p>
            <span class="role-badge">Administrator</span>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">👤</div>
                <div class="number"><?php echo $total_patients; ?></div>
                <div class="label">Total Patients</div>
            </div>
            <div class="stat-card">
                <div class="icon">👨‍⚕️</div>
                <div class="number"><?php echo $total_doctors; ?></div>
                <div class="label">Total Doctors</div>
            </div>
            <div class="stat-card">
                <div class="icon">📅</div>
                <div class="number"><?php echo $total_appointments; ?></div>
                <div class="label">Appointments</div>
                <div class="sub"><?php echo $pending_appointments; ?> pending</div>
            </div>
            <div class="stat-card">
                <div class="icon">📋</div>
                <div class="number"><?php echo $total_records; ?></div>
                <div class="label">Medical Records</div>
            </div>
            <div class="stat-card">
                <div class="icon">💬</div>
                <div class="number"><?php echo $total_messages; ?></div>
                <div class="label">Messages</div>
                <div class="sub"><?php if ($unread_messages > 0): ?><span class="badge-pulse"><?php echo $unread_messages; ?> unread</span><?php else: ?>0 unread<?php endif; ?></div>
            </div>
            <div class="stat-card">
                <div class="icon">💊</div>
                <div class="number"><?php echo $total_refills; ?></div>
                <div class="label">Refill Requests</div>
                <div class="sub"><?php if ($pending_refills > 0): ?><span class="badge-pulse"><?php echo $pending_refills; ?> pending</span><?php else: ?>0 pending<?php endif; ?></div>
            </div>
        </div>

        <h2 style="margin-top: 25px; font-size: 1.2rem;">⚡ Quick Actions</h2>
        <div class="grid-actions">
            <a href="admin-patients.php" class="action-card">
                <span class="icon">👤</span>
                <span class="label">Manage Patients</span>
                <span class="desc">View, add, edit patients</span>
            </a>
            <a href="admin-doctors.php" class="action-card">
                <span class="icon">👨‍⚕️</span>
                <span class="label">Manage Doctors</span>
                <span class="desc">View, add, edit doctors</span>
            </a>
            <a href="admin-appointments.php" class="action-card">
                <span class="icon">📅</span>
                <span class="label">Manage Appointments</span>
                <span class="desc">View, confirm, cancel</span>
                <?php if ($pending_appointments > 0): ?>
                    <span class="badge-count"><?php echo $pending_appointments; ?> pending</span>
                <?php endif; ?>
            </a>
            <a href="admin-records.php" class="action-card">
                <span class="icon">📋</span>
                <span class="label">Medical Records</span>
                <span class="desc">View all patient records</span>
            </a>
            <a href="admin-messages.php" class="action-card">
                <span class="icon">💬</span>
                <span class="label">Messages</span>
                <span class="desc">View patient messages</span>
                <?php if ($unread_messages > 0): ?>
                    <span class="badge-count"><?php echo $unread_messages; ?> unread</span>
                <?php endif; ?>
            </a>
            <a href="admin-refills.php" class="action-card">
                <span class="icon">💊</span>
                <span class="label">Refill Requests</span>
                <span class="desc">View and manage refills</span>
                <?php if ($pending_refills > 0): ?>
                    <span class="badge-count"><?php echo $pending_refills; ?> pending</span>
                <?php endif; ?>
            </a>
            <a href="admin-settings.php" class="action-card">
                <span class="icon">⚙️</span>
                <span class="label">Settings</span>
                <span class="desc">Hospital settings</span>
            </a>
            <a href="admin-reports.php" class="action-card">
                <span class="icon">📊</span>
                <span class="label">Reports</span>
                <span class="desc">View analytics</span>
            </a>
        </div>

        <!-- Recent Appointments -->
        <h3 class="section-title">📅 Recent Appointments</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_appointments)): ?>
                    <tr><td colspan="6" style="text-align:center;color:#888;padding:15px;">No appointments yet</td></tr>
                <?php else: ?>
                    <?php foreach ($recent_appointments as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['patient_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($app['doctor_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($app['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($app['appointment_time']); ?></td>
                            <td><span class="badge badge-<?php echo $app['status'] ?? 'pending'; ?>"><?php echo ucfirst($app['status'] ?? 'Pending'); ?></span></td>
                            <td>
                                <button class="btn-sm btn-success" onclick="updateStatus('appointment', <?php echo $app['id']; ?>, 'confirmed')"><i class="fas fa-check"></i></button>
                                <button class="btn-sm btn-danger" onclick="updateStatus('appointment', <?php echo $app['id']; ?>, 'cancelled')"><i class="fas fa-times"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Recent Medical Records -->
        <h3 class="section-title">📋 Recent Medical Records</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_records)): ?>
                    <tr><td colspan="6" style="text-align:center;color:#888;padding:15px;">No medical records yet</td></tr>
                <?php else: ?>
                    <?php foreach ($recent_records as $rec): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($rec['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars($rec['doctor_name']); ?></td>
                            <td><?php echo htmlspecialchars($rec['record_title']); ?></td>
                            <td><span class="badge badge-<?php echo $rec['record_type']; ?>"><?php echo ucfirst(str_replace('_', ' ', $rec['record_type'])); ?></span></td>
                            <td><?php echo htmlspecialchars($rec['record_date']); ?></td>
                            <td>
                                <button class="btn-sm btn-primary" onclick="viewRecord(<?php echo $rec['id']; ?>)"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="last-updated">
            <i class="fas fa-clock"></i> Last updated: <span id="lastUpdated"><?php echo date('H:i:s'); ?></span>
        </div>
    </div>

    <script>
        function updateStatus(type, id, status) {
            if (confirm('Update ' + type + ' #' + id + ' to ' + status + '?')) {
                fetch('admin-api.php?action=update_appointment&id=' + id + '&status=' + status)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ Updated successfully!');
                            location.reload();
                        } else {
                            alert('❌ Error: ' + data.message);
                        }
                    });
            }
        }

        function viewRecord(id) {
            window.location.href = 'view-record.php?id=' + id;
        }

        // Auto-refresh every 30 seconds
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
