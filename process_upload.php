<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/UserDetails.php';

// Check if composer autoload exists, if not, show installation message
if (!file_exists('vendor/autoload.php')) {
    $_SESSION['message'] = 'PhpSpreadsheet library not found. Please run "composer install" to install dependencies.';
    $_SESSION['message_type'] = 'danger';
    header('Location: index.php');
    exit;
}

require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

/**
 * Excel Upload Processing Script
 * Handles file upload, Excel reading, and database insertion
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

try {
    // Check if file was uploaded
    if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('No file uploaded or upload error occurred.');
    }
    $file = $_FILES['excel_file'];
    
    // Validate file type
    $allowedMimes = [
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
        'application/vnd.ms-excel', // .xls
        'application/octet-stream' // Sometimes Excel files are detected as this
    ];
    
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['xlsx', 'xls'];
    
    if (!in_array($fileExtension, $allowedExtensions)) {
        throw new Exception('Invalid file type. Only .xlsx and .xls files are allowed.');
    }
    
    // Validate file size (5MB limit)
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new Exception('File size exceeds 5MB limit.');
    }
    
    // Create upload directory if it doesn't exist
    if (!file_exists(UPLOAD_DIR)) {
        if (!mkdir(UPLOAD_DIR, 0755, true)) {
            throw new Exception('Failed to create upload directory.');
        }
    }
    
    // Create unique filename with original name + timestamp
    $fileInfo = pathinfo($file['name']);
    $baseName = $fileInfo['filename'];
    $extension = $fileInfo['extension'];
    
    // Generate timestamp with milliseconds
    $microtime = microtime(true);
    $timestamp = date('Y-m-d_H-i-s', $microtime) . '_' . sprintf('%03d', ($microtime - floor($microtime)) * 1000);
    
    $fileName = $baseName . '_' . $timestamp . '.' . $extension;
    $uploadPath = UPLOAD_DIR . $fileName;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        throw new Exception('Failed to move uploaded file. Please check server permissions.');
    }
    
    // Read Excel file
    $spreadsheet = IOFactory::load($uploadPath);
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();
    
    if (empty($rows)) {
        throw new Exception('Excel file is empty.');
    }
    
    // Get header row (first row)
    $headers = array_map('trim', array_map('strtolower', $rows[0]));
    
    // Required columns (case insensitive)
    $requiredColumns = ['name', 'department', 'date of birth', 'blood group'];
    $columnMapping = [];
    
    // Map columns
    foreach ($requiredColumns as $required) {
        $found = false;
        foreach ($headers as $index => $header) {
            if (strtolower($header) === $required || 
                strtolower($header) === str_replace(' ', '', $required) ||
                strtolower($header) === str_replace(' ', '_', $required)) {
                $columnMapping[$required] = $index;
                $found = true;
                break;
            }
        }
        if (!$found) {
            throw new Exception("Required column '{$required}' not found in Excel file. Found columns: " . implode(', ', $headers));
        }
    }
    
    // Process data rows
    $users = [];
    $errors = [];
    $lineNumber = 2; // Start from second row (first row is header)
    
    for ($i = 1; $i < count($rows); $i++) {
        $row = $rows[$i];
        
        // Skip empty rows
        if (empty(array_filter($row))) {
            $lineNumber++;
            continue;
        }
        
        try {
            // Extract data based on column mapping
            $name = trim($row[$columnMapping['name']] ?? '');
            $department = trim($row[$columnMapping['department']] ?? '');
            $dateOfBirth = $row[$columnMapping['date of birth']] ?? '';
            $bloodGroup = trim($row[$columnMapping['blood group']] ?? '');
            
            // Validate required fields
            if (empty($name) || empty($department) || empty($dateOfBirth) || empty($bloodGroup)) {
                $errors[] = "Line {$lineNumber}: Missing required data";
                $lineNumber++;
                continue;
            }
            
            // Handle date conversion
            if (is_numeric($dateOfBirth)) {
                // Excel date serial number
                $dateOfBirth = Date::excelToDateTimeObject($dateOfBirth)->format('Y-m-d');
            } else {
                // Try to parse date string
                $date = DateTime::createFromFormat('Y-m-d', $dateOfBirth);
                if (!$date) {
                    $date = DateTime::createFromFormat('d/m/Y', $dateOfBirth);
                }
                if (!$date) {
                    $date = DateTime::createFromFormat('m/d/Y', $dateOfBirth);
                }
                if (!$date) {
                    $date = DateTime::createFromFormat('d-m-Y', $dateOfBirth);
                }
                if (!$date) {
                    $errors[] = "Line {$lineNumber}: Invalid date format for '{$dateOfBirth}'";
                    $lineNumber++;
                    continue;
                }
                $dateOfBirth = $date->format('Y-m-d');
            }
            
            $users[] = [
                'name' => $name,
                'department' => $department,
                'dateOfBirth' => $dateOfBirth,
                'bloodGroup' => strtoupper($bloodGroup)
            ];
            
        } catch (Exception $e) {
            $errors[] = "Line {$lineNumber}: " . $e->getMessage();
        }
        
        $lineNumber++;
    }
    
    if (empty($users) && empty($errors)) {
        throw new Exception('No valid data found in Excel file.');
    }
    
    // Insert users into database
    $userDetails = new UserDetails();
    $result = $userDetails->bulkInsertUsers($users);
    
    // Prepare success message
    $message = "Excel file processed successfully!<br>";
    $message .= "File saved as: {$fileName}<br>";
    $message .= "Records inserted: {$result['inserted']}<br>";
    
    if ($result['skipped'] > 0) {
        $message .= "Records skipped (duplicates): {$result['skipped']}<br>";
    }
    
    if (!empty($errors)) {
        $message .= "<br><strong>Errors encountered:</strong><br>";
        $message .= implode('<br>', array_slice($errors, 0, 10)); // Show first 10 errors
        if (count($errors) > 10) {
            $message .= "<br>... and " . (count($errors) - 10) . " more errors.";
        }
    }
    
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = 'success';
    
} catch (Exception $e) {
    // Clean up uploaded file if it exists
    if (isset($uploadPath) && file_exists($uploadPath)) {
        unlink($uploadPath);
    }
    
    $_SESSION['message'] = 'Error: ' . $e->getMessage();
    $_SESSION['message_type'] = 'danger';
}

// Redirect back to upload page
header('Location: index.php');
exit;
?>