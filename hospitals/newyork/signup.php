<?php
// Start session only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../config/database.php';
require_once '../../config/functions.php';

$error = '';
$success = '';
$hospitals = Database::getAllHospitals();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $user_type = $_POST['user_type'] ?? 'patient';
    $hospital_id = !empty($_POST['hospital_id']) ? intval($_POST['hospital_id']) : 1;
    $specialty = trim($_POST['specialty'] ?? 'General');
    $experience = intval($_POST['experience'] ?? 0);
    
    // Validation
    if (empty($full_name)) {
        $error = 'Please enter your full name';
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match';
    } else {
        $central = Database::getCentral();
        if ($central) {
            // Check if email already exists
            $check = $central->prepare("SELECT id FROM users WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                $error = 'This email is already registered. Please <a href="login.php">login</a>.';
            } else {
                // Get hospital slug
                $hospital_slug = 'newyork'; // default
                if ($hospital_id) {
                    $hosp_result = $central->query("SELECT slug FROM hospitals WHERE id = $hospital_id");
                    if ($hosp_result && $hosp_result->num_rows > 0) {
                        $hospital_slug = $hosp_result->fetch_assoc()['slug'];
                    }
                }
                
                // Insert into central users table
                $stmt = $central->prepare("INSERT INTO users (email, password, full_name, user_type, hospital_id) VALUES (?, MD5(?), ?, ?, ?)");
                $stmt->bind_param("ssssi", $email, $password, $full_name, $user_type, $hospital_id);
                
                if ($stmt->execute()) {
                    $user_id = $central->insert_id;
                    
                    // If user is a doctor, add to hospital's doctors table
                    if ($user_type === 'doctor') {
                        $hospital_db = Database::getHospital($hospital_slug);
                        if ($hospital_db) {
                            $doc_stmt = $hospital_db->prepare("INSERT INTO doctors (user_id, full_name, email, specialty, experience, is_active) VALUES (?, ?, ?, ?, ?, 1)");
                            $doc_stmt->bind_param("isssi", $user_id, $full_name, $email, $specialty, $experience);
                            $doc_stmt->execute();
                            $doc_stmt->close();
                        }
                    }
                    
                    // Auto-login after signup
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_name'] = $full_name;
                    $_SESSION['user_type'] = $user_type;
                    
                    // Redirect based on role
                    if ($user_type === 'admin') {
                        header('Location: admin/admin-dashboard.php');
                    } elseif ($user_type === 'doctor') {
                        header('Location: doctor-dashboard.php');
                    } else {
                        header('Location: patient-dashboard.php');
                    }
                    exit();
                } else {
                    $error = 'Registration failed: ' . $stmt->error;
                }
                $stmt->close();
            }
            $check->close();
        } else {
            $error = 'Database connection failed';
        }
    }
}

$page_title = 'Sign Up - iCare Hospital';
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
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .signup-container { max-width: 450px; width: 100%; }
        .signup-box {
            background: #fff;
            border-radius: 20px;
            padding: 45px 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            animation: slideUp 0.5s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .signup-header { text-align: center; margin-bottom: 30px; }
        .signup-header .icon { font-size: 3.5rem; display: block; margin-bottom: 8px; }
        .signup-header h1 { font-size: 1.8rem; color: #1a1a2e; }
        .signup-header p { color: #888; font-size: 0.95rem; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; color: #1a1a2e; font-size: 0.95rem; }
        .form-group label i { color: #0077b6; margin-right: 8px; width: 20px; }
        .form-group input, .form-group select {
            width: 100%; padding: 13px 16px; background: #f8f9fa;
            border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;
            transition: all 0.3s; font-family: inherit;
        }
        .form-group input:focus, .form-group select:focus {
            background: #fff; border-color: #0077b6; outline: none;
            box-shadow: 0 0 0 4px rgba(0,119,182,0.1);
        }
        .form-group select { cursor: pointer; }
        .btn-register {
            width: 100%; padding: 14px; background: #0077b6; color: #fff;
            border: none; border-radius: 10px; font-size: 1.1rem;
            font-weight: 600; cursor: pointer; transition: background 0.3s;
        }
        .btn-register:hover { background: #005f8a; }
        .error {
            background: #f8d7da; color: #721c24; padding: 12px 16px;
            border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #dc3545;
        }
        .error a { color: #721c24; font-weight: 600; }
        .success {
            background: #d4edda; color: #155724; padding: 12px 16px;
            border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #28a745;
        }
        .signup-footer {
            text-align: center; margin-top: 20px; padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        .signup-footer p { color: #666; font-size: 0.95rem; }
        .signup-footer a { color: #0077b6; text-decoration: none; font-weight: 600; }
        .signup-footer a:hover { text-decoration: underline; }
        .back-home {
            display: inline-block; margin-top: 12px; color: #888;
            text-decoration: none; font-size: 0.9rem;
        }
        .back-home:hover { color: #0077b6; }
        .password-requirements { font-size: 0.8rem; color: #888; margin-top: 4px; }
        .role-selector {
            display: flex; gap: 10px; margin-bottom: 20px;
        }
        .role-option {
            flex: 1; padding: 10px; text-align: center;
            border: 2px solid #e0e0e0; border-radius: 10px;
            cursor: pointer; transition: all 0.3s;
            background: #f8f9fa;
        }
        .role-option:hover { border-color: #0077b6; }
        .role-option.selected { border-color: #0077b6; background: #f0f8ff; }
        .role-option input[type="radio"] { display: none; }
        .role-option .role-icon { font-size: 1.5rem; display: block; }
        .role-option .role-name { font-size: 0.8rem; font-weight: 600; margin-top: 4px; }
        .doctor-fields { display: none; }
        .doctor-fields.show { display: block; }
        @media (max-width: 480px) {
            .signup-box { padding: 30px 25px; }
            .role-selector { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <div class="signup-box">
            <div class="signup-header">
                <span class="icon">📝</span>
                <h1>Create Account</h1>
                <p>Join iCare Hospital</p>
            </div>

            <?php if ($error): ?>
                <div class="error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="role-selector">
                    <label class="role-option <?php echo (!isset($_POST['user_type']) || $_POST['user_type'] === 'patient') ? 'selected' : ''; ?>">
                        <input type="radio" name="user_type" value="patient" <?php echo (!isset($_POST['user_type']) || $_POST['user_type'] === 'patient') ? 'checked' : ''; ?> />
                        <span class="role-icon">👤</span>
                        <span class="role-name">Patient</span>
                    </label>
                    <label class="role-option <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'doctor') ? 'selected' : ''; ?>">
                        <input type="radio" name="user_type" value="doctor" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'doctor') ? 'checked' : ''; ?> />
                        <span class="role-icon">👨‍⚕️</span>
                        <span class="role-name">Doctor</span>
                    </label>
                    <label class="role-option <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'admin') ? 'selected' : ''; ?>">
                        <input type="radio" name="user_type" value="admin" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'admin') ? 'checked' : ''; ?> />
                        <span class="role-icon">🔐</span>
                        <span class="role-name">Admin</span>
                    </label>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full Name *</label>
                    <input type="text" name="full_name" placeholder="John Doe" required />
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email *</label>
                    <input type="email" name="email" placeholder="you@example.com" required />
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password *</label>
                    <input type="password" name="password" placeholder="Min 6 characters" required />
                    <div class="password-requirements"><i class="fas fa-info-circle"></i> Password must be at least 6 characters</div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-check-circle"></i> Confirm Password *</label>
                    <input type="password" name="confirm_password" placeholder="Confirm your password" required />
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-hospital"></i> Preferred Hospital</label>
                    <select name="hospital_id">
                        <option value="">Select a hospital</option>
                        <?php foreach ($hospitals as $h): ?>
                            <option value="<?php echo $h['id']; ?>"><?php echo $h['name']; ?> (<?php echo $h['location']; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Doctor-specific fields -->
                <div id="doctorFields" class="doctor-fields <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'doctor') ? 'show' : ''; ?>">
                    <div class="form-group">
                        <label><i class="fas fa-stethoscope"></i> Specialty</label>
                        <select name="specialty">
                            <option value="Cardiology">Cardiology</option>
                            <option value="Neurology">Neurology</option>
                            <option value="Orthopedics">Orthopedics</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="Oncology">Oncology</option>
                            <option value="Dermatology">Dermatology</option>
                            <option value="Ophthalmology">Ophthalmology</option>
                            <option value="General">General</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Years of Experience</label>
                        <input type="number" name="experience" placeholder="Enter years of experience" min="0" max="50" />
                    </div>
                </div>

                <button type="submit" class="btn-register">Create Account</button>
            </form>

            <div class="signup-footer">
                <p>Already have an account? <a href="login.php">Login</a></p>
                <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>
            </div>
        </div>
    </div>

    <script>
        // Show/hide doctor fields based on role selection
        document.querySelectorAll('input[name="user_type"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                var doctorFields = document.getElementById('doctorFields');
                if (this.value === 'doctor') {
                    doctorFields.classList.add('show');
                } else {
                    doctorFields.classList.remove('show');
                }
            });
        });

        // Role selection visual feedback
        document.querySelectorAll('.role-option').forEach(function(option) {
            option.addEventListener('click', function(e) {
                document.querySelectorAll('.role-option').forEach(function(el) {
                    el.classList.remove('selected');
                });
                this.classList.add('selected');
                this.querySelector('input[type="radio"]').checked = true;
                
                // Trigger change event
                var event = new Event('change');
                this.querySelector('input[type="radio"]').dispatchEvent(event);
            });
        });
    </script>
</body>
</html>
