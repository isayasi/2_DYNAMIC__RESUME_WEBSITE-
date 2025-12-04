<?php
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function getAboutInfo($type = null, $conn = null) {
    global $db;
    
    if (!$db) {
        require_once 'database.php';
        $db = new Database();
    }
    
    if ($type) {
        $sql = "SELECT content FROM about_info WHERE section_type = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("s", $type);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            return $row['content'];
        }
        return '';
    }
    
    $sql = "SELECT * FROM about_info";
    $result = $db->query($sql);
    
    $aboutData = [];
    while ($row = $result->fetch_assoc()) {
        $aboutData[$row['section_type']] = $row['content'];
    }
    
    return $aboutData;
}

function uploadImage($file, $targetDir = 'admin/uploads/') {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'File upload error'];
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'File is too large. Maximum size is 5MB.'];
    }
    
    // Create directory if it doesn't exist
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $targetPath = $targetDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $targetPath];
    }
    
    return ['success' => false, 'error' => 'Failed to move uploaded file.'];
}

function deleteFile($filepath) {
    if (file_exists($filepath) && is_file($filepath)) {
        return unlink($filepath);
    }
    return false;
}

function displayMessage($type, $message) {
    $classes = [
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];
    
    $class = $classes[$type] ?? 'alert-info';
    
    return <<<HTML
    <div class="alert $class alert-dismissible fade show" role="alert">
        $message
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
HTML;
}
?>