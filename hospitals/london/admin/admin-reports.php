<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check admin access
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'Reports - iCare Hospital';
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
        .report-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .report-card { background: #f8f9fa; padding: 25px; border-radius: 12px; text-align: center; }
        .report-card .number { font-size: 2.5rem; font-weight: 700; color: #0077b6; }
        .report-card .label { color: #666; margin-top: 5px; }
        .report-card .icon { font-size: 2rem; color: #0077b6; margin-bottom: 10px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th { background: #f8f9fa; text-align: left; padding: 12px; border-bottom: 2px solid #e0e0e0; }
        .table td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
        .table tr:hover { background: #f8f9fa; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; border: none; cursor: pointer; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #1e7e34; }
        .export-bar { display: flex; gap: 15px; margin: 20px 0; flex-wrap: wrap; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>📊 Reports & Analytics</h1></div>
            <div>
                <a href="admin-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
                <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <div class="report-grid">
                <div class="report-card">
                    <div class="icon">👤</div>
                    <div class="number">156</div>
                    <div class="label">Total Patients</div>
                </div>
                <div class="report-card">
                    <div class="icon">👨‍⚕️</div>
                    <div class="number">12</div>
                    <div class="label">Total Doctors</div>
                </div>
                <div class="report-card">
                    <div class="icon">📅</div>
                    <div class="number">342</div>
                    <div class="label">Total Appointments</div>
                </div>
                <div class="report-card">
                    <div class="icon">⭐</div>
                    <div class="number">4.8</div>
                    <div class="label">Average Rating</div>
                </div>
            </div>

            <div class="export-bar">
                <button class="btn btn-primary" onclick="alert('📊 Exporting Patients report...')"><i class="fas fa-file-csv"></i> Export Patients</button>
                <button class="btn btn-success" onclick="alert('📊 Exporting Appointments report...')"><i class="fas fa-file-csv"></i> Export Appointments</button>
                <button class="btn btn-primary" onclick="alert('📊 Exporting Doctors report...')"><i class="fas fa-file-csv"></i> Export Doctors</button>
            </div>

            <h3 style="margin: 20px 0 15px;">📈 Monthly Appointments</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Appointments</th>
                        <th>Confirmed</th>
                        <th>Cancelled</th>
                        <th>Completion Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>January</td><td>45</td><td>38</td><td>7</td><td>84%</td></tr>
                    <tr><td>February</td><td>52</td><td>42</td><td>10</td><td>81%</td></tr>
                    <tr><td>March</td><td>58</td><td>48</td><td>10</td><td>83%</td></tr>
                    <tr><td>April</td><td>62</td><td>52</td><td>10</td><td>84%</td></tr>
                    <tr><td>May</td><td>55</td><td>45</td><td>10</td><td>82%</td></tr>
                    <tr><td>June</td><td>70</td><td>60</td><td>10</td><td>86%</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
