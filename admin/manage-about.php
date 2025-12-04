<?php
// Load configuration first
require_once '../includes/config.php';

// Then load other required files
require_once '../includes/database.php';
require_once '../includes/functions.php';

// Initialize
$db = new Database();

// Create auth instance
require_once '../includes/auth.php';
$auth = new Auth();
$auth->requireLogin();

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_about'])) {
        $successCount = 0;
        $errorMessages = [];
        
        // Get the arrays from POST
        $section_types = $_POST['section_type'] ?? [];
        $contents = $_POST['content'] ?? [];
        
        // Loop through all sections
        for ($i = 0; $i < count($section_types); $i++) {
            $section_type = $section_types[$i];
            $content = $contents[$i];
            
            // Skip if either is empty
            if (empty($section_type) || empty($content)) {
                continue;
            }
            
            // Check if exists
            $check = $db->fetchOne("SELECT id FROM about_info WHERE section_type = ?", [$section_type]);
            
            if ($check) {
                // Update
                $sql = "UPDATE about_info SET content = ?, updated_at = NOW() WHERE section_type = ?";
                $stmt = $db->prepare($sql);
                $stmt->bind_param("ss", $content, $section_type);
                
                if ($stmt->execute()) {
                    $successCount++;
                } else {
                    $errorMessages[] = "Error updating $section_type: " . $stmt->error;
                }
            } else {
                // Insert
                $sql = "INSERT INTO about_info (section_type, content) VALUES (?, ?)";
                $stmt = $db->prepare($sql);
                $stmt->bind_param("ss", $section_type, $content);
                
                if ($stmt->execute()) {
                    $successCount++;
                } else {
                    $errorMessages[] = "Error adding $section_type: " . $stmt->error;
                }
            }
        }
        
        // Set message
        if ($successCount > 0) {
            $message = "$successCount about section(s) updated successfully!";
            $messageType = 'success';
        } else {
            $message = "No changes were saved.";
            $messageType = 'warning';
        }
        
        // Add error messages if any
        if (!empty($errorMessages)) {
            $message .= " " . implode(" ", $errorMessages);
        }
    }
}

// Fetch all about sections
$aboutSections = $db->fetchAll("SELECT * FROM about_info ORDER BY 
    CASE section_type
        WHEN 'hero_title' THEN 1
        WHEN 'name' THEN 2
        WHEN 'tagline' THEN 3
        WHEN 'description' THEN 4
        WHEN 'email' THEN 5
        WHEN 'phone' THEN 6
        WHEN 'address' THEN 7
        WHEN 'personal_summary' THEN 8
        ELSE 9
    END");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage About Section</title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
    :root {
        --primary-color: #667eea;
        --secondary-color: #764ba2;
        --success-color: #28a745;
        --info-color: #17a2b8;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            min-height: 100vh;
            box-shadow: 3px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h3 {
            font-weight: 600;
            margin-bottom: 0;
        }
        
        .sidebar-header p {
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: white;
        }
        
        .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
        }

        .btn-logout {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 500;
            transition: transform 0.3s ease;
        }
        
        .btn-logout:hover {
            transform: translateY(-2px);
            color: white;
        }
    
    .main-content {
        background-color: #f8f9fa;
        min-height: 100vh;
    }
    
    .navbar {
        background-color: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        padding: 15px 0;
    }
    
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        height: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
    }
    
    .stat-number {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .stat-label {
        color: #6c757d;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .card-primary {
        border-top: 4px solid var(--primary-color);
    }
    
    .card-success {
        border-top: 4px solid var(--success-color);
    }
    
    .card-info {
        border-top: 4px solid var(--info-color);
    }
    
    .card-warning {
        border-top: 4px solid var(--warning-color);
    }
    
    .card-danger {
        border-top: 4px solid var(--danger-color);
    }
    
    .icon-primary { background: rgba(102, 126, 234, 0.1); color: var(--primary-color); }
    .icon-success { background: rgba(40, 167, 69, 0.1); color: var(--success-color); }
    .icon-info { background: rgba(23, 162, 184, 0.1); color: var(--info-color); }
    .icon-warning { background: rgba(255, 193, 7, 0.1); color: var(--warning-color); }
    
    .btn-logout {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border: none;
        color: white;
        padding: 8px 20px;
        border-radius: 5px;
        font-weight: 500;
        transition: transform 0.3s ease;
    }
    
    .btn-logout:hover {
        transform: translateY(-2px);
        color: white;
    }
    
    .welcome-card {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 30px;
    }
    
    .welcome-card h4 {
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .welcome-card p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    .quick-actions {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    
    .action-item {
        display: flex;
        align-items: center;
        padding: 15px;
        border-radius: 8px;
        transition: background-color 0.3s ease;
        text-decoration: none;
        color: #333;
    }
    
    .action-item:hover {
        background-color: #f8f9fa;
        text-decoration: none;
        color: #333;
    }
    
    .action-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-right: 15px;
        color: white;
    }
    
    .action-title {
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .action-desc {
        color: #6c757d;
        font-size: 14px;
    }
    
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px 0;
        margin-bottom: 30px;
        border-radius: 0 0 15px 15px;
    }
    
    .about-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        padding: 25px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
    }
    
    .about-card h5 {
        color: #333;
        font-weight: 600;
        margin-bottom: 15px;
        border-bottom: 2px solid #667eea;
        padding-bottom: 10px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    }
    
    .section-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 5px;
        display: block;
    }
    
    .section-preview {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        padding: 15px;
        margin-top: 10px;
        font-size: 0.9rem;
        color: #6c757d;
    }
    
    .section-preview h6 {
        color: #495057;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .preview-content {
        min-height: 60px;
        padding: 10px;
        background-color: white;
        border-radius: 3px;
    }
</style>
</head>
<body>
    <!-- Include Sidebar -->
    <?php include 'sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1><i class="bi bi-person me-2"></i>Manage About Section</h1>
                        <p class="mb-0">Update your personal information and introduction</p>
                    </div>
                    <a href="dashboard.php" class="btn btn-light">
                        <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
        
        <div class="container">
            <?php if ($message): ?>
                <?php echo displayMessage($messageType, $message); ?>
            <?php endif; ?>
            
            <!-- Update Form -->
            <div class="about-card">
                <h5><i class="bi bi-pencil-square me-2"></i>Edit About Information</h5>
                
                <form method="POST" action="">
                    <div class="row">
                        <?php foreach($aboutSections as $section): ?>
                        <div class="col-md-6 mb-4">
                            <div class="form-group">
                                <label class="section-label">
                                    <i class="bi bi-tag me-1"></i>
                                    <?php 
                                    $labels = [
                                        'hero_title' => 'Hero Title',
                                        'name' => 'Full Name',
                                        'tagline' => 'Tagline',
                                        'description' => 'Hero Description',
                                        'email' => 'Email Address',
                                        'phone' => 'Phone Number',
                                        'address' => 'Address',
                                        'personal_summary' => 'Personal Summary'
                                    ];
                                    echo $labels[$section['section_type']] ?? ucfirst(str_replace('_', ' ', $section['section_type']));
                                    ?>
                                </label>
                                
                                <input type="hidden" name="section_type[]" value="<?php echo e($section['section_type']); ?>">
                                
                                <?php if($section['section_type'] == 'personal_summary'): ?>
                                <textarea class="form-control" name="content[]" rows="4" 
                                          placeholder="Enter <?php echo e($labels[$section['section_type']] ?? $section['section_type']); ?>"><?php echo e($section['content']); ?></textarea>
                                <?php else: ?>
                                <input type="text" class="form-control" name="content[]" 
                                       value="<?php echo e($section['content']); ?>"
                                       placeholder="Enter <?php echo e($labels[$section['section_type']] ?? $section['section_type']); ?>">
                                <?php endif; ?>
                                
                                <!-- Preview -->
                                <div class="section-preview mt-2">
                                    <h6>Preview:</h6>
                                    <div class="preview-content">
                                        <?php echo e($section['content']); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <button type="submit" name="update_about" class="btn btn-primary btn-lg">
                            <i class="bi bi-save me-2"></i>Save All Changes
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Instructions -->
            <div class="about-card">
                <h5><i class="bi bi-info-circle me-2"></i>Instructions</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <h6><i class="bi bi-lightbulb me-2"></i>Tips for Hero Title:</h6>
                            <ul class="mb-0">
                                <li>Use <code>&lt;span class="accent-text"&gt;...&lt;/span&gt;</code> for colored text</li>
                                <li>Keep it short and impactful</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <h6><i class="bi bi-lightbulb me-2"></i>Tips for Tagline:</h6>
                            <ul class="mb-0">
                                <li>Include <code>&lt;span class="typed" data-typed-items="..."&gt;</code> for typing effect</li>
                                <li>Separate items with commas</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-save notification
        const form = document.querySelector('form');
        let isDirty = false;
        
        form.addEventListener('input', function() {
            isDirty = true;
        });
        
        window.addEventListener('beforeunload', function(e) {
            if (isDirty) {
                e.preventDefault();
                e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
            }
        });
        
        form.addEventListener('submit', function() {
            isDirty = false;
        });
    </script>
</body>
</html>