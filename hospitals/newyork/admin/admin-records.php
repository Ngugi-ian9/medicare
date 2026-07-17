<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);

$records = [];
if ($db) {
    $result = $db->query("SELECT * FROM medical_records ORDER BY created_at DESC");
    if ($result) $records = $result->fetch_all(MYSQLI_ASSOC);
}

$page_title = 'Medical Records - Admin';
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
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #b02a37; }
        .btn-sm { padding: 4px 10px; font-size: 0.8rem; }
        .count-badge { background: #0077b6; color: #fff; padding: 2px 10px; border-radius: 20px; font-size: 0.8rem; margin-left: 10px; }
        .actions { display: flex; gap: 5px; flex-wrap: wrap; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .table { font-size: 0.85rem; }
            .table th, .table td { padding: 8px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>📋 Medical Records <span class="count-badge"><?php echo count($records); ?></span></h1></div>
            <div>
                <a href="admin-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
                <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <table class="table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr><td colspan="6" style="text-align:center;color:#888;padding:30px;">No medical records found</td></tr>
                    <?php else: ?>
                        <?php foreach ($records as $rec): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($rec['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($rec['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($rec['record_title']); ?></td>
                                <td><span class="badge badge-<?php echo $rec['record_type']; ?>"><?php echo ucfirst(str_replace('_', ' ', $rec['record_type'])); ?></span></td>
                                <td><?php echo htmlspecialchars($rec['record_date']); ?></td>
                                <td class="actions">
                                    <button class="btn btn-primary btn-sm" onclick="viewRecord(<?php echo $rec['id']; ?>)"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-danger btn-sm" onclick="if(confirm('Delete this record?')) deleteRecord(<?php echo $rec['id']; ?>)"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        function viewRecord(id) {
            window.location.href = 'view-record.php?id=' + id;
        }
        function deleteRecord(id) {
            if (confirm('Delete this record?')) {
                fetch('admin-api.php?action=delete_record&id=' + id)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ Record deleted!');
                            location.reload();
                        } else {
                            alert('❌ Error: ' + data.message);
                        }
                    });
            }
        }
    </script>
</body>
</html>
