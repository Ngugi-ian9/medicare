<?php
// Fix the include path - use absolute path
require_once __DIR__ . '/config.php';

class Database {
    private static $central = null;
    private static $hospitals = [];
    
    // ===== CENTRAL DATABASE CONNECTION =====
    public static function getCentral() {
        if (self::$central === null) {
            self::$central = new mysqli(DB_HOST, DB_USER, DB_PASS, CENTRAL_DB);
            if (self::$central->connect_error) {
                die("Central DB Error: " . self::$central->connect_error);
            }
            self::$central->set_charset("utf8mb4");
        }
        return self::$central;
    }
    
    // ===== HOSPITAL DATABASE CONNECTION =====
    public static function getHospital($slug) {
        if (!isset(self::$hospitals[$slug])) {
            $central = self::getCentral();
            if (!$central) return null;
            
            $stmt = $central->prepare("SELECT * FROM hospitals WHERE slug = ?");
            $stmt->bind_param("s", $slug);
            $stmt->execute();
            $result = $stmt->get_result();
            $hospital = $result->fetch_assoc();
            
            if ($hospital) {
                self::$hospitals[$slug] = new mysqli(
                    $hospital['db_host'],
                    $hospital['db_user'],
                    $hospital['db_pass'],
                    $hospital['db_name']
                );
                
                if (self::$hospitals[$slug]->connect_error) {
                    die("Hospital DB Error: " . self::$hospitals[$slug]->connect_error);
                }
                self::$hospitals[$slug]->set_charset("utf8mb4");
            }
        }
        return self::$hospitals[$slug] ?? null;
    }
    
    // ===== GET HOSPITAL INFO =====
    public static function getHospitalInfo($slug) {
        $central = self::getCentral();
        if (!$central) return null;
        
        $stmt = $central->prepare("SELECT * FROM hospitals WHERE slug = ?");
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    // ===== GET ALL HOSPITALS =====
    public static function getAllHospitals() {
        $central = self::getCentral();
        if (!$central) return [];
        
        $result = $central->query("SELECT * FROM hospitals ORDER BY name");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // ===== AUTHENTICATE USER =====
    public static function authenticateUser($email, $password) {
        $central = self::getCentral();
        if (!$central) return null;
        
        $stmt = $central->prepare("SELECT * FROM users WHERE email = ? AND password = MD5(?) AND is_active = 1");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    // ===== REGISTER USER =====
    public static function registerUser($email, $password, $full_name, $user_type = 'patient', $hospital_id = null) {
        $central = self::getCentral();
        if (!$central) return false;
        
        $stmt = $central->prepare("INSERT INTO users (email, password, full_name, user_type, hospital_id) VALUES (?, MD5(?), ?, ?, ?)");
        $stmt->bind_param("ssssi", $email, $password, $full_name, $user_type, $hospital_id);
        return $stmt->execute();
    }
    
    // ===== GET USER BY ID =====
    public static function getUserById($id) {
        $central = self::getCentral();
        if (!$central) return null;
        
        $stmt = $central->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    // ===== GET PATIENTS =====
    public static function getPatients($hospital_slug) {
        $db = self::getHospital($hospital_slug);
        if (!$db) return [];
        $result = $db->query("SELECT * FROM patients ORDER BY created_at DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // ===== GET DOCTORS =====
    public static function getDoctors($hospital_slug) {
        $db = self::getHospital($hospital_slug);
        if (!$db) return [];
        $result = $db->query("SELECT * FROM doctors WHERE is_active = 1 ORDER BY full_name");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // ===== GET APPOINTMENTS =====
    public static function getAppointments($hospital_slug, $status = null) {
        $db = self::getHospital($hospital_slug);
        if (!$db) return [];
        $sql = "SELECT * FROM appointments";
        if ($status) $sql .= " WHERE status = '$status'";
        $sql .= " ORDER BY appointment_date DESC";
        $result = $db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    // ===== COUNT RECORDS =====
    public static function countRecords($hospital_slug, $table) {
        $db = self::getHospital($hospital_slug);
        if (!$db) return 0;
        $result = $db->query("SELECT COUNT(*) as total FROM $table");
        return $result ? $result->fetch_assoc()['total'] : 0;
    }
}
?>
