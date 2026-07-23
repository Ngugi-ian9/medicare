<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: login.php');
    exit();
}

require_once '../../config/database.php';

$hospital_slug = 'london';
$db = Database::getHospital($hospital_slug);
$patient_email = $_SESSION['user_email'] ?? '';
$patient_name = $_SESSION['user_name'] ?? 'Patient';
$patient_id = $_SESSION['user_id'] ?? 0;

// Get real data from database
$appointments = [];
$records = [];
$messages = [];
$refills = [];
$billing = [];
$profile = [];

if ($db) {
    $stmt = $db->prepare("SELECT * FROM appointments WHERE patient_email = ? ORDER BY appointment_date DESC");
    $stmt->bind_param("s", $patient_email);
    $stmt->execute();
    $appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    $stmt = $db->prepare("SELECT * FROM medical_records WHERE patient_id = ? ORDER BY record_date DESC");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    $stmt = $db->prepare("SELECT * FROM messages WHERE email = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $patient_email);
    $stmt->execute();
    $messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    $stmt = $db->prepare("SELECT * FROM refill_requests WHERE patient_email = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $patient_email);
    $stmt->execute();
    $refills = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    $stmt = $db->prepare("SELECT * FROM billing WHERE patient_id = ? ORDER BY date DESC");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $billing = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    $stmt = $db->prepare("SELECT * FROM patients WHERE email = ?");
    $stmt->bind_param("s", $patient_email);
    $stmt->execute();
    $profile = $stmt->get_result()->fetch_assoc();
}

$page_title = 'Patient Dashboard - iCare Hospital';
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
        .role-badge { display: inline-block; padding: 2px 12px; border-radius: 20px; background: #d4edda; color: #155724; font-size: 0.75rem; text-transform: uppercase; font-weight: 700; }
        .grid-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px; }
        .action-card { 
            background: #fff; 
            padding: 25px; 
            border-radius: 12px; 
            text-align: center; 
            text-decoration: none; 
            color: #1a1a2e; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.08); 
            transition: transform 0.3s, border-color 0.3s; 
            border: 2px solid transparent; 
            cursor: pointer; 
            display: block; 
        }
        .action-card:hover { transform: translateY(-5px); box-shadow: 0 6px 20px rgba(0,0,0,0.12); border-color: #0077b6; }
        .action-card .icon { font-size: 2.5rem; margin-bottom: 10px; display: block; }
        .action-card .label { font-weight: 600; }
        .action-card .desc { font-size: 0.85rem; color: #666; margin-top: 5px; }
        
        /* AI Chat Card - Special Styling */
        .action-card-ai {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: 2px solid #667eea;
        }
        .action-card-ai:hover {
            border-color: #764ba2;
            transform: translateY(-5px) scale(1.02);
        }
        .action-card-ai .desc { color: rgba(255,255,255,0.85); }
        .action-card-ai .label { color: #fff; }
        .badge-new {
            display: inline-block;
            background: #ff6b6b;
            color: #fff;
            font-size: 0.6rem;
            padding: 2px 8px;
            border-radius: 20px;
            margin-left: 5px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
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
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #b02a37; }
        .btn-sm { padding: 4px 10px; font-size: 0.8rem; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .table { font-size: 0.85rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>👤 Patient Dashboard</h1>
                <p>Welcome, <span class="user"><?php echo htmlspecialchars($patient_name); ?></span></p>
            </div>
            <div>
                <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="welcome-section">
            <h2>👋 Welcome, <?php echo htmlspecialchars($patient_name); ?>!</h2>
            <p>Manage your appointments, medical records, and more.</p>
            <span class="role-badge">Patient</span>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📅</div>
                <div class="number"><?php echo count($appointments); ?></div>
                <div class="label">My Appointments</div>
            </div>
            <div class="stat-card">
                <div class="icon">📋</div>
                <div class="number"><?php echo count($records); ?></div>
                <div class="label">Medical Records</div>
            </div>
            <div class="stat-card">
                <div class="icon">💬</div>
                <div class="number"><?php echo count($messages); ?></div>
                <div class="label">Messages</div>
            </div>
            <div class="stat-card">
                <div class="icon">💊</div>
                <div class="number"><?php echo count($refills); ?></div>
                <div class="label">Refill Requests</div>
            </div>
        </div>

        <h2 style="margin-top: 30px;">⚡ Quick Actions</h2>
        <div class="grid-actions">
            <!-- AI Chat Assistant - Highlighted Action -->
            <a href="ai-final.php" class="action-card action-card-ai" target="_blank">
                <span class="icon">🤖</span>
                <span class="label">AI Health Assistant <span class="badge-new">NEW</span></span>
                <span class="desc">Ask about symptoms, get health advice</span>
            </a>
            
            <a href="appointment.php" class="action-card">
                <span class="icon">📅</span>
                <span class="label">Book Appointment</span>
                <span class="desc">Schedule a visit</span>
            </a>
            <a href="patient-portal.php" class="action-card">
                <span class="icon">📋</span>
                <span class="label">Medical Records</span>
                <span class="desc">View your records</span>
            </a>
            <a href="test-results.php" class="action-card">
                <span class="icon">🔬</span>
                <span class="label">Test Results</span>
                <span class="desc">View lab results</span>
            </a>
            <a href="contact.php" class="action-card">
                <span class="icon">💬</span>
                <span class="label">Send Message</span>
                <span class="desc">Contact your doctor</span>
            </a>
            <a href="refill.php" class="action-card">
                <span class="icon">💊</span>
                <span class="label">Request Refill</span>
                <span class="desc">Prescription refill</span>
            </a>
            <a href="profile.php" class="action-card">
                <span class="icon">⚙️</span>
                <span class="label">Profile</span>
                <span class="desc">Update your info</span>
            </a>
        </div>

        <!-- Recent Appointments -->
        <h3 class="section-title">📅 Recent Appointments</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Department</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($appointments)): ?>
                    <tr><td colspan="6" style="text-align:center;color:#888;padding:20px;">No appointments yet</td></tr>
                <?php else: ?>
                    <?php foreach (array_slice($appointments, 0, 5) as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['doctor_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($app['department'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($app['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($app['appointment_time']); ?></td>
                            <td><span class="badge badge-<?php echo $app['status'] ?? 'pending'; ?>"><?php echo ucfirst($app['status'] ?? 'Pending'); ?></span></td>
                            <td>
                                <button class="btn btn-danger btn-sm" onclick="cancelAppointment(<?php echo $app['id']; ?>)"><i class="fas fa-times"></i> Cancel</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Recent Medical Records -->
        <h3 class="section-title">📋 Recent Medical Records</h3>
        <?php if (empty($records)): ?>
            <p style="color:#888;padding:10px 0;">No medical records yet</p>
        <?php else: ?>
            <?php foreach (array_slice($records, 0, 3) as $rec): ?>
                <div class="record-card">
                    <strong><?php echo htmlspecialchars($rec['record_title']); ?></strong>
                    <span style="float:right;color:#888;font-size:0.85rem;"><?php echo htmlspecialchars($rec['record_date']); ?></span>
                    <br />
                    <small>Doctor: <?php echo htmlspecialchars($rec['doctor_name']); ?></small>
                    <br />
                    <small>Type: <?php echo htmlspecialchars($rec['record_type']); ?></small>
                    <br />
                    <button class="btn btn-primary btn-sm" onclick="viewRecord(<?php echo $rec['id']; ?>)"><i class="fas fa-eye"></i> View</button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script>
        function cancelAppointment(id) {
            if (confirm('❌ Cancel appointment #' + id + '?')) {
                window.location.href = 'cancel-appointment.php?id=' + id;
            }
        }
        function viewRecord(id) {
            window.location.href = 'view-record.php?id=' + id;
        }
    </script>
</body>
</html>
