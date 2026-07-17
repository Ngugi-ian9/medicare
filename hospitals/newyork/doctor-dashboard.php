<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'doctor') {
    header('Location: login.php');
    exit();
}

require_once '../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);
$doctor_email = $_SESSION['user_email'] ?? '';
$doctor_name = $_SESSION['user_name'] ?? 'Doctor';

// Get doctor ID
$doctor_id = 0;
if ($db) {
    $stmt = $db->prepare("SELECT id FROM doctors WHERE email = ?");
    $stmt->bind_param("s", $doctor_email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $doctor_id = $row['id'];
    }
}

// Get real data
$appointments = [];
$patients = [];
$records = [];
$schedule = [];

if ($db && $doctor_id > 0) {
    // Get appointments with patient info
    $stmt = $db->prepare("
        SELECT a.*, p.id as patient_id, p.full_name as patient_name, p.email, p.phone, p.blood_group 
        FROM appointments a 
        LEFT JOIN patients p ON a.patient_id = p.id 
        WHERE a.doctor_id = ? 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Get unique patient IDs with actual patient data
    $patient_ids = [];
    $patient_map = [];
    foreach ($appointments as $app) {
        if ($app['patient_id']) {
            $patient_ids[] = $app['patient_id'];
        }
    }
    $patient_ids = array_unique($patient_ids);
    
    if (!empty($patient_ids)) {
        $ids = implode(',', $patient_ids);
        $result = $db->query("SELECT * FROM patients WHERE id IN ($ids)");
        if ($result) {
            $patients = $result->fetch_all(MYSQLI_ASSOC);
        }
        
        // Get medical records for these patients
        $result = $db->query("SELECT * FROM medical_records WHERE patient_id IN ($ids) ORDER BY record_date DESC LIMIT 5");
        if ($result) {
            $records = $result->fetch_all(MYSQLI_ASSOC);
        }
    }
    
    // Get schedule
    $result = $db->query("SELECT * FROM doctor_schedule WHERE doctor_id = $doctor_id ORDER BY available_date ASC LIMIT 5");
    if ($result) {
        $schedule = $result->fetch_all(MYSQLI_ASSOC);
    }
}

$page_title = 'Doctor Dashboard - iCare Hospital';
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
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
        .stat-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); text-align: center; }
        .stat-card .number { font-size: 2.5rem; font-weight: 700; color: #0077b6; }
        .stat-card .label { color: #666; margin-top: 5px; }
        .stat-card .icon { font-size: 2rem; color: #0077b6; margin-bottom: 10px; }
        .welcome-section { background: #fff; padding: 25px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .welcome-section h2 { color: #1a1a2e; }
        .welcome-section p { color: #666; margin-top: 5px; }
        .role-badge { display: inline-block; padding: 2px 12px; border-radius: 20px; background: #cce5ff; color: #004085; font-size: 0.75rem; text-transform: uppercase; font-weight: 700; }
        .grid-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px; }
        .action-card { background: #fff; padding: 25px; border-radius: 12px; text-align: center; text-decoration: none; color: #1a1a2e; box-shadow: 0 2px 10px rgba(0,0,0,0.08); transition: transform 0.3s; border: 2px solid transparent; cursor: pointer; display: block; }
        .action-card:hover { transform: translateY(-5px); box-shadow: 0 6px 20px rgba(0,0,0,0.12); border-color: #0077b6; }
        .action-card .icon { font-size: 2.5rem; margin-bottom: 10px; display: block; }
        .action-card .label { font-weight: 600; }
        .action-card .desc { font-size: 0.85rem; color: #666; margin-top: 5px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th { background: #f8f9fa; text-align: left; padding: 12px; border-bottom: 2px solid #e0e0e0; }
        .table td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
        .table tr:hover { background: #f8f9fa; }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .badge-confirmed { background: #d4edda; color: #155724; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-completed { background: #cce5ff; color: #004085; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .record-card { background: #f8f9fa; padding: 15px 20px; border-radius: 8px; margin-bottom: 10px; border-left: 4px solid #0077b6; }
        .section-title { margin: 25px 0 15px; color: #1a1a2e; font-size: 1.2rem; border-bottom: 2px solid #e0e0e0; padding-bottom: 10px; }
        .btn { display: inline-block; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; border: none; cursor: pointer; transition: all 0.3s; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #1e7e34; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #b02a37; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-sm { padding: 4px 10px; font-size: 0.8rem; }
        .actions { display: flex; gap: 5px; flex-wrap: wrap; }
        .count-badge { background: #0077b6; color: #fff; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; margin-left: 5px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .table { font-size: 0.85rem; }
            .actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>👨‍⚕️ Doctor Dashboard</h1>
                <p>Welcome, <span class="user"><?php echo htmlspecialchars($doctor_name); ?></span></p>
            </div>
            <div>
                <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="welcome-section">
            <h2>👋 Welcome, <?php echo htmlspecialchars($doctor_name); ?>!</h2>
            <p>Manage your patients, appointments, and schedule.</p>
            <span class="role-badge">Doctor</span>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">👤</div>
                <div class="number"><?php echo count($patients); ?></div>
                <div class="label">My Patients</div>
            </div>
            <div class="stat-card">
                <div class="icon">📅</div>
                <div class="number"><?php echo count($appointments); ?></div>
                <div class="label">Appointments</div>
            </div>
            <div class="stat-card">
                <div class="icon">📋</div>
                <div class="number"><?php echo count($records); ?></div>
                <div class="label">Medical Records</div>
            </div>
            <div class="stat-card">
                <div class="icon">⏰</div>
                <div class="number"><?php echo count($schedule); ?></div>
                <div class="label">Schedule Slots</div>
            </div>
        </div>

        <h2 style="margin-top: 30px;">⚡ Quick Actions</h2>
        <div class="grid-actions">
            <a href="doctor.php?action=patients" class="action-card">
                <span class="icon">👤</span>
                <span class="label">My Patients</span>
                <span class="desc">View patient list</span>
            </a>
            <a href="doctor.php?action=appointments" class="action-card">
                <span class="icon">📅</span>
                <span class="label">Appointments</span>
                <span class="desc">View schedule & reasons</span>
            </a>
            <a href="doctor.php?action=schedule" class="action-card">
                <span class="icon">⏰</span>
                <span class="label">Schedule</span>
                <span class="desc">Manage availability</span>
            </a>
            <a href="doctor.php?action=records" class="action-card">
                <span class="icon">📋</span>
                <span class="label">Medical Records</span>
                <span class="desc">View & update records</span>
            </a>
            <a href="doctor.php?action=messages" class="action-card">
                <span class="icon">💬</span>
                <span class="label">Messages</span>
                <span class="desc">Patient messages</span>
            </a>
            <a href="doctor.php?action=profile" class="action-card">
                <span class="icon">⚙️</span>
                <span class="label">Profile</span>
                <span class="desc">Update profile</span>
            </a>
        </div>

        <!-- My Patients -->
        <h3 class="section-title">👤 My Patients <span class="count-badge"><?php echo count($patients); ?></span></h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Blood Group</th>
                    <th>Appointments</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($patients)): ?>
                    <tr><td colspan="6" style="text-align:center;color:#888;padding:20px;">No patients yet. When patients book appointments with you, they will appear here.</td></tr>
                <?php else: ?>
                    <?php foreach ($patients as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($p['email']); ?></td>
                            <td><?php echo htmlspecialchars($p['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($p['blood_group'] ?? 'N/A'); ?></td>
                            <td><?php echo count(array_filter($appointments, function($a) use ($p) { return $a['patient_id'] == $p['id']; })); ?></td>
                            <td>
                                <button class="btn btn-primary" onclick="window.location.href='doctor.php?action=patients'"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Recent Appointments -->
        <h3 class="section-title">📅 Recent Appointments <span class="count-badge"><?php echo count($appointments); ?></span></h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Reason</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($appointments)): ?>
                    <tr><td colspan="6" style="text-align:center;color:#888;padding:20px;">No appointments yet</td></tr>
                <?php else: ?>
                    <?php foreach (array_slice($appointments, 0, 5) as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['patient_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($app['reason'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($app['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($app['appointment_time']); ?></td>
                            <td><span class="badge badge-<?php echo $app['status'] ?? 'pending'; ?>"><?php echo ucfirst($app['status'] ?? 'Pending'); ?></span></td>
                            <td class="actions">
                                <button class="btn btn-success btn-sm" onclick="confirmAppointment(<?php echo $app['id']; ?>)"><i class="fas fa-check"></i></button>
                                <button class="btn btn-danger btn-sm" onclick="cancelAppointment(<?php echo $app['id']; ?>)"><i class="fas fa-times"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        function confirmAppointment(id) {
            if (confirm('Confirm appointment #' + id + '?')) {
                window.location.href = 'confirm-appointment.php?id=' + id;
            }
        }
        function cancelAppointment(id) {
            if (confirm('Cancel appointment #' + id + '?')) {
                window.location.href = 'cancel-appointment.php?id=' + id;
            }
        }
    </script>
</body>
</html>
