<?php
// ===== START SESSION =====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===== CHECK ADMIN LOGIN =====
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../../admin-login.php');
    exit();
}

// ===== INCLUDE DATABASE =====
require_once '../../config/database.php';
require_once '../../config/functions.php';

// Get all hospitals
$hospitals = Database::getAllHospitals();

// Get stats
$total_patients = 0;
$total_doctors = 0;
$total_appointments = 0;

foreach ($hospitals as $h) {
    $total_patients += countRecords($h['slug'], 'patients');
    $total_doctors += countRecords($h['slug'], 'doctors');
    $total_appointments += countRecords($h['slug'], 'appointments');
}

$page_title = 'Central Admin Dashboard';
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
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        .header {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .header h1 { font-size: 1.8rem; }
        .header p { opacity: 0.8; margin-top: 4px; }
        .header .user-info { text-align: right; }
        .header .user-info .name { font-weight: 600; }
        .btn-logout {
            display: inline-block; padding: 8px 20px; background: #dc3545;
            color: #fff; text-decoration: none; border-radius: 6px;
            margin-top: 5px; transition: background 0.3s;
        }
        .btn-logout:hover { background: #b02a37; }
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px; margin-bottom: 30px;
        }
        .stat-card {
            background: #fff; padding: 25px; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            text-align: center;
        }
        .stat-card .number {
            font-size: 2.5rem; font-weight: 700; color: #0077b6;
        }
        .stat-card .label { color: #666; margin-top: 5px; }
        .stat-card .icon { font-size: 2rem; color: #0077b6; margin-bottom: 10px; }
        .hospital-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .hospital-card {
            background: #fff; border-radius: 12px; padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-top: 4px solid #0077b6;
        }
        .hospital-card h3 { margin-bottom: 10px; color: #1a1a2e; }
        .hospital-card p { margin: 5px 0; color: #666; }
        .hospital-card .btn-group {
            margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap;
        }
        .btn {
            display: inline-block; padding: 8px 18px; border-radius: 6px;
            text-decoration: none; font-weight: 600; font-size: 0.9rem;
            transition: all 0.3s;
        }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .btn-secondary:hover { background: #5a6268; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #1e7e34; }
        .welcome-section {
            background: #fff; padding: 20px 25px; border-radius: 12px;
            margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .welcome-section h2 { color: #1a1a2e; }
        .welcome-section p { color: #666; margin-top: 5px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .header .user-info { text-align: center; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- ===== HEADER ===== -->
        <div class="header">
            <div>
                <h1>🏥 Central Admin Dashboard</h1>
                <p>Manage all hospitals from one place</p>
            </div>
            <div class="user-info">
                <div class="name">👋 Welcome, <?php echo $_SESSION['user_name'] ?? 'Admin'; ?></div>
                <a href="../../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <!-- ===== WELCOME ===== -->
        <div class="welcome-section">
            <h2>📊 Overview</h2>
            <p>Here's what's happening across all hospitals</p>
        </div>

        <!-- ===== STATS ===== -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">🏥</div>
                <div class="number"><?php echo count($hospitals); ?></div>
                <div class="label">Total Hospitals</div>
            </div>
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
                <div class="label">Total Appointments</div>
            </div>
        </div>

        <!-- ===== HOSPITALS ===== -->
        <h2 style="margin: 30px 0 20px;">🏥 All Hospitals</h2>
        <div class="hospital-grid">
            <?php foreach ($hospitals as $h): ?>
                <div class="hospital-card" style="border-top-color: <?php echo $h['color_scheme'] ?? '#0077b6'; ?>;">
                    <h3>🏥 <?php echo $h['name']; ?></h3>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo $h['location']; ?>, <?php echo $h['country']; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo $h['phone']; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo $h['email']; ?></p>
                    <div class="btn-group">
                        <a href="../../hospitals/<?php echo $h['slug']; ?>/admin/admin-dashboard.php" class="btn btn-primary">
                            <i class="fas fa-cog"></i> Manage
                        </a>
                        <a href="../../hospitals/<?php echo $h['slug']; ?>/" class="btn btn-secondary">
                            <i class="fas fa-external-link-alt"></i> View Site
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
