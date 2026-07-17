<?php
require_once 'config.php';

class Database {
    private static $central = null;
    private static $hospitals = [];
    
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
    
    public static function getHospital($slug) {
        if (!isset(self::$hospitals[$slug])) {
            $central = self::getCentral();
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
    
    public static function getHospitalInfo($slug) {
        $central = self::getCentral();
        $stmt = $central->prepare("SELECT * FROM hospitals WHERE slug = ?");
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public static function getAllHospitals() {
        $central = self::getCentral();
        $result = $central->query("SELECT * FROM hospitals ORDER BY name");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public static function authenticateUser($email, $password) {
        $central = self::getCentral();
        $stmt = $central->prepare("SELECT * FROM users WHERE email = ? AND password = MD5(?) AND is_active = 1");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public static function registerUser($email, $password, $full_name, $user_type = 'patient', $hospital_id = null) {
        $central = self::getCentral();
        $stmt = $central->prepare("INSERT IGNORE INTO users (email, password, full_name, user_type, hospital_id) VALUES (?, MD5(?), ?, ?, ?)");
        $stmt->bind_param("ssssi", $email, $password, $full_name, $user_type, $hospital_id);
        return $stmt->execute();
    }
    
    public static function getUserById($id) {
        $central = self::getCentral();
        $stmt = $central->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
