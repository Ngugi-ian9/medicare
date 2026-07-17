<?php
require_once 'config/database.php';
require_once 'config/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    if (validateEmail($email)) {
        $user = Database::authenticateUser($email, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['hospital_id'] = $user['hospital_id'];
            
            if ($user['user_type'] === 'admin') {
                header('Location: central/admin/central-admin.php');
            } else {
                header('Location: index.php');
            }
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    } else {
        $error = 'Please enter a valid email';
    }
}

$page_title = 'Login - MediCare Global';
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
        .login-container { max-width: 420px; width: 100%; }
        .login-box { background: #fff; border-radius: 16px; padding: 45px 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header .icon { font-size: 3.5rem; display: block; margin-bottom: 10px; }
        .login-header h2 { font-size: 1.8rem; color: #1a1a2e; }
        .login-header p { color: #888; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; color: #1a1a2e; }
        .form-group label i { color: #0077b6; margin-right: 8px; }
        .form-group input { width: 100%; padding: 12px 15px; background: #f8f9fa; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; transition: all 0.3s; }
        .form-group input:focus { background: #fff; border-color: #0077b6; outline: none; box-shadow: 0 0 0 3px rgba(0,119,182,0.1); }
        .btn-primary { width: 100%; padding: 14px; background: #0077b6; color: #fff; border: none; border-radius: 30px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: background 0.3s; }
        .btn-primary:hover { background: #005f8a; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc3545; }
        .demo-credentials { margin-top: 20px; padding: 15px 20px; background: #f0f8ff; border-radius: 8px; border-left: 4px solid #0077b6; }
        .demo-credentials p { margin: 3px 0; font-size: 0.9rem; color: #555; }
        .demo-credentials strong { color: #1a1a2e; }
        .auth-footer { text-align: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #f0f0f0; }
        .auth-footer a { color: #0077b6; text-decoration: none; font-weight: 500; }
        .auth-footer a:hover { text-decoration: underline; }
        .back-link { display: inline-block; margin-top: 15px; color: #0077b6; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <span class="icon">🏥</span>
                <h2>Welcome Back</h2>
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
                <button type="submit" class="btn-primary">Login</button>
            </form>
            
            <div class="demo-credentials">
                <p><strong>Demo Credentials:</strong></p>
                <p>Admin: admin@medicare.com / admin123</p>
                <p>Patient: patient@example.com / password123</p>
            </div>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
                <a href="index.php" class="back-link">← Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>
