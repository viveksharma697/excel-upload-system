<?php
/**
 * Database Configuration - Production Ready
 * Update these values according to your production MySQL setup
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');  // IMPORTANT: Set a strong password for production
define('DB_NAME', 'excel_project');
define('DB_CHARSET', 'utf8mb4');

// Error reporting for production
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// Timezone setting
date_default_timezone_set('UTC');

// Upload configuration
define('UPLOAD_DIR', dirname(__DIR__) . '/uploadedExcel/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['xlsx', 'xls']);
?>