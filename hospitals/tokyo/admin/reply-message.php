<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../../../config/database.php';

$hospital_slug = 'london';
$db = Database::getHospital($hospital_slug);

$message_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$original_message = null;
$reply_error = '';
$reply_success = '';

// Fetch the original message
if ($message_id > 0 && $db) {
    $stmt = $db->prepare("SELECT * FROM messages WHERE id = ?");
    $stmt->bind_param("i", $message_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $original_message = $result->fetch_assoc();
    
    if (!$original_message) {
        header('Location: messages.php?error=Message not found');
        exit();
    }
}

// Handle reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message'])) {
    $reply_text = trim($_POST['reply_text']);
    $message_id = intval($_POST['message_id']);
    
    if (empty($reply_text)) {
        $reply_error = 'Please enter a reply message.';
    } else {
        // Update the message status to 'replied'
        $update_stmt = $db->prepare("UPDATE messages SET status = 'replied', reply = ?, reply_date = NOW() WHERE id = ?");
        $update_stmt->bind_param("si", $reply_text, $message_id);
        
        if ($update_stmt->execute()) {
            // Here you can add email sending functionality
            // sendReplyEmail($original_message['email'], $original_message['name'], $reply_text);
            
            $reply_success = '✅ Reply sent successfully!';
            
            // Redirect back to messages list after a short delay
            header("refresh:2;url=messages.php");
        } else {
            $reply_error = '❌ Failed to send reply. Please try again.';
        }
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
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #1a1a2e, #16213e); color: #fff; padding: 20px 25px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .header h1 { font-size: 1.5rem; }
        .btn-back { padding: 8px 20px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; }
        .btn-back:hover { background: #5a6268; }
        .btn-logout { padding: 8px 20px; background: #dc3545; color: #fff; text-decoration: none; border-radius: 6px; margin-left: 10px; }
        .btn-logout:hover { background: #b02a37; }
        .content { background: #fff; padding: 30px; border-radius: 12px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .message-box { background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #0077b6; margin-bottom: 25px; }
        .message-box label { font-weight: 600; color: #333; display: block; margin-bottom: 5px; }
        .message-box .label { font-weight: 600; color: #666; }
        .message-box .value { color: #333; margin-bottom: 10px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; }
        .form-group textarea { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-family: inherit; font-size: 1rem; resize: vertical; min-height: 150px; transition: border-color 0.3s; }
        .form-group textarea:focus { outline: none; border-color: #0077b6; }
        .btn-submit { padding: 12px 30px; background: #0077b6; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem; transition: background 0.3s; }
        .btn-submit:hover { background: #005f8a; }
        .alert { padding: 12px 20px; border-radius: 8px; margin-bottom: 15px; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .buttons { display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap; }
        .btn-cancel { padding: 12px 30px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; display: inline-block; transition: background 0.3s; }
        .btn-cancel:hover { background: #5a6268; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
            .buttons { flex-direction: column; }
            .btn-submit, .btn-cancel { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>✉️ Reply to Message</h1></div>
            <div>
                <a href="messages.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Messages</a>
                <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content">
            <?php if ($reply_success): ?>
                <div class="alert alert-success"><?php echo $reply_success; ?></div>
            <?php endif; ?>
            
            <?php if ($reply_error): ?>
                <div class="alert alert-error"><?php echo $reply_error; ?></div>
            <?php endif; ?>

            <?php if ($original_message): ?>
                <div class="message-box">
                    <div><label>From:</label> <?php echo htmlspecialchars($original_message['name']); ?></div>
                    <div><label>Email:</label> <?php echo htmlspecialchars($original_message['email']); ?></div>
                    <div><label>Subject:</label> <?php echo htmlspecialchars($original_message['subject']); ?></div>
                    <div><label>Date:</label> <?php echo htmlspecialchars($original_message['created_at']); ?></div>
                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #ddd;">
                        <label>Original Message:</label>
                        <div style="background: white; padding: 15px; border-radius: 6px; margin-top: 5px; white-space: pre-wrap;">
                            <?php echo htmlspecialchars($original_message['message']); ?>
                        </div>
                    </div>
                </div>

                <form method="POST" action="">
                    <input type="hidden" name="message_id" value="<?php echo $original_message['id']; ?>">
                    
                    <div class="form-group">
                        <label for="reply_text">Your Reply <span style="color: red;">*</span></label>
                        <textarea id="reply_text" name="reply_text" placeholder="Type your reply here..." required></textarea>
                    </div>

                    <div class="buttons">
                        <button type="submit" name="reply_message" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> Send Reply
                        </button>
                        <a href="messages.php" class="btn-cancel">Cancel</a>
                    </div>
                </form>
            <?php else: ?>
                <div style="text-align:center;color:#888;padding:20px;">
                    <p>Message not found.</p>
                    <a href="messages.php" class="btn-cancel" style="margin-top:10px;">Go back to messages</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>