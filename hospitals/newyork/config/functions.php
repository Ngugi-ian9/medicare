<?php
require_once 'database.php';

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

function isPatient() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'patient';
}

function getDoctors($hospital_slug) {
    $db = Database::getHospital($hospital_slug);
    if (!$db) return [];
    $result = $db->query("SELECT * FROM doctors WHERE is_active = 1 ORDER BY full_name");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function getDoctorById($hospital_slug, $id) {
    $db = Database::getHospital($hospital_slug);
    if (!$db) return null;
    $stmt = $db->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getAppointments($hospital_slug, $status = null) {
    $db = Database::getHospital($hospital_slug);
    if (!$db) return [];
    $sql = "SELECT * FROM appointments";
    if ($status) $sql .= " WHERE status = '$status'";
    $sql .= " ORDER BY appointment_date DESC";
    $result = $db->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function countRecords($hospital_slug, $table) {
    $db = Database::getHospital($hospital_slug);
    if (!$db) return 0;
    $result = $db->query("SELECT COUNT(*) as total FROM $table");
    return $result ? $result->fetch_assoc()['total'] : 0;
}

function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

function formatTime($time) {
    return date('h:i A', strtotime($time));
}
