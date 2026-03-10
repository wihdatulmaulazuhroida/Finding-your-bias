<?php
/**
 * K-Pop Comfort Idol Quiz - Database Configuration
 * 
 * Konfigurasi untuk koneksi MySQL
 * Sesuaikan dengan pengaturan Laragon Anda
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');      // Default Laragon username
define('DB_PASSWORD', '');          // Default Laragon password (kosong)
define('DB_NAME', 'kpop_comfort_idol');

// Create database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to handle special characters
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function to get base URL
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $script = dirname($_SERVER['SCRIPT_NAME']);
    return $protocol . '://' . $host . $script;
}
?>
