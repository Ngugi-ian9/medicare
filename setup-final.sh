#!/bin/bash

echo "🏥 Setting up MediCare Global Platform..."
echo "========================================="
echo ""

MYSQL="/opt/lampp/bin/mysql"

# ===== CREATE DATABASES =====
echo "📊 Creating databases..."
sudo $MYSQL -e "CREATE DATABASE IF NOT EXISTS central_db;" 2>/dev/null
sudo $MYSQL -e "CREATE DATABASE IF NOT EXISTS hospital_ny_db;" 2>/dev/null
sudo $MYSQL -e "CREATE DATABASE IF NOT EXISTS hospital_london_db;" 2>/dev/null
sudo $MYSQL -e "CREATE DATABASE IF NOT EXISTS hospital_tokyo_db;" 2>/dev/null
echo "✅ Databases created"
echo ""

# ===== CENTRAL DATABASE =====
echo "📊 Creating central database schema..."
sudo $MYSQL central_db << 'EOSQL' 2>/dev/null
CREATE TABLE IF NOT EXISTS hospitals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL,
    location VARCHAR(100),
    country VARCHAR(50),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    logo VARCHAR(255),
    color_scheme VARCHAR(50) DEFAULT '#0077b6',
    db_host VARCHAR(100) DEFAULT 'localhost',
    db_name VARCHAR(100) NOT NULL,
    db_user VARCHAR(100) DEFAULT 'root',
    db_pass VARCHAR(100) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    user_type ENUM('patient', 'doctor', 'admin') DEFAULT 'patient',
    hospital_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE SET NULL
);

INSERT IGNORE INTO hospitals (name, slug, location, country, phone, email, address, color_scheme, db_name) VALUES
('MediCare New York', 'newyork', 'Manhattan', 'USA', '(555) 111-1111', 'ny@medicare.com', '123 5th Ave, New York, NY 10001', '#0077b6', 'hospital_ny_db'),
('MediCare London', 'london', 'Westminster', 'UK', '(555) 222-2222', 'london@medicare.com', '10 Downing St, London, UK', '#c0392b', 'hospital_london_db'),
('MediCare Tokyo', 'tokyo', 'Shibuya', 'Japan', '(555) 333-3333', 'tokyo@medicare.com', '1-1 Shibuya, Tokyo, Japan', '#27ae60', 'hospital_tokyo_db');

INSERT IGNORE INTO users (email, password, full_name, user_type) VALUES
('admin@medicare.com', MD5('admin123'), 'Administrator', 'admin'),
('patient@example.com', MD5('password123'), 'John Patient', 'patient');
EOSQL
echo "✅ Central database schema created"
echo ""

# ===== HOSPITAL DATABASES =====
echo "📊 Creating hospital database schemas..."

for db in hospital_ny_db hospital_london_db hospital_tokyo_db; do
    sudo $MYSQL $db << 'EOSQL' 2>/dev/null
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    dob DATE,
    gender ENUM('Male', 'Female', 'Other'),
    address TEXT,
    emergency_contact VARCHAR(100),
    emergency_phone VARCHAR(20),
    blood_group VARCHAR(5),
    allergies TEXT,
    medical_history TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    full_name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    experience INT,
    education TEXT,
    bio TEXT,
    image VARCHAR(255),
    available_days VARCHAR(100),
    available_hours VARCHAR(100),
    rating DECIMAL(2,1) DEFAULT 0,
    total_reviews INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    head_doctor_id INT,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (head_doctor_id) REFERENCES doctors(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT,
    doctor_id INT,
    patient_name VARCHAR(100) NOT NULL,
    patient_email VARCHAR(100) NOT NULL,
    patient_phone VARCHAR(20) NOT NULL,
    department VARCHAR(100) NOT NULL,
    doctor_name VARCHAR(100),
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO doctors (full_name, specialty, email, phone, experience, image, available_days, available_hours, rating, total_reviews) VALUES
('Dr. Sarah Smith', 'Cardiology', 'sarah@medicare.com', '(555) 111-2222', 15, 'doctor1.jpg', 'Mon-Fri', '9AM-5PM', 4.8, 45),
('Dr. Michael Johnson', 'Cardiology', 'michael@medicare.com', '(555) 111-3333', 20, 'doctor2.jpg', 'Mon-Sat', '8AM-4PM', 4.9, 52),
('Dr. Emily Chen', 'Neurology', 'emily@medicare.com', '(555) 111-4444', 12, 'doctor3.jpg', 'Tue-Sat', '10AM-6PM', 4.7, 38),
('Dr. David Patel', 'Orthopedics', 'david@medicare.com', '(555) 111-5555', 18, 'doctor4.jpg', 'Mon-Fri', '9AM-6PM', 4.8, 41),
('Dr. Lisa Rodriguez', 'Pediatrics', 'lisa@medicare.com', '(555) 111-6666', 10, 'doctor5.jpg', 'Mon-Sat', '8AM-2PM', 4.9, 60),
('Dr. Robert Kim', 'Oncology', 'robert@medicare.com', '(555) 111-7777', 16, 'doctor6.jpg', 'Mon-Fri', '9AM-5PM', 4.6, 33');
EOSQL
    echo "✅ $db setup complete"
done

echo ""

# ===== CREATE CONFIG FILES =====
echo "📄 Creating configuration files..."
mkdir -p config

cat > config/config.php << 'EOPHP'
<?php
define('SITE_NAME', 'MediCare Global');
define('SITE_URL', 'http://localhost/medicare-global/');
define('ADMIN_EMAIL', 'admin@medicare.com');
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('CENTRAL_DB', 'central_db');

if (session_status() === PHP_SESSION_NONE) session_start();
date_default_timezone_set('UTC');
error_reporting(E_ALL);
ini_set('display_errors', 1);
EOPHP

cat > config/database.php << 'EOPHP'
<?php
require_once 'config.php';
class Database {
    private static $central = null;
    private static $hospitals = [];
    public static function getCentral() {
        if (self::$central === null) {
            self::$central = new mysqli(DB_HOST, DB_USER, DB_PASS, CENTRAL_DB);
            if (self::$central->connect_error) die("Central DB Error: " . self::$central->connect_error);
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
            $hospital = $stmt->get_result()->fetch_assoc();
            if ($hospital) {
                self::$hospitals[$slug] = new mysqli($hospital['db_host'], $hospital['db_user'], $hospital['db_pass'], $hospital['db_name']);
                if (self::$hospitals[$slug]->connect_error) die("Hospital DB Error: " . self::$hospitals[$slug]->connect_error);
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
        $stmt = $central->prepare("SELECT * FROM users WHERE email = ? AND password = MD5(?)");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public static function registerUser($email, $password, $full_name, $user_type = 'patient', $hospital_id = null) {
        $central = self::getCentral();
        $stmt = $central->prepare("INSERT IGNORE INTO users (email, password, full_name, user_type, hospital_id) VALUES (?, MD5(?), ?, ?, ?)");
        $stmt->bind_param("ssssi", $email, $password, $full_name, $user_type, $hospital_id);
        return $stmt->execute();
    }
}
EOPHP

cat > config/functions.php << 'EOPHP'
<?php
require_once 'database.php';
function sanitize($input) { return htmlspecialchars(strip_tags(trim($input))); }
function validateEmail($email) { return filter_var($email, FILTER_VALIDATE_EMAIL); }
function isLoggedIn() { return isset($_SESSION['user_id']); }
function isAdmin() { return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'; }
function isPatient() { return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'patient'; }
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
function formatDate($date) { return date('M d, Y', strtotime($date)); }
function formatTime($time) { return date('h:i A', strtotime($time)); }
EOPHP
echo "✅ Config files created"
echo ""

# ===== CREATE LOGIN PAGE =====
echo "📄 Creating login page..."

cat > login.php << 'EOPHP'
<?php
require_once 'config/database.php';
require_once 'config/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    if (validateEmail($email)) {
        $user = Database::authenticateUser($email, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_type'] = $user['user_type'];
            if ($user['user_type'] === 'admin') {
                header('Location: central/admin/central-admin.php');
            } else {
                header('Location: index.php');
            }
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    } else {
        $error = 'Please enter a valid email';
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login - MediCare Global</title>
<style>
body { font-family: Arial; background: linear-gradient(135deg, #1a1a2e, #16213e); min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 20px; }
.container { max-width: 400px; width: 100%; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
h1 { text-align: center; color: #1a1a2e; }
input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; }
button { width: 100%; padding: 12px; background: #0077b6; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; }
button:hover { background: #005f8a; }
.error { color: red; text-align: center; }
.footer { text-align: center; margin-top: 20px; }
a { color: #0077b6; text-decoration: none; }
</style>
</head>
<body>
<div class="container">
    <h1>🏥 Login</h1>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Login</button>
    </form>
    <div class="footer">
        <p>Demo: admin@medicare.com / admin123</p>
        <p><a href="signup.php">Sign Up</a> | <a href="index.php">Home</a></p>
    </div>
</div>
</body>
</html>
EOPHP

# ===== CREATE SIGNUP PAGE =====
echo "📄 Creating signup page..."

cat > signup.php << 'EOPHP'
<?php
require_once 'config/database.php';
require_once 'config/functions.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    if (!validateEmail($email)) {
        $error = 'Please enter a valid email';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match';
    } else {
        if (Database::registerUser($email, $password, $full_name)) {
            $success = 'Account created! <a href="login.php">Login here</a>';
        } else {
            $error = 'Email already registered';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Sign Up - MediCare Global</title>
<style>
body { font-family: Arial; background: linear-gradient(135deg, #1a1a2e, #16213e); min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 20px; }
.container { max-width: 400px; width: 100%; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
h1 { text-align: center; color: #1a1a2e; }
input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; }
button { width: 100%; padding: 12px; background: #0077b6; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; }
button:hover { background: #005f8a; }
.error { color: red; text-align: center; }
.success { color: green; text-align: center; }
.footer { text-align: center; margin-top: 20px; }
a { color: #0077b6; text-decoration: none; }
</style>
</head>
<body>
<div class="container">
    <h1>📝 Sign Up</h1>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
    <?php if ($success): ?><p class="success"><?php echo $success; ?></p><?php endif; ?>
    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required />
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password (min 6)" required />
        <input type="password" name="confirm_password" placeholder="Confirm Password" required />
        <button type="submit">Create Account</button>
    </form>
    <div class="footer">
        <p><a href="login.php">Login</a> | <a href="index.php">Home</a></p>
    </div>
</div>
</body>
</html>
EOPHP

# ===== CREATE LOGOUT =====
echo "📄 Creating logout page..."
cat > logout.php << 'EOPHP'
<?php
session_start();
session_destroy();
header('Location: index.php');
exit();
EOPHP

# ===== CREATE INDEX =====
echo "📄 Creating landing page..."
cat > index.php << 'EOPHP'
<?php
require_once 'config/database.php';
$hospitals = Database::getAllHospitals();
?>
<!DOCTYPE html>
<html>
<head><title>MediCare Global</title>
<style>
body { font-family: Arial; background: #f8f9fa; margin: 0; padding: 0; }
.hero { background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; padding: 60px 20px; text-align: center; }
.hero h1 { font-size: 3rem; margin: 0; }
.container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
.card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center; }
.card h2 { margin-top: 0; }
.btn { display: inline-block; padding: 10px 25px; background: #0077b6; color: white; text-decoration: none; border-radius: 25px; margin: 5px; }
.btn:hover { background: #005f8a; }
.btn-outline { background: transparent; border: 2px solid #0077b6; color: #0077b6; }
.nav { text-align: center; padding: 20px; }
</style>
</head>
<body>
<div class="hero">
    <h1>🏥 MediCare Global</h1>
    <p>World-Class Healthcare, Worldwide</p>
    <div class="nav">
        <a href="login.php" class="btn">Login</a>
        <a href="signup.php" class="btn btn-outline" style="border-color:white;color:white;">Sign Up</a>
    </div>
</div>
<div class="container">
    <h2 style="text-align:center;">Our Hospitals</h2>
    <div class="grid">
        <?php foreach ($hospitals as $h): ?>
        <div class="card">
            <h2>🏥 <?php echo $h['name']; ?></h2>
            <p><?php echo $h['location']; ?>, <?php echo $h['country']; ?></p>
            <p><?php echo $h['phone']; ?></p>
            <p><?php echo $h['address']; ?></p>
            <a href="hospitals/<?php echo $h['slug']; ?>/" class="btn">Visit Hospital</a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
EOPHP

# ===== CREATE ADMIN DIRECTORY =====
echo "📄 Creating admin panel..."
mkdir -p central/admin

cat > central/admin/central-admin.php << 'EOPHP'
<?php
require_once '../../config/database.php';
require_once '../../config/functions.php';
if (!isLoggedIn() || !isAdmin()) { header('Location: ../../login.php'); exit(); }
$hospitals = Database::getAllHospitals();
?>
<!DOCTYPE html>
<html>
<head><title>Central Admin</title>
<style>
body { font-family: Arial; background: #f0f0f0; padding: 20px; margin: 0; }
.container { max-width: 1200px; margin: 0 auto; }
.header { background: #1a1a2e; color: white; padding: 20px; border-radius: 12px; margin-bottom: 30px; }
.header h1 { margin: 0; }
.header p { margin: 5px 0 0; opacity: 0.8; }
.logout { color: #ff6b6b; float: right; }
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
.card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
.card h3 { margin: 0 0 10px; }
.card p { margin: 5px 0; color: #666; }
.btn { display: inline-block; padding: 8px 16px; background: #0077b6; color: white; text-decoration: none; border-radius: 6px; margin: 5px 5px 0 0; font-size: 14px; }
.btn:hover { background: #005f8a; }
.btn-gray { background: #6c757d; }
.btn-gray:hover { background: #5a6268; }
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🏥 Central Admin Dashboard</h1>
        <p>Welcome, <?php echo $_SESSION['user_name']; ?>!</p>
        <a href="../../logout.php" class="logout">Logout</a>
    </div>
    <div class="grid">
        <?php foreach ($hospitals as $h): ?>
        <div class="card">
            <h3>🏥 <?php echo $h['name']; ?></h3>
            <p><?php echo $h['location']; ?></p>
            <p><?php echo $h['phone']; ?></p>
            <a href="../../hospitals/<?php echo $h['slug']; ?>/admin/admin-dashboard.php" class="btn">Manage</a>
            <a href="../../hospitals/<?php echo $h['slug']; ?>/" class="btn btn-gray">View Site</a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
EOPHP

echo "✅ Admin panel created"
echo ""

# ===== SET PERMISSIONS =====
echo "🔒 Setting permissions..."
sudo chown -R $USER:$USER /opt/lampp/htdocs/medicare-global
sudo chmod -R 755 /opt/lampp/htdocs/medicare-global
echo "✅ Permissions set"
echo ""

# ===== SUMMARY =====
echo "========================================="
echo "🎉 SETUP COMPLETE!"
echo "========================================="
echo ""
echo "👤 Demo Users:"
echo "   Admin: admin@medicare.com / admin123"
echo "   Patient: patient@example.com / password123"
echo ""
echo "🌐 Access: http://localhost/medicare-global/"
echo ""
echo "🚀 Happy coding!"
