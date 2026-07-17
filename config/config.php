<?php
// ==========================================
// MEDICARE-GLOBAL CONFIGURATION
// ==========================================

define('SITE_NAME', 'MediCare Global');
define('SITE_URL', 'http://localhost/medicare-global/');
define('ADMIN_EMAIL', 'admin@medicare.com');
define('TIMEZONE', 'UTC');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('CENTRAL_DB', 'central_db');

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set(TIMEZONE);

// Error Reporting (enable for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
?>
