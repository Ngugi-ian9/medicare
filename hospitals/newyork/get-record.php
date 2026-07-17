<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

require_once '../../config/database.php';

$hospital_slug = 'newyork';
$db = Database::getHospital($hospital_slug);
$id = intval($_GET['id'] ?? 0);

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Invalid record ID']);
    exit();
}

$user_type = $_SESSION['user_type'] ?? '';
$patient_email = $_SESSION['user_email'] ?? '';

// Build query based on user type
$query = "SELECT * FROM medical_records WHERE id = ?";
$params = [$id];
$types = "i";

if ($user_type === 'patient') {
    $query .= " AND patient_email = ?";
    $params[] = $patient_email;
    $types .= "s";
} elseif ($user_type === 'doctor') {
    $doctor_email = $_SESSION['user_email'] ?? '';
    $query .= " AND doctor_email = ?";
    $params[] = $doctor_email;
    $types .= "s";
}

$stmt = $db->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

if ($record = $result->fetch_assoc()) {
    echo json_encode(['success' => true, 'record' => $record]);
} else {
    echo json_encode(['success' => false, 'message' => 'Record not found or access denied']);
}
