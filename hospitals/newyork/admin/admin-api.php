<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_stats':
        getStats($db);
        break;
        
    case 'update_appointment':
        updateAppointment($db);
        break;
        
    case 'delete_record':
        deleteRecord($db);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function getStats($db) {
    $stats = [
        'patients' => 0,
        'doctors' => 0,
        'appointments' => 0,
        'pending_appointments' => 0,
        'messages' => 0,
        'unread_messages' => 0,
        'records' => 0,
        'refills' => 0,
        'pending_refills' => 0
    ];
    
    if ($db) {
        try {
            $result = $db->query("SELECT COUNT(*) as total FROM patients");
            if ($result) $stats['patients'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {}
        
        try {
            $result = $db->query("SELECT COUNT(*) as total FROM doctors");
            if ($result) $stats['doctors'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {}
        
        try {
            $result = $db->query("SELECT COUNT(*) as total FROM appointments");
            if ($result) $stats['appointments'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {}
        
        try {
            $result = $db->query("SELECT COUNT(*) as total FROM appointments WHERE status = 'pending'");
            if ($result) $stats['pending_appointments'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {}
        
        try {
            $result = $db->query("SELECT COUNT(*) as total FROM messages");
            if ($result) $stats['messages'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {}
        
        try {
            $result = $db->query("SELECT COUNT(*) as total FROM messages WHERE status = 'unread'");
            if ($result) $stats['unread_messages'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {}
        
        try {
            $result = $db->query("SELECT COUNT(*) as total FROM medical_records");
            if ($result) $stats['records'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {}
        
        try {
            $result = $db->query("SELECT COUNT(*) as total FROM refill_requests");
            if ($result) $stats['refills'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {}
        
        try {
            $result = $db->query("SELECT COUNT(*) as total FROM refill_requests WHERE status = 'pending'");
            if ($result) $stats['pending_refills'] = $result->fetch_assoc()['total'];
        } catch (Exception $e) {}
    }
    
    echo json_encode(['success' => true, 'stats' => $stats]);
}

function updateAppointment($db) {
    $id = intval($_GET['id'] ?? 0);
    $status = $_GET['status'] ?? '';
    
    if (!$id || !$status) {
        echo json_encode(['success' => false, 'message' => 'Missing parameters']);
        return;
    }
    
    $valid_statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
    if (!in_array($status, $valid_statuses)) {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
        return;
    }
    
    if ($db) {
        try {
            $stmt = $db->prepare("UPDATE appointments SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Appointment updated']);
                return;
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            return;
        }
    }
    
    echo json_encode(['success' => false, 'message' => 'Database error']);
}

function deleteRecord($db) {
    $id = intval($_GET['id'] ?? 0);
    
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Missing ID']);
        return;
    }
    
    if ($db) {
        try {
            $stmt = $db->prepare("DELETE FROM medical_records WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Record deleted']);
                return;
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            return;
        }
    }
    
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
