<?php
$page_title = 'Forgot Password - iCare Hospital';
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
        .container { max-width: 420px; width: 100%; }
        .box {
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
        .header { text-align: center; margin-bottom: 30px; }
        .header .icon { font-size: 3.5rem; display: block; margin-bottom: 8px; }
        .header h1 { font-size: 1.8rem; color: #1a1a2e; }
        .header p { color: #888; font-size: 0.95rem; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; color: #1a1a2e; }
        .form-group label i { color: #0077b6; margin-right: 8px; }
        .form-group input {
            width: 100%; padding: 13px 16px; background: #f8f9fa;
            border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;
            transition: all 0.3s;
        }
        .form-group input:focus {
            background: #fff; border-color: #0077b6; outline: none;
            box-shadow: 0 0 0 4px rgba(0,119,182,0.1);
        }
        .btn {
            width: 100%; padding: 14px; background: #0077b6; color: #fff;
            border: none; border-radius: 10px; font-size: 1.1rem;
            font-weight: 600; cursor: pointer; transition: background 0.3s;
        }
        .btn:hover { background: #005f8a; }
        .footer {
            text-align: center; margin-top: 20px; padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        .footer a { color: #0077b6; text-decoration: none; font-weight: 600; }
        .footer a:hover { text-decoration: underline; }
        .back-home {
            display: inline-block; margin-top: 12px; color: #888;
            text-decoration: none; font-size: 0.9rem;
        }
        .back-home:hover { color: #0077b6; }
        @media (max-width: 480px) {
            .box { padding: 30px 25px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="box">
            <div class="header">
                <span class="icon">🔑</span>
                <h1>Forgot Password</h1>
                <p>Enter your email to reset your password</p>
            </div>

            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" placeholder="you@example.com" required />
                </div>
                <button type="submit" class="btn">Send Reset Link</button>
            </form>

            <div class="footer">
                <p><a href="login.php">← Back to Login</a></p>
                <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>
