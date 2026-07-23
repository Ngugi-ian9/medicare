<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);

$message = null;
$error = '';
$success = '';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $db->prepare("SELECT * FROM messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $message = $result->fetch_assoc();
}

if (!$message) {
    header('Location: admin-messages.php');
    exit();
}

// Handle Reply Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply'])) {
    $reply_message = trim($_POST['reply_message']);
    
    if (empty($reply_message)) {
        $error = 'Please enter a reply message.';
    } else {
        // Update message status to replied
        $stmt = $db->prepare("UPDATE messages SET status = 'replied' WHERE id = ?");
        $stmt->bind_param("i", $message['id']);
        $stmt->execute();
        
        // Here you would typically send an email notification
        // mail($message['email'], "Re: " . $message['subject'], $reply_message);
        
        // Redirect to admin-messages.php with success message
        header('Location: admin-messages.php?success=Reply+sent+successfully');
        exit();
    }
}

$page_title = 'Reply to Message - Admin';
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
        .content { background: #fff; padding: 25px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .original-message { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #0077b6; }
        .original-message h4 { color: #1a1a2e; margin-bottom: 5px; }
        .original-message .meta { color: #666; font-size: 0.85rem; }
        .original-message .body { margin-top: 10px; padding: 10px; background: #fff; border-radius: 4px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #1a1a2e; }
        .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-family: inherit; font-size: 1rem; min-height: 150px; resize: vertical; }
        .form-group textarea:focus { border-color: #0077b6; outline: none; }
        .btn { display: inline-block; padding: 10px 24px; border-radius: 4px; text-decoration: none; border: none; cursor: pointer; transition: all 0.3s; font-weight: 600; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .btn-secondary:hover { background: #5a6268; }
        .alert { padding: 12px 20px; border-radius: 8px; margin-bottom: 15px; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-danger { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .btn { width: 100%; margin-bottom: 10px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>✉️ Reply to Message</h1></div>
            <div>
                <a href="admin-messages.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
            </div>
        </div>
        <div class="content">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="original-message">
                <h4><?php echo htmlspecialchars($message['subject']); ?></h4>
                <div class="meta">
                    <strong>From:</strong> <?php echo htmlspecialchars($message['name']); ?> 
                    (&lt;<?php echo htmlspecialchars($message['email']); ?>&gt;)
                </div>
                <div class="body">
                    <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                </div>
            </div>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="reply_message">Your Reply:</label>
                    <textarea name="reply_message" id="reply_message" placeholder="Type your reply here..." required></textarea>
                </div>
                <div>
                    <button type="submit" name="reply" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Reply</button>
                    <a href="admin-messages.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>