<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: login.php?redirect=appointment');
    exit();
}

require_once '../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);
$patient_email = $_SESSION['user_email'] ?? '';
$patient_name = $_SESSION['user_name'] ?? 'Patient';
$user_id = $_SESSION['user_id'] ?? 0;

// Get or create patient record
$patient_id = 0;
if ($db) {
    // Check if patient exists
    $stmt = $db->prepare("SELECT id FROM patients WHERE email = ?");
    $stmt->bind_param("s", $patient_email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $patient_id = $row['id'];
    } else {
        // Create patient record
        $stmt = $db->prepare("INSERT INTO patients (user_id, full_name, email, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iss", $user_id, $patient_name, $patient_email);
        if ($stmt->execute()) {
            $patient_id = $db->insert_id;
        }
    }
}

// If still no patient_id, try one more time with a simpler query
if ($patient_id == 0 && $db) {
    // Try to get or create using user_id
    $stmt = $db->prepare("SELECT id FROM patients WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $patient_id = $row['id'];
    } else {
        // Final attempt - insert without user_id
        $stmt = $db->prepare("INSERT IGNORE INTO patients (full_name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $patient_name, $patient_email);
        if ($stmt->execute()) {
            $patient_id = $db->insert_id;
        }
    }
}

// Get all doctors
$doctors = [];
if ($db) {
    $result = $db->query("SELECT id, full_name, specialty FROM doctors WHERE is_active = 1 ORDER BY full_name");
    if ($result) $doctors = $result->fetch_all(MYSQLI_ASSOC);
}

// Get specialties
$specialties = [];
foreach ($doctors as $d) {
    if (!in_array($d['specialty'], $specialties)) $specialties[] = $d['specialty'];
}

// Handle AJAX request for available slots
if (isset($_GET['ajax']) && $_GET['ajax'] == 'get_slots') {
    header('Content-Type: application/json');
    $doctor_id = intval($_GET['doctor_id'] ?? 0);
    $date = $_GET['date'] ?? '';
    
    $response = ['slots' => [], 'available_dates' => []];
    
    if ($doctor_id && $db) {
        // Get all available dates for this doctor
        $stmt = $db->prepare("SELECT DISTINCT available_date FROM doctor_schedule WHERE doctor_id = ? AND is_available = 1 AND available_date >= CURDATE() ORDER BY available_date");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $dates = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $response['available_dates'] = array_column($dates, 'available_date');
        
        // If date is provided, get slots for that date
        if ($date) {
            // Get doctor's schedule for that day
            $stmt = $db->prepare("SELECT * FROM doctor_schedule WHERE doctor_id = ? AND available_date = ? AND is_available = 1");
            $stmt->bind_param("is", $doctor_id, $date);
            $stmt->execute();
            $schedule = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
            // Get already booked appointments for that day
            $stmt = $db->prepare("SELECT appointment_time FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND status != 'cancelled'");
            $stmt->bind_param("is", $doctor_id, $date);
            $stmt->execute();
            $booked = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $booked_times = array_column($booked, 'appointment_time');
            
            // Generate available time slots
            $available_slots = [];
            foreach ($schedule as $slot) {
                $start = strtotime($slot['start_time']);
                $end = strtotime($slot['end_time']);
                
                while ($start < $end) {
                    $time = date('H:i:s', $start);
                    if (!in_array($time, $booked_times)) {
                        $available_slots[] = date('h:i A', $start);
                    }
                    $start = strtotime('+30 minutes', $start);
                }
            }
            
            $response['slots'] = $available_slots;
        }
    }
    
    echo json_encode($response);
    exit();
}

// Handle Appointment Booking
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {
    $doctor_id = intval($_POST['doctor_id'] ?? 0);
    $appointment_date = $_POST['appointment_date'] ?? '';
    $appointment_time_display = $_POST['appointment_time'] ?? '';
    $reason = $_POST['reason'] ?? '';
    $department = $_POST['department'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $doctor_name = $_POST['doctor_name'] ?? '';
    
    // Convert time to 24-hour format for database
    $appointment_time = date('H:i:s', strtotime($appointment_time_display));
    
    if ($doctor_id && $appointment_date && $appointment_time && $patient_id > 0) {
        // Check if slot is still available
        $check = $db->prepare("SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled'");
        $check->bind_param("iss", $doctor_id, $appointment_date, $appointment_time);
        $check->execute();
        $count = $check->get_result()->fetch_assoc()['total'];
        
        if ($count > 0) {
            $error = "⚠️ This time slot is already booked. Please select another time.";
        } else {
            // Insert appointment with patient_id
            $stmt = $db->prepare("INSERT INTO appointments (patient_id, patient_name, patient_email, patient_phone, department, doctor_id, doctor_name, appointment_date, appointment_time, reason, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->bind_param("issssissss", $patient_id, $patient_name, $patient_email, $phone, $department, $doctor_id, $doctor_name, $appointment_date, $appointment_time, $reason);
            if ($stmt->execute()) {
                $message = "✅ Appointment booked successfully! Doctor and Admin will be notified.";
            } else {
                $error = "❌ Error booking appointment: " . $stmt->error;
            }
        }
    } else {
        $error = "⚠️ Please select a doctor, date, and time.";
    }
}

$page_title = 'Book Appointment - iCare Hospital';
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
        .time-slots { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 10px; margin-top: 10px; }
        .time-slot { padding: 10px; background: #e8f4fd; border: 2px solid #0077b6; border-radius: 6px; text-align: center; cursor: pointer; transition: all 0.3s; color: #0077b6; font-weight: 600; }
        .time-slot:hover { background: #0077b6; color: #fff; }
        .time-slot.selected { background: #0077b6; color: #fff; }
        .time-slot.booked { background: #f8d7da; color: #721c24; border-color: #dc3545; cursor: not-allowed; opacity: 0.6; }
        .time-slot.unavailable { background: #e2e3e5; color: #6c757d; border-color: #6c757d; cursor: not-allowed; opacity: 0.5; }
        .loading { text-align: center; padding: 20px; color: #888; }
        .spinner { display: inline-block; width: 20px; height: 20px; border: 3px solid #f3f3f3; border-top: 3px solid #0077b6; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .patient-badge { background: #d4edda; color: #155724; padding: 2px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; margin-left: 10px; }
        .slot-info { font-size: 0.8rem; color: #888; margin-top: 5px; }
        .available-dates { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
        .available-date { padding: 6px 14px; background: #e8f4fd; border: 1px solid #0077b6; border-radius: 20px; cursor: pointer; font-size: 0.85rem; }
        .available-date:hover { background: #0077b6; color: #fff; }
        .available-date.selected { background: #0077b6; color: #fff; }
        .no-slots-message { padding: 20px; background: #fff3cd; border-radius: 8px; color: #856404; text-align: center; border-left: 4px solid #ffc107; }
        .suggestion-dates { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-top: 10px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .form-row { grid-template-columns: 1fr; }
            .time-slots { grid-template-columns: repeat(3, 1fr); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>📅 Book Appointment <span class="patient-badge">Patient</span></h1></div>
            <div><a href="patient-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a></div>
        </div>
        <div class="content">
            <?php if ($message): ?><div class="message message-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="message message-error"><?php echo $error; ?></div><?php endif; ?>

            <form method="POST" action="" id="appointmentForm">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" value="<?php echo htmlspecialchars($patient_name); ?>" readonly />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($patient_email); ?>" readonly />
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" placeholder="(555) 123-4567" required />
                    </div>
                    <div class="form-group">
                        <label>Department / Specialty</label>
                        <select id="specialtyFilter" onchange="filterDoctors()">
                            <option value="">All Specialties</option>
                            <?php foreach ($specialties as $s): ?>
                                <option value="<?php echo $s; ?>"><?php echo $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Preferred Doctor *</label>
                    <select name="doctor_id" id="doctorSelect" required onchange="onDoctorChange()">
                        <option value="">Select a Doctor</option>
                        <?php foreach ($doctors as $d): ?>
                            <option value="<?php echo $d['id']; ?>" data-specialty="<?php echo $d['specialty']; ?>">
                                <?php echo htmlspecialchars($d['full_name']); ?> (<?php echo $d['specialty']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="doctor_name" id="doctorName" />
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Appointment Date *</label>
                        <input type="date" name="appointment_date" id="appointmentDate" required onchange="loadTimeSlots()" min="<?php echo date('Y-m-d'); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Available Time Slots</label>
                        <div id="timeSlotsContainer">
                            <div class="loading">Please select a doctor</div>
                        </div>
                        <input type="hidden" name="appointment_time" id="selectedTime" required />
                        <div class="slot-info" id="slotInfo"></div>
                        <div id="availableDatesContainer" style="margin-top:10px;"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Reason for Visit *</label>
                    <textarea name="reason" rows="3" placeholder="Describe your symptoms or reason for visit..." required></textarea>
                </div>
                <button type="submit" name="book_appointment" class="btn-submit">✅ Book Appointment</button>
            </form>
        </div>
    </div>

    <script>
        function filterDoctors() {
            const specialty = document.getElementById('specialtyFilter').value;
            const options = document.querySelectorAll('#doctorSelect option');
            options.forEach(opt => {
                if (opt.value === '') return;
                const spec = opt.dataset.specialty;
                opt.style.display = (specialty === '' || spec === specialty) ? 'block' : 'none';
            });
            document.getElementById('doctorSelect').value = '';
            document.getElementById('timeSlotsContainer').innerHTML = '<div class="loading">Please select a doctor</div>';
            document.getElementById('slotInfo').innerHTML = '';
            document.getElementById('availableDatesContainer').innerHTML = '';
        }

        function onDoctorChange() {
            const doctorId = document.getElementById('doctorSelect').value;
            const dateInput = document.getElementById('appointmentDate');
            
            const selected = document.getElementById('doctorSelect');
            document.getElementById('doctorName').value = selected.options[selected.selectedIndex]?.text || '';
            
            if (!doctorId) {
                document.getElementById('timeSlotsContainer').innerHTML = '<div class="loading">Please select a doctor</div>';
                document.getElementById('slotInfo').innerHTML = '';
                document.getElementById('availableDatesContainer').innerHTML = '';
                return;
            }
            
            if (!dateInput.value) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.value = today;
            }
            
            loadTimeSlots();
        }

        function loadTimeSlots() {
            const doctorId = document.getElementById('doctorSelect').value;
            const date = document.getElementById('appointmentDate').value;
            const container = document.getElementById('timeSlotsContainer');
            const info = document.getElementById('slotInfo');
            const datesContainer = document.getElementById('availableDatesContainer');
            
            if (!doctorId || !date) {
                container.innerHTML = '<div class="loading">Please select a doctor and date</div>';
                info.innerHTML = '';
                datesContainer.innerHTML = '';
                return;
            }
            
            container.innerHTML = '<div class="loading"><span class="spinner"></span> Checking availability...</div>';
            info.innerHTML = '';
            datesContainer.innerHTML = '';
            
            fetch('appointment.php?ajax=get_slots&doctor_id=' + doctorId + '&date=' + date)
                .then(response => response.json())
                .then(data => {
                    if (data.available_dates && data.available_dates.length > 0) {
                        let datesHtml = '<div style="font-size:0.85rem;color:#666;margin-bottom:5px;">📅 Available Dates:</div><div class="available-dates">';
                        data.available_dates.forEach(d => {
                            const formattedDate = new Date(d + 'T00:00:00').toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
                            const isSelected = d === date;
                            datesHtml += `<div class="available-date ${isSelected ? 'selected' : ''}" onclick="selectDate('${d}')">${formattedDate}</div>`;
                        });
                        datesHtml += '</div>';
                        datesContainer.innerHTML = datesHtml;
                    } else {
                        datesContainer.innerHTML = '<div style="font-size:0.85rem;color:#888;">No available dates for this doctor.</div>';
                    }
                    
                    if (data.slots && data.slots.length > 0) {
                        let html = '<div class="time-slots">';
                        data.slots.forEach(slot => {
                            html += `<div class="time-slot" onclick="selectTimeSlot(this, '${slot}')">${slot}</div>`;
                        });
                        html += '</div>';
                        container.innerHTML = html;
                        info.innerHTML = '<i class="fas fa-info-circle"></i> Click on a time slot to select it';
                        document.getElementById('selectedTime').value = '';
                    } else {
                        let suggestionHtml = `
                            <div class="no-slots-message">
                                <i class="fas fa-calendar-times" style="font-size:1.5rem;display:block;margin-bottom:8px;"></i>
                                <strong>No available slots for this date.</strong>
                                <div class="suggestion">
                                    <i class="fas fa-lightbulb"></i> Try selecting a different date below:
                                </div>
                                <div class="suggestion-dates">
                        `;
                        
                        if (data.available_dates && data.available_dates.length > 0) {
                            const altDates = data.available_dates.filter(d => d !== date).slice(0, 5);
                            if (altDates.length > 0) {
                                altDates.forEach(d => {
                                    const formattedDate = new Date(d + 'T00:00:00').toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
                                    suggestionHtml += `<div class="available-date" onclick="selectDate('${d}')">${formattedDate}</div>`;
                                });
                            } else {
                                suggestionHtml += `<span style="color:#888;font-size:0.9rem;">No other dates available</span>`;
                            }
                        } else {
                            suggestionHtml += `<span style="color:#888;font-size:0.9rem;">No dates available for this doctor</span>`;
                        }
                        
                        suggestionHtml += `
                                </div>
                            </div>
                        `;
                        container.innerHTML = suggestionHtml;
                        info.innerHTML = '';
                        document.getElementById('selectedTime').value = '';
                    }
                })
                .catch(error => {
                    container.innerHTML = '<div style="padding:15px;background:#f8d7da;border-radius:6px;color:#721c24;text-align:center;border-left:4px solid #dc3545;">❌ Error loading available slots. Please try again.</div>';
                    info.innerHTML = '';
                });
        }

        function selectDate(date) {
            document.getElementById('appointmentDate').value = date;
            loadTimeSlots();
        }

        function selectTimeSlot(element, time) {
            document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
            element.classList.add('selected');
            document.getElementById('selectedTime').value = time;
            document.getElementById('slotInfo').innerHTML = '<i class="fas fa-check-circle" style="color:#28a745;"></i> Selected: <strong>' + time + '</strong>';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('appointmentDate');
            const today = new Date().toISOString().split('T')[0];
            dateInput.setAttribute('min', today);
            
            if (document.getElementById('doctorSelect').value) {
                onDoctorChange();
            }
        });
    </script>
</body>
</html>
