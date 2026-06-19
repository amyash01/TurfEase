<?php
/**
 * TurfEase - Database Configuration
 * Update these values to match your local setup
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'turfease');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default for XAMPP/WAMP

// Create database connection
function getDBConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Site configuration
define('SITE_NAME', 'TurfEase');
define('SITE_URL', 'http://localhost/TurfEase(1)');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS
    session_start();
}

// Timezone
date_default_timezone_set('Asia/Kolkata');
