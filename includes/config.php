<?php
// Database configuration for XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'resume_db');

// Website configuration
define('SITE_URL', 'http://localhost/resume_website/dynamic/');
define('UPLOAD_PATH', __DIR__ . '/../admin/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Start session
session_start();

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Asia/Manila');

// Remove the auto-includes and let each file handle them individually

// Function to get database connection
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            $conn->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
    
    return $conn;
}

// Function to fetch data from database
function fetchData($query, $params = []) {
    $conn = getDBConnection();
    
    if (empty($params)) {
        $result = $conn->query($query);
        if (!$result) {
            error_log("Query failed: " . $conn->error);
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Using prepared statements for security
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        return [];
    }
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}


?>