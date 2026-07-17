<?php
session_start();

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

// If no doctor found, create one
if ($doctor_id == 0 && $db) {
    $stmt = $db->prepare("INSERT INTO doctors (user_id, full_name, email, specialty, is_active) VALUES (?, ?, ?, 'General', 1)");
    $stmt->bind_param("iss", $user_id, $doctor_name, $doctor_email);
    if ($stmt->execute()) {
        $doctor_id = $db->insert_id;
    }
}

$action = $_GET['action'] ?? 'dashboard';
$message = '';
$error = '';

// Handle Schedule Form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_schedule'])) {
    $available_date = $_POST['available_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    
    if ($available_date && $start_time && $end_time) {
        $check = $db->prepare("SELECT COUNT(*) as total FROM doctor_schedule WHERE doctor_id = ? AND available_date = ?");
        $check->bind_param("is", $doctor_id, $available_date);
        $check->execute();
        $count = $check->get_result()->fetch_assoc()['total'];
        
        if ($count >= 7) {
            $error = "⚠️ Max 7 slots per day!";
        } else {
            $stmt = $db->prepare("INSERT INTO doctor_schedule (doctor_id, available_date, start_time, end_time) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $doctor_id, $available_date, $start_time, $end_time);
            if ($stmt->execute()) {
                $message = "✅ Schedule slot added!";
            } else {
                $error = "❌ Error: " . $stmt->error;
            }
        }
    } else {
        $error = "⚠️ Please fill all fields.";
    }
}

// Handle Delete Schedule
if (isset($_GET['delete_slot'])) {
    $slot_id = intval($_GET['delete_slot']);
    $stmt = $db->prepare("DELETE FROM doctor_schedule WHERE id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $slot_id, $doctor_id);
    if ($stmt->execute()) $message = "✅ Slot deleted!";
}

// Handle Toggle Schedule
if (isset($_GET['toggle_slot'])) {
    $slot_id = intval($_GET['toggle_slot']);
    $stmt = $db->prepare("UPDATE doctor_schedule SET is_available = NOT is_available WHERE id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $slot_id, $doctor_id);
    if ($stmt->execute()) $message = "✅ Availability toggled!";
}

// Handle Medical Record Addition/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_record'])) {
    $patient_id = intval($_POST['patient_id']);
    $record_title = $_POST['record_title'] ?? '';
    $record_type = $_POST['record_type'] ?? 'other';
    $description = $_POST['description'] ?? '';
    $diagnosis = $_POST['diagnosis'] ?? '';
    $prescription = $_POST['prescription'] ?? '';
    $record_date = $_POST['record_date'] ?? date('Y-m-d');
    
    // Get patient name
    $p_result = $db->query("SELECT full_name, email FROM patients WHERE id = $patient_id");
    $patient = $p_result->fetch_assoc();
    $patient_name = $patient['full_name'] ?? 'Patient';
    $patient_email = $patient['email'] ?? '';
    
    if ($patient_id && $record_title) {
        $stmt = $db->prepare("INSERT INTO medical_records (patient_id, patient_email, doctor_id, patient_name, doctor_name, record_title, record_type, description, diagnosis, prescription, record_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isississsss", $patient_id, $patient_email, $doctor_id, $patient_name, $doctor_name, $record_title, $record_type, $description, $diagnosis, $prescription, $record_date);
        if ($stmt->execute()) {
            $message = "✅ Medical record added!";
        } else {
            $error = "❌ Error: " . $stmt->error;
        }
    } else {
        $error = "⚠️ Please fill required fields.";
    }
}

// Handle Delete Record
if (isset($_GET['delete_record'])) {
    $record_id = intval($_GET['delete_record']);
    $stmt = $db->prepare("DELETE FROM medical_records WHERE id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $record_id, $doctor_id);
    if ($stmt->execute()) $message = "✅ Record deleted!";
}

// Get all data
$patients = [];
$appointments = [];
$records = [];
$schedule = [];
$schedule_by_date = [];
$all_patients = [];

if ($db && $doctor_id > 0) {
    // Get appointments
    $stmt = $db->prepare("SELECT a.*, p.id as patient_id, p.full_name as patient_name, p.email, p.phone 
                          FROM appointments a 
                          LEFT JOIN patients p ON a.patient_id = p.id 
                          WHERE a.doctor_id = ? 
                          ORDER BY a.appointment_date DESC, a.appointment_time DESC");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Get patients - ALL patients who have appointments with this doctor
    $patient_ids = [];
    foreach ($appointments as $app) {
        if ($app['patient_id']) $patient_ids[] = $app['patient_id'];
    }
    $patient_ids = array_unique($patient_ids);
    
    if (!empty($patient_ids)) {
        $ids = implode(',', $patient_ids);
        $result = $db->query("SELECT * FROM patients WHERE id IN ($ids)");
        if ($result) {
            $patients = $result->fetch_all(MYSQLI_ASSOC);
            $all_patients = $patients;
        }
        
        // Get records for these patients
        $result = $db->query("SELECT * FROM medical_records WHERE patient_id IN ($ids) ORDER BY record_date DESC");
        if ($result) $records = $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Get schedule
    $result = $db->query("SELECT * FROM doctor_schedule WHERE doctor_id = $doctor_id ORDER BY available_date ASC, start_time ASC");
    if ($result) {
        $schedule = $result->fetch_all(MYSQLI_ASSOC);
        foreach ($schedule as $slot) {
            $date = $slot['available_date'];
            if (!isset($schedule_by_date[$date])) $schedule_by_date[$date] = [];
            $schedule_by_date[$date][] = $slot;
        }
    }
    
    // Get messages
    $result = $db->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
    $messages = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

$page_title = 'Doctor Panel - iCare Hospital';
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
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th { background: #f8f9fa; text-align: left; padding: 12px; border-bottom: 2px solid #e0e0e0; }
        .table td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
        .table tr:hover { background: #f8f9fa; }
        .btn { display: inline-block; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; border: none; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #1e7e34; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #b02a37; }
        .btn-warning { background: #ffc107; color: #333; }
        .btn-warning:hover { background: #e0a800; }
        .btn-sm { padding: 4px 10px; font-size: 0.8rem; }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .badge-confirmed { background: #d4edda; color: #155724; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-completed { background: #cce5ff; color: #004085; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .badge-available { background: #d4edda; color: #155724; }
        .badge-unavailable { background: #f8d7da; color: #721c24; }
        .record-card { background: #f8f9fa; padding: 15px 20px; border-radius: 8px; margin-bottom: 10px; border-left: 4px solid #0077b6; }
        .schedule-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px; margin-top: 15px; }
        .schedule-day { background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #ddd; }
        .schedule-day .date-header { font-weight: 700; color: #1a1a2e; font-size: 1.1rem; border-bottom: 2px solid #0077b6; padding-bottom: 8px; margin-bottom: 10px; }
        .schedule-day .slot-count { font-size: 0.8rem; color: #666; }
        .schedule-slot { display: flex; justify-content: space-between; align-items: center; padding: 8px 10px; background: #fff; border-radius: 6px; margin-bottom: 5px; border: 1px solid #eee; }
        .schedule-slot .time { font-weight: 500; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #1a1a2e; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; }
        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .section-title { margin: 20px 0 15px; color: #1a1a2e; font-size: 1.2rem; border-bottom: 2px solid #e0e0e0; padding-bottom: 10px; }
        .actions { display: flex; gap: 5px; flex-wrap: wrap; }
        .message { padding: 12px 20px; border-radius: 8px; margin-bottom: 15px; }
        .message-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .message-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .count-badge { background: #0077b6; color: #fff; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; margin-left: 5px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .table { font-size: 0.85rem; }
            .table th, .table td { padding: 8px; }
            .form-row { grid-template-columns: 1fr; }
            .form-row-2 { grid-template-columns: 1fr; }
            .schedule-grid { grid-template-columns: 1fr; }
            .actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>👨‍⚕️ <?php echo ucfirst($action); ?></h1></div>
            <div>
                <a href="doctor-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <?php if ($message): ?><div class="message message-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="message message-error"><?php echo $error; ?></div><?php endif; ?>

            <?php if ($action === 'schedule'): ?>
                <h2>⏰ My Schedule</h2>
                <p style="color:#666;margin-bottom:15px;">Add up to <strong>7 time slots per day</strong> for patient appointments.</p>
                
                <form method="POST" style="background:#f8f9fa;padding:20px;border-radius:8px;margin-bottom:20px;">
                    <h3>➕ Add New Schedule Slot</h3>
                    <div class="form-row">
                        <div class="form-group"><label>Date</label><input type="date" name="available_date" required /></div>
                        <div class="form-group"><label>Start Time</label><input type="time" name="start_time" required /></div>
                        <div class="form-group"><label>End Time</label><input type="time" name="end_time" required /></div>
                    </div>
                    <button type="submit" name="add_schedule" class="btn btn-primary"><i class="fas fa-plus"></i> Add Slot</button>
                </form>

                <div class="schedule-grid">
                    <?php foreach ($schedule_by_date as $date => $slots): ?>
                        <div class="schedule-day">
                            <div class="date-header">
                                <?php echo date('l, M d, Y', strtotime($date)); ?>
                                <span class="slot-count">(<?php echo count($slots); ?> / 7 slots)</span>
                            </div>
                            <?php foreach ($slots as $slot): ?>
                                <div class="schedule-slot">
                                    <span class="time"><?php echo date('h:i A', strtotime($slot['start_time'])); ?> - <?php echo date('h:i A', strtotime($slot['end_time'])); ?></span>
                                    <span>
                                        <span class="badge badge-<?php echo $slot['is_available'] ? 'available' : 'unavailable'; ?>">
                                            <?php echo $slot['is_available'] ? 'Available' : 'Unavailable'; ?>
                                        </span>
                                        <a href="?action=schedule&toggle_slot=<?php echo $slot['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-toggle-<?php echo $slot['is_available'] ? 'on' : 'off'; ?>"></i></a>
                                        <a href="?action=schedule&delete_slot=<?php echo $slot['id']; ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($schedule)): ?>
                        <p style="color:#888;padding:20px 0;">No schedule slots added yet.</p>
                    <?php endif; ?>
                </div>

            <?php elseif ($action === 'patients'): ?>
                <h2>👤 My Patients <span class="count-badge"><?php echo count($patients); ?></span></h2>
                <table class="table">
                    <thead><tr><th>Patient</th><th>Email</th><th>Phone</th><th>Appointments</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php if (empty($patients)): ?>
                            <tr><td colspan="5" style="text-align:center;color:#888;padding:30px;">No patients yet</td></tr>
                        <?php else: ?>
                            <?php foreach ($patients as $p): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($p['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($p['email']); ?></td>
                                    <td><?php echo htmlspecialchars($p['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo count(array_filter($appointments, function($a) use ($p) { return $a['patient_id'] == $p['id']; })); ?></td>
                                    <td><button class="btn btn-primary" onclick="viewPatient(<?php echo $p['id']; ?>)"><i class="fas fa-eye"></i></button></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

            <?php elseif ($action === 'appointments'): ?>
                <h2>📅 My Appointments <span class="count-badge"><?php echo count($appointments); ?></span></h2>
                <table class="table">
                    <thead><tr><th>Patient</th><th>Reason</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php if (empty($appointments)): ?>
                            <tr><td colspan="6" style="text-align:center;color:#888;padding:30px;">No appointments</td></tr>
                        <?php else: ?>
                            <?php foreach ($appointments as $app): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($app['patient_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($app['reason'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($app['appointment_date']); ?></td>
                                    <td><?php echo htmlspecialchars($app['appointment_time']); ?></td>
                                    <td><span class="badge badge-<?php echo $app['status'] ?? 'pending'; ?>"><?php echo ucfirst($app['status'] ?? 'Pending'); ?></span></td>
                                    <td class="actions">
                                        <button class="btn btn-success" onclick="confirmAppointment(<?php echo $app['id']; ?>)"><i class="fas fa-check"></i></button>
                                        <button class="btn btn-danger" onclick="cancelAppointment(<?php echo $app['id']; ?>)"><i class="fas fa-times"></i></button>
                                        <button class="btn btn-primary" onclick="viewAppointment(<?php echo $app['id']; ?>)"><i class="fas fa-eye"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

            <?php elseif ($action === 'records'): ?>
                <h2>📋 Medical Records <span class="count-badge"><?php echo count($records); ?></span></h2>
                
                <h3>➕ Add New Record</h3>
                <form method="POST" style="background:#f8f9fa;padding:20px;border-radius:8px;margin-bottom:20px;">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Patient *</label>
                            <select name="patient_id" required>
                                <option value="">Select Patient</option>
                                <?php foreach ($all_patients as $p): ?>
                                    <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['full_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($all_patients)): ?>
                                <p style="color:#ff6b6b;font-size:0.85rem;margin-top:5px;">
                                    <i class="fas fa-exclamation-circle"></i> No patients available. Patients must book appointments first.
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label>Record Title *</label>
                            <input type="text" name="record_title" placeholder="e.g., Annual Checkup" required />
                        </div>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Record Type</label>
                            <select name="record_type">
                                <option value="diagnosis">Diagnosis</option>
                                <option value="lab_report">Lab Report</option>
                                <option value="prescription">Prescription</option>
                                <option value="xray">X-Ray</option>
                                <option value="surgery">Surgery</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Record Date</label>
                            <input type="date" name="record_date" value="<?php echo date('Y-m-d'); ?>" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="2" placeholder="Brief description..."></textarea>
                    </div>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Diagnosis</label>
                            <input type="text" name="diagnosis" placeholder="Diagnosis" />
                        </div>
                        <div class="form-group">
                            <label>Prescription</label>
                            <input type="text" name="prescription" placeholder="Prescription" />
                        </div>
                    </div>
                    <button type="submit" name="add_record" class="btn btn-success"><i class="fas fa-plus"></i> Add Record</button>
                </form>

                <h3>📋 Existing Records</h3>
                <?php if (empty($records)): ?>
                    <p style="color:#888;">No medical records yet</p>
                <?php else: ?>
                    <?php foreach ($records as $rec): ?>
                        <div class="record-card">
                            <strong><?php echo htmlspecialchars($rec['record_title']); ?></strong>
                            <span style="float:right;color:#888;font-size:0.85rem;"><?php echo htmlspecialchars($rec['record_date']); ?></span>
                            <br />
                            <small>Patient: <?php echo htmlspecialchars($rec['patient_name']); ?></small>
                            <br />
                            <small>Type: <?php echo htmlspecialchars($rec['record_type']); ?></small>
                            <br />
                            <small>Diagnosis: <?php echo htmlspecialchars($rec['diagnosis'] ?? 'N/A'); ?></small>
                            <br />
                            <button class="btn btn-primary" onclick="viewRecord(<?php echo $rec['id']; ?>)">View</button>
                            <button class="btn btn-warning" onclick="editRecord(<?php echo $rec['id']; ?>)">Edit</button>
                            <button class="btn btn-danger" onclick="if(confirm('Delete this record?')) window.location.href='?action=records&delete_record=<?php echo $rec['id']; ?>'">Delete</button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php elseif ($action === 'messages'): ?>
                <h2>💬 Messages</h2>
                <table class="table">
                    <thead><tr><th>From</th><th>Subject</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php if (empty($messages)): ?>
                            <tr><td colspan="5" style="text-align:center;color:#888;padding:30px;">No messages</td></tr>
                        <?php else: ?>
                            <?php foreach ($messages as $m): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($m['name']); ?></td>
                                    <td><?php echo htmlspecialchars($m['subject']); ?></td>
                                    <td><?php echo htmlspecialchars($m['created_at']); ?></td>
                                    <td><span class="badge badge-<?php echo $m['status'] ?? 'unread'; ?>"><?php echo ucfirst($m['status'] ?? 'Unread'); ?></span></td>
                                    <td>
                                        <button class="btn btn-primary" onclick="viewMessage(<?php echo $m['id']; ?>)"><i class="fas fa-eye"></i></button>
                                        <button class="btn btn-success" onclick="replyMessage(<?php echo $m['id']; ?>)"><i class="fas fa-reply"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

            <?php elseif ($action === 'profile'): ?>
                <h2>⚙️ My Profile</h2>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:20px;">
                    <div><strong>Name:</strong> <?php echo htmlspecialchars($doctor_name); ?></div>
                    <div><strong>Email:</strong> <?php echo htmlspecialchars($doctor_email); ?></div>
                    <div><strong>Role:</strong> Doctor</div>
                    <div><strong>Patients:</strong> <?php echo count($patients); ?></div>
                    <div><strong>Appointments:</strong> <?php echo count($appointments); ?></div>
                    <div><strong>Schedule Slots:</strong> <?php echo count($schedule); ?></div>
                </div>
                <br />
                <button class="btn btn-primary" onclick="alert('✏️ Edit profile coming soon!')"><i class="fas fa-edit"></i> Edit Profile</button>

            <?php else: ?>
                <h2>📊 Dashboard</h2>
                <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:15px; margin-top:20px;">
                    <a href="doctor.php?action=patients" class="btn btn-primary" style="text-align:center;padding:15px;">👤 Patients</a>
                    <a href="doctor.php?action=appointments" class="btn btn-success" style="text-align:center;padding:15px;">📅 Appointments</a>
                    <a href="doctor.php?action=schedule" class="btn btn-warning" style="text-align:center;padding:15px;">⏰ Schedule</a>
                    <a href="doctor.php?action=records" class="btn btn-primary" style="text-align:center;padding:15px;">📋 Records</a>
                </div>
            <?php endif; ?>

            <div style="margin-top:20px;">
                <a href="doctor-dashboard.php" class="btn btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        function viewPatient(id) { alert('👤 Viewing Patient #' + id); }
        function confirmAppointment(id) { if(confirm('Confirm appointment #' + id + '?')) { alert('✅ Confirmed!'); location.reload(); } }
        function cancelAppointment(id) { if(confirm('Cancel appointment #' + id + '?')) { alert('❌ Cancelled!'); location.reload(); } }
        function viewAppointment(id) { alert('📅 Appointment #' + id); }
        function viewRecord(id) { alert('📋 Record #' + id); }
        function editRecord(id) { alert('✏️ Editing Record #' + id); }
        function viewMessage(id) { alert('💬 Message #' + id); }
        function replyMessage(id) { alert('💬 Reply to message #' + id); }
    </script>
</body>
</html>
