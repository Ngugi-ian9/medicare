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
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Mark as read when viewed
    $stmt = $db->prepare("UPDATE messages SET status = 'read' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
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

$page_title = 'View Message - Admin';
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
        .message-detail { padding: 20px; }
        .message-detail h3 { color: #1a1a2e; margin-bottom: 5px; }
        .message-detail .meta { color: #666; font-size: 0.9rem; margin-bottom: 15px; }
        .message-detail .body { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 15px 0; line-height: 1.6; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 4px; text-decoration: none; border: none; cursor: pointer; transition: all 0.3s; margin-right: 10px; }
        .btn-primary { background: #0077b6; color: #fff; }
        .btn-primary:hover { background: #005f8a; }
        .btn-success { background: #28a745; color: #fff; }
        .btn-success:hover { background: #1e7e34; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .btn-secondary:hover { background: #5a6268; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .badge-unread { background: #cce5ff; color: #004085; }
        .badge-read { background: #e2e3e5; color: #383d41; }
        .badge-replied { background: #d4edda; color: #155724; }
        @media (max-width: 768px) {
            .header { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div><h1>📄 View Message</h1></div>
            <div>
                <a href="admin-messages.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Messages</a>
            </div>
        </div>
        <div class="content">
            <div class="message-detail">
                <h3><?php echo htmlspecialchars($message['subject']); ?></h3>
                <div class="meta">
                    <strong>From:</strong> <?php echo htmlspecialchars($message['name']); ?> 
                    (&lt;<?php echo htmlspecialchars($message['email']); ?>&gt;)<br>
                    <strong>Date:</strong> <?php echo htmlspecialchars($message['created_at']); ?><br>
                    <strong>Status:</strong> <span class="badge badge-<?php echo $message['status'] ?? 'unread'; ?>">
                        <?php echo ucfirst($message['status'] ?? 'Unread'); ?>
                    </span>
                </div>
                <hr>
                <div class="body">
                    <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                </div>
                <div style="margin-top: 20px;">
                    <a href="reply-message.php?id=<?php echo $message['id']; ?>" class="btn btn-success"><i class="fas fa-reply"></i> Reply</a>
                    <a href="admin-messages.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>