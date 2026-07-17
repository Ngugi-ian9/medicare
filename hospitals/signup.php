<?php
require_once 'config/database.php';
require_once 'config/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    if (!validateEmail($email)) {
        $error = 'Please enter a valid email';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match';
    } else {
        if (Database::registerUser($email, $password, $full_name)) {
            $success = 'Account created successfully! <a href="login.php">Login here</a>';
        } else {
            $error = 'Email already registered';
        }
    }
}

$page_title = 'Sign Up - MediCare Global';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/global-style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #1a1a2e, #16213e); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .signup-container { max-width: 450px; width: 100%; }
        .signup-box { background: #fff; border-radius: 16px; padding: 45px 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
        .signup-header { text-align: center; margin-bottom: 30px; }
        .signup-header .icon { font-size: 3.5rem; display: block; margin-bottom: 10px; }
        .signup-header h2 { font-size: 1.8rem; color: #1a1a2e; }
        .signup-header p { color: #888; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; color: #1a1a2e; }
        .form-group label i { color: #0077b6; margin-right: 8px; }
        .form-group input { width: 100%; padding: 12px 15px; background: #f8f9fa; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; transition: all 0.3s; }
        .form-group input:focus { background: #fff; border-color: #0077b6; outline: none; box-shadow: 0 0 0 3px rgba(0,119,182,0.1); }
        .btn-primary { width: 100%; padding: 14px; background: #0077b6; color: #fff; border: none; border-radius: 30px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: background 0.3s; }
        .btn-primary:hover { background: #005f8a; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc3545; }
        .success { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745; }
        .auth-footer { text-align: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #f0f0f0; }
        .auth-footer a { color: #0077b6; text-decoration: none; font-weight: 500; }
        .auth-footer a:hover { text-decoration: underline; }
        .back-link { display: inline-block; margin-top: 15px; color: #0077b6; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="signup-container">
        <div class="signup-box">
            <div class="signup-header">
                <span class="icon">📝</span>
                <h2>Create Account</h2>
                <p>Join MediCare Global</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" name="full_name" placeholder="John Doe" required />
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" placeholder="you@example.com" required />
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" placeholder="Min 6 characters" required />
                </div>
                <div class="form-group">
                    <label><i class="fas fa-check-circle"></i> Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Confirm your password" required />
                </div>
                <button type="submit" class="btn-primary">Create Account</button>
            </form>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Login</a></p>
                <a href="index.php" class="back-link">← Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>
