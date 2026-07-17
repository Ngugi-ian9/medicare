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

$page_title = 'Settings - iCare Hospital';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = 'Settings saved successfully!';
}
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
        .btn-logout { padding: 8px 20px; background: #dc3545; color: #fff; text-decoration: none; border-radius: 6px; margin-left: 10px; }
        .btn-logout:hover { background: #b02a37; }
        .content { background: #fff; padding: 30px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .settings-card { background: #f8f9fa; padding: 25px; border-radius: 12px; }
        .settings-card h3 { color: #1a1a2e; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #e0e0e0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #1a1a2e; font-size: 0.9rem; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        .btn-save { background: #0077b6; color: #fff; padding: 10px 25px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: background 0.3s; }
        .btn-save:hover { background: #005f8a; }
        .alert { padding: 12px 20px; border-radius: 8px; margin-bottom: 15px; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .settings-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>⚙️ Settings</h1></div>
            <div>
                <a href="admin-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
                <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <?php if ($success): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="settings-grid">
                    <div class="settings-card">
                        <h3>🏥 Hospital Information</h3>
                        <div class="form-group">
                            <label>Hospital Name</label>
                            <input type="text" value="iCare Hospital" />
                        </div>
                        <div class="form-group">
                            <label>Tagline</label>
                            <input type="text" value="Your Health, Our Priority" />
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" value="(555) 123-4567" />
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="info@medicare.com" />
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" value="123 Health Lane, Wellness City" />
                        </div>
                        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save Changes</button>
                    </div>
                    <div class="settings-card">
                        <h3>⏰ Working Hours</h3>
                        <div class="form-group">
                            <label>Monday - Friday</label>
                            <input type="text" value="8:00 AM - 8:00 PM" />
                        </div>
                        <div class="form-group">
                            <label>Saturday</label>
                            <input type="text" value="9:00 AM - 5:00 PM" />
                        </div>
                        <div class="form-group">
                            <label>Sunday</label>
                            <input type="text" value="10:00 AM - 4:00 PM" />
                        </div>
                        <div class="form-group">
                            <label>Emergency</label>
                            <input type="text" value="24/7" />
                        </div>
                        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save Changes</button>
                    </div>
                    <div class="settings-card">
                        <h3>🎨 Color Theme</h3>
                        <div class="form-group">
                            <label>Primary Color</label>
                            <input type="color" value="#0077b6" />
                        </div>
                        <div class="form-group">
                            <label>Secondary Color</label>
                            <input type="color" value="#00b4d8" />
                        </div>
                        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save Changes</button>
                    </div>
                    <div class="settings-card">
                        <h3>🔐 Admin Account</h3>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" value="admin" />
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="admin@medicare.com" />
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" placeholder="Enter new password" />
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" placeholder="Confirm new password" />
                        </div>
                        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Update Account</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
