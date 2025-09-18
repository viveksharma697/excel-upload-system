<?php
/**
 * Database Configuration - Example File
 * Copy this file to config.php and update the values below
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'your_username');      // Update with your MySQL username
define('DB_PASSWORD', 'your_password');      // Update with your MySQL password
define('DB_NAME', 'your_database_name');     // Update with your database name
define('DB_CHARSET', 'utf8mb4');

// File upload configuration
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('UPLOAD_DIR', __DIR__ . '/../uploadedExcel/');

// Error reporting (set to 0 for production)
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(0);

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>