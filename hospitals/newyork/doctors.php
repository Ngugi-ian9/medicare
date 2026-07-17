<?php
session_start();
require_once '../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);
$doctors = [];

if ($db) {
    $result = $db->query("SELECT * FROM doctors WHERE is_active = 1 ORDER BY rating DESC");
    if ($result) $doctors = $result->fetch_all(MYSQLI_ASSOC);
}

$page_title = 'Our Doctors - iCare Hospital';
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
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: #fff; padding: 20px 25px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .header h1 { font-size: 1.5rem; }
        .btn-back { padding: 8px 20px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; }
        .btn-back:hover { background: #5a6268; }
        .content { background: #fff; padding: 25px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .doctor-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
        .doctor-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border: 1px solid #eee; transition: transform 0.3s; }
        .doctor-card:hover { transform: translateY(-5px); box-shadow: 0 6px 20px rgba(0,0,0,0.12); }
        .doctor-card .info { padding: 20px; text-align: center; }
        .doctor-card .avatar { width: 80px; height: 80px; border-radius: 50%; background: #0077b6; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 700; margin: 0 auto 10px; }
        .doctor-card .name { font-size: 1.2rem; font-weight: 700; color: #1a1a2e; }
        .doctor-card .specialty { color: #0077b6; font-weight: 600; font-size: 0.95rem; }
        .doctor-card .details { color: #666; font-size: 0.85rem; margin-top: 5px; }
        .doctor-card .rating { color: #f4c542; margin-top: 8px; }
        .doctor-card .btn { display: inline-block; padding: 8px 20px; background: #0077b6; color: #fff; border-radius: 25px; text-decoration: none; font-size: 0.9rem; font-weight: 600; margin-top: 10px; transition: background 0.3s; }
        .doctor-card .btn:hover { background: #005f8a; }
        .count-badge { background: #0077b6; color: #fff; padding: 2px 10px; border-radius: 20px; font-size: 0.8rem; margin-left: 10px; }
        .no-doctors { text-align: center; padding: 40px; color: #888; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .doctor-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>👨‍⚕️ Our Doctors <span class="count-badge"><?php echo count($doctors); ?></span></h1></div>
            <div><a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Home</a></div>
        </div>
        <div class="content">
            <?php if (empty($doctors)): ?>
                <div class="no-doctors">
                    <i class="fas fa-user-md" style="font-size: 3rem; color: #ccc;"></i>
                    <p style="margin-top: 10px;">No doctors available at the moment.</p>
                </div>
            <?php else: ?>
                <div class="doctor-grid">
                    <?php foreach ($doctors as $d): ?>
                        <div class="doctor-card">
                            <div class="info">
                                <div class="avatar"><?php echo substr($d['full_name'], 4, 1) ?: substr($d['full_name'], 0, 1); ?></div>
                                <div class="name"><?php echo $d['full_name']; ?></div>
                                <div class="specialty"><?php echo $d['specialty']; ?></div>
                                <div class="details"><?php echo $d['experience']; ?> years experience</div>
                                <div class="details"><?php echo $d['education'] ?? 'Board Certified'; ?></div>
                                <div class="rating"><?php echo str_repeat('⭐', round($d['rating'] ?? 0)); ?> <?php echo $d['rating'] ?? '4.0'; ?></div>
                                <a href="appointment.php?doctor=<?php echo $d['id']; ?>" class="btn">Book Appointment</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
