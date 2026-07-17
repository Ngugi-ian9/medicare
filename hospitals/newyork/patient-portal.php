<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: login.php');
    exit();
}

require_once '../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);
$patient_email = $_SESSION['user_email'] ?? '';
$patient_name = $_SESSION['user_name'] ?? 'Patient';
$patient_id = $_SESSION['user_id'] ?? 0;

// Get patient's medical records
$records = [];
if ($db) {
    $stmt = $db->prepare("SELECT * FROM medical_records WHERE patient_email = ? ORDER BY record_date DESC");
    $stmt->bind_param("s", $patient_email);
    $stmt->execute();
    $records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$page_title = 'Medical Records - iCare Hospital';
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
        .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: #fff; padding: 20px 25px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .header h1 { font-size: 1.5rem; }
        .btn-back { padding: 8px 20px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; }
        .btn-back:hover { background: #5a6268; }
        .content { background: #fff; padding: 25px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .record-card { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #0077b6; transition: transform 0.3s; }
        .record-card:hover { transform: translateX(5px); }
        .record-card .title { font-size: 1.1rem; font-weight: 700; color: #1a1a2e; }
        .record-card .meta { color: #888; font-size: 0.85rem; margin: 5px 0; }
        .record-card .doctor { color: #0077b6; font-weight: 600; }
        .record-card .content { margin-top: 10px; color: #555; }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .badge-lab_report { background: #cce5ff; color: #004085; }
        .badge-xray { background: #d4edda; color: #155724; }
        .badge-prescription { background: #fff3cd; color: #856404; }
        .badge-diagnosis { background: #f8d7da; color: #721c24; }
        .badge-surgery { background: #e2e3e5; color: #383d41; }
        .badge-other { background: #f8f9fa; color: #333; }
        .btn { display: inline-block; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; border: none; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .count-badge { background: #0077b6; color: #fff; padding: 2px 10px; border-radius: 20px; font-size: 0.8rem; margin-left: 10px; }
        .no-records { text-align: center; padding: 40px; color: #888; }
        .no-records i { font-size: 3rem; color: #ddd; display: block; margin-bottom: 15px; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal-content { background: #fff; max-width: 600px; padding: 30px; border-radius: 12px; max-height: 80vh; overflow-y: auto; }
        .modal-close { float: right; font-size: 1.5rem; cursor: pointer; color: #888; }
        .modal-close:hover { color: #333; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .record-card { padding: 15px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>📋 Medical Records <span class="count-badge"><?php echo count($records); ?></span></h1></div>
            <div><a href="patient-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a></div>
        </div>
        <div class="content">
            <?php if (empty($records)): ?>
                <div class="no-records">
                    <i class="fas fa-file-medical"></i>
                    <p>No medical records found.</p>
                    <p style="font-size:0.9rem;margin-top:5px;">Your medical records will appear here once your doctor adds them.</p>
                </div>
            <?php else: ?>
                <?php foreach ($records as $rec): ?>
                    <div class="record-card">
                        <div class="title"><?php echo htmlspecialchars($rec['record_title']); ?></div>
                        <div class="meta">
                            <span class="badge badge-<?php echo $rec['record_type']; ?>"><?php echo ucfirst(str_replace('_', ' ', $rec['record_type'])); ?></span>
                            <span style="margin-left:10px;">📅 <?php echo date('M d, Y', strtotime($rec['record_date'])); ?></span>
                        </div>
                        <div class="doctor">👨‍⚕️ <?php echo htmlspecialchars($rec['doctor_name']); ?></div>
                        <div class="content">
                            <?php if ($rec['description']): ?>
                                <p><strong>Description:</strong> <?php echo htmlspecialchars($rec['description']); ?></p>
                            <?php endif; ?>
                            <?php if ($rec['diagnosis']): ?>
                                <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($rec['diagnosis']); ?></p>
                            <?php endif; ?>
                            <?php if ($rec['prescription']): ?>
                                <p><strong>Prescription:</strong> <?php echo htmlspecialchars($rec['prescription']); ?></p>
                            <?php endif; ?>
                        </div>
                        <button class="btn btn-primary" onclick="viewRecord(<?php echo $rec['id']; ?>)">View Details</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal -->
    <div id="recordModal" class="modal">
        <div class="modal-content" id="recordModalContent">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <div id="recordDetail"></div>
        </div>
    </div>

    <script>
        function viewRecord(id) {
            fetch('get-record.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const r = data.record;
                        document.getElementById('recordDetail').innerHTML = `
                            <h2>${r.record_title}</h2>
                            <p><strong>Type:</strong> ${r.record_type}</p>
                            <p><strong>Date:</strong> ${r.record_date}</p>
                            <p><strong>Doctor:</strong> ${r.doctor_name}</p>
                            ${r.description ? `<p><strong>Description:</strong> ${r.description}</p>` : ''}
                            ${r.diagnosis ? `<p><strong>Diagnosis:</strong> ${r.diagnosis}</p>` : ''}
                            ${r.prescription ? `<p><strong>Prescription:</strong> ${r.prescription}</p>` : ''}
                            ${r.notes ? `<p><strong>Notes:</strong> ${r.notes}</p>` : ''}
                        `;
                        document.getElementById('recordModal').style.display = 'flex';
                    } else {
                        alert('Error loading record');
                    }
                })
                .catch(error => alert('Error: ' + error));
        }

        function closeModal() {
            document.getElementById('recordModal').style.display = 'none';
        }

        document.getElementById('recordModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>
