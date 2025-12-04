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

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_education'])) {
        $degree = $_POST['degree'];
        $institution = $_POST['institution'];
        $period = $_POST['period'];
        $description = $_POST['description'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "INSERT INTO education (degree, institution, period, description, display_order) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssssi", $degree, $institution, $period, $description, $display_order);
        
        if ($stmt->execute()) {
            $message = "Education added successfully!";
            $messageType = 'success';
        } else {
            $message = "Error adding education: " . $stmt->error;
            $messageType = 'error';
        }
    } elseif (isset($_POST['update_education'])) {
        $id = $_POST['id'];
        $degree = $_POST['degree'];
        $institution = $_POST['institution'];
        $period = $_POST['period'];
        $description = $_POST['description'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "UPDATE education SET degree = ?, institution = ?, period = ?, description = ?, display_order = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssssii", $degree, $institution, $period, $description, $display_order, $id);
        
        if ($stmt->execute()) {
            $message = "Education updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating education: " . $stmt->error;
            $messageType = 'error';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM education WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Education deleted successfully!";
        $messageType = 'success';
    } else {
        $message = "Error deleting education: " . $stmt->error;
        $messageType = 'error';
    }
}

// Fetch all education
$education = $db->fetchAll("SELECT * FROM education ORDER BY display_order, id DESC");

// Prepare data for editing
$editEdu = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $editEdu = $db->fetchOne("SELECT * FROM education WHERE id = ?", [$id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Education</title>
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
        .page-header {
            background: linear-gradient(135deg, #6f42c1 0%, #6610f2 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 15px 15px;
        }
        
        .education-card {
            background: white;
            border-left: 4px solid #6f42c1;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 0 8px 8px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            position: relative;
        }
        
        .education-card::before {
            content: '\F5E6';
            font-family: 'bootstrap-icons';
            position: absolute;
            left: -25px;
            top: 20px;
            width: 40px;
            height: 40px;
            background: #6f42c1;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        
        .btn-purple {
            background: linear-gradient(135deg, #6f42c1 0%, #6610f2 100%);
            border: none;
            color: white;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #6f42c1;
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.25);
        }
        
        .institution-badge {
            background-color: #e9ecef;
            color: #6f42c1;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <?php 
    $pageTitle = "Manage Education";
    include 'sidebar.php'; 
    ?>
    
    <div class="main-content">
        <div class="page-header">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1><i class="bi bi-mortarboard me-2"></i>Manage Education</h1>
                        <p class="mb-0">Add and manage your educational background</p>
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
            
            <div class="row">
                <!-- Add/Edit Form -->
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-plus-circle me-2"></i>
                            <?php echo $editEdu ? 'Edit Education' : 'Add New Education'; ?>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php if ($editEdu): ?>
                                    <input type="hidden" name="id" value="<?php echo e($editEdu['id']); ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="degree" class="form-label">Degree/Certificate *</label>
                                    <input type="text" class="form-control" id="degree" name="degree" 
                                           value="<?php echo e($editEdu['degree'] ?? ''); ?>" 
                                           placeholder="e.g., Bachelor of Science in Computer Science" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="institution" class="form-label">Institution *</label>
                                    <input type="text" class="form-control" id="institution" name="institution" 
                                           value="<?php echo e($editEdu['institution'] ?? ''); ?>" 
                                           placeholder="e.g., University Name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="period" class="form-label">Period *</label>
                                    <input type="text" class="form-control" id="period" name="period" 
                                           value="<?php echo e($editEdu['period'] ?? ''); ?>" 
                                           placeholder="e.g., 2020 - 2024" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description/Achievements</label>
                                    <textarea class="form-control" id="description" name="description" 
                                              rows="4" placeholder="Describe your achievements, relevant courses, etc."><?php echo e($editEdu['description'] ?? ''); ?></textarea>
                                    <small class="text-muted">Optional: Include GPA, honors, relevant courses</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="display_order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?php echo e($editEdu['display_order'] ?? 0); ?>" 
                                           min="0" placeholder="Lower numbers appear first">
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if ($editEdu): ?>
                                        <button type="submit" name="update_education" class="btn btn-warning">
                                            <i class="bi bi-check-circle me-2"></i>Update Education
                                        </button>
                                        <a href="manage-education.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle me-2"></i>Cancel Edit
                                        </a>
                                    <?php else: ?>
                                        <button type="submit" name="add_education" class="btn btn-purple">
                                            <i class="bi bi-plus-circle me-2"></i>Add Education
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Education List -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-list-check me-2"></i>Education History (<?php echo count($education); ?>)
                        </div>
                        <div class="card-body">
                            <?php if (empty($education)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-mortarboard fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">No education added yet. Add your first education!</p>
                                </div>
                            <?php else: ?>
                                <?php foreach($education as $edu): ?>
                                <div class="education-card">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h5 class="mb-1"><?php echo e($edu['degree']); ?></h5>
                                            <div class="d-flex align-items-center gap-3 mb-2">
                                                <span class="institution-badge">
                                                    <i class="bi bi-building me-1"></i>
                                                    <?php echo e($edu['institution']); ?>
                                                </span>
                                                <span class="badge bg-purple">
                                                    <i class="bi bi-calendar me-1"></i>
                                                    <?php echo e($edu['period']); ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <a href="?edit=<?php echo e($edu['id']); ?>" class="btn btn-outline-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="?delete=<?php echo e($edu['id']); ?>" 
                                               class="btn btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this education?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                    
                                    <?php if ($edu['description']): ?>
                                    <div class="mt-3">
                                        <?php echo nl2br(e($edu['description'])); ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="mt-3 text-muted small">
                                        <i class="bi bi-sort-numeric-down me-1"></i>
                                        Order: <?php echo e($edu['display_order']); ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <style>
        .bg-purple { background-color: #6f42c1 !important; }
    </style>
</body>
</html>