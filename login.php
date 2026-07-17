<?php
require_once 'config/database.php';
require_once 'config/functions.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'admin') {
        header('Location: central/admin/central-admin.php');
    } elseif ($_SESSION['user_type'] === 'doctor') {
        header('Location: doctor-dashboard.php');
    } else {
        header('Location: index.php');
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address';
    } else {
        // Connect to database
        $central = Database::getCentral();
        
        // Check if users table exists
        $tableCheck = $central->query("SHOW TABLES LIKE 'users'");
        if ($tableCheck->num_rows == 0) {
            $error = 'System error: Users table not found. Please contact administrator.';
        } else {
            // Authenticate user
            $stmt = $central->prepare("SELECT * FROM users WHERE email = ? AND password = MD5(?) AND is_active = 1");
            $stmt->bind_param("ss", $email, $password);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            
            if ($user) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['hospital_id'] = $user['hospital_id'];
                $_SESSION['is_admin'] = ($user['user_type'] === 'admin');
                
                // Redirect based on user type
                if ($user['user_type'] === 'admin') {
                    header('Location: central/admin/central-admin.php');
                } elseif ($user['user_type'] === 'doctor') {
                    header('Location: doctor-dashboard.php');
                } else {
                    header('Location: index.php');
                }
                exit();
            } else {
                $error = 'Invalid email or password. Please try again.';
            }
        }
    }
}

$page_title = 'Login - iCare Hospital';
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
        .login-container { max-width: 420px; width: 100%; }
        .login-box {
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
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header .icon { font-size: 3.5rem; display: block; margin-bottom: 8px; }
        .login-header h1 { font-size: 1.8rem; color: #1a1a2e; }
        .login-header p { color: #888; font-size: 0.95rem; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; color: #1a1a2e; font-size: 0.95rem; }
        .form-group label i { color: #0077b6; margin-right: 8px; width: 20px; }
        .form-group input {
            width: 100%; padding: 13px 16px; background: #f8f9fa;
            border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;
            transition: all 0.3s;
        }
        .form-group input:focus {
            background: #fff; border-color: #0077b6; outline: none;
            box-shadow: 0 0 0 4px rgba(0,119,182,0.1);
        }
        .form-options {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 25px; flex-wrap: wrap; gap: 10px;
        }
        .remember-me {
            display: flex; align-items: center; gap: 8px;
            color: #555; cursor: pointer; font-size: 0.95rem;
        }
        .remember-me input[type="checkbox"] { width: 16px; height: 16px; cursor: pointer; accent-color: #0077b6; }
        .btn-login {
            width: 100%; padding: 14px; background: #0077b6; color: #fff;
            border: none; border-radius: 10px; font-size: 1.1rem;
            font-weight: 600; cursor: pointer; transition: background 0.3s;
        }
        .btn-login:hover { background: #005f8a; }
        .error {
            background: #f8d7da; color: #721c24; padding: 12px 16px;
            border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #dc3545;
            display: flex; align-items: center; gap: 10px;
        }
        .demo-credentials {
            margin-top: 20px; padding: 16px 20px; background: #f0f8ff;
            border-radius: 10px; border-left: 4px solid #0077b6;
        }
        .demo-credentials p { margin: 3px 0; font-size: 0.9rem; color: #555; }
        .demo-credentials strong { color: #1a1a2e; }
        .demo-credentials .demo-label {
            font-weight: 600; color: #0077b6; font-size: 0.85rem;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .login-footer {
            text-align: center; margin-top: 20px; padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        .login-footer p { color: #666; font-size: 0.95rem; }
        .login-footer a { color: #0077b6; text-decoration: none; font-weight: 600; }
        .login-footer a:hover { text-decoration: underline; }
        .back-home {
            display: inline-block; margin-top: 12px; color: #888;
            text-decoration: none; font-size: 0.9rem;
        }
        .back-home:hover { color: #0077b6; }
        @media (max-width: 480px) {
            .login-box { padding: 30px 25px; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <span class="icon">🏥</span>
                <h1>iCare Hospital Login</h1>
                <p>Login to your account</p>
            </div>

            <?php if ($error): ?>
                <div class="error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" placeholder="you@example.com" required />
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required />
                </div>
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" /> Remember Me
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                </div>
                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="demo-credentials">
                <span class="demo-label"><i class="fas fa-info-circle"></i> Demo Credentials:</span>
                <p><strong>Admin:</strong> admin@medicare.com / admin123</p>
                <p><strong>Patient:</strong> patient@example.com / password123</p>
                <p><strong>Doctor:</strong> doctor@example.com / doctor123</p>
            </div>

            <div class="login-footer">
                <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
                <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>
