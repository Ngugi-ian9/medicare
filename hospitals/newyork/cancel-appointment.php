<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }

require_once '../../config/database.php';
$db = Database::getHospital('newyork');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $db->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header('Location: ' . ($_SESSION['user_type'] === 'doctor' ? 'doctor-dashboard.php' : 'patient-dashboard.php'));
exit();
