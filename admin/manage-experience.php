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
    if (isset($_POST['add_experience'])) {
        $title = $_POST['title'];
        $company = $_POST['company'];
        $period = $_POST['period'];
        $description = $_POST['description'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "INSERT INTO experience (title, company, period, description, display_order) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssssi", $title, $company, $period, $description, $display_order);
        
        if ($stmt->execute()) {
            $message = "Experience added successfully!";
            $messageType = 'success';
        } else {
            $message = "Error adding experience: " . $stmt->error;
            $messageType = 'error';
        }
    } elseif (isset($_POST['update_experience'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $company = $_POST['company'];
        $period = $_POST['period'];
        $description = $_POST['description'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "UPDATE experience SET title = ?, company = ?, period = ?, description = ?, display_order = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssssii", $title, $company, $period, $description, $display_order, $id);
        
        if ($stmt->execute()) {
            $message = "Experience updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating experience: " . $stmt->error;
            $messageType = 'error';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM experience WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Experience deleted successfully!";
        $messageType = 'success';
    } else {
        $message = "Error deleting experience: " . $stmt->error;
        $messageType = 'error';
    }
}

// Fetch all experience
$experiences = $db->fetchAll("SELECT * FROM experience ORDER BY display_order, id DESC");

// Prepare data for editing
$editExp = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $editExp = $db->fetchOne("SELECT * FROM experience WHERE id = ?", [$id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Experience</title>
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
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 15px 15px;
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #17a2b8;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            padding-left: 30px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: white;
            border: 3px solid #17a2b8;
        }
        
        .btn-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            border: none;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #17a2b8;
            box-shadow: 0 0 0 0.25rem rgba(23, 162, 184, 0.25);
        }
        
        .experience-card {
            background: white;
            border-left: 4px solid #17a2b8;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 0 8px 8px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <?php 
    $pageTitle = "Manage Experience";
    include 'sidebar.php'; 
    ?>
    
    <div class="main-content">
        <div class="page-header">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1><i class="bi bi-briefcase me-2"></i>Manage Experience</h1>
                        <p class="mb-0">Add and manage your professional experience</p>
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
                            <?php echo $editExp ? 'Edit Experience' : 'Add New Experience'; ?>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php if ($editExp): ?>
                                    <input type="hidden" name="id" value="<?php echo e($editExp['id']); ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="title" class="form-label">Job Title *</label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="<?php echo e($editExp['title'] ?? ''); ?>" 
                                           placeholder="e.g., Software Developer Intern" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="company" class="form-label">Company *</label>
                                    <input type="text" class="form-control" id="company" name="company" 
                                           value="<?php echo e($editExp['company'] ?? ''); ?>" 
                                           placeholder="e.g., Google, Microsoft" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="period" class="form-label">Period *</label>
                                    <input type="text" class="form-control" id="period" name="period" 
                                           value="<?php echo e($editExp['period'] ?? ''); ?>" 
                                           placeholder="e.g., June 2023 - Present" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" 
                                              rows="5" placeholder="Describe your responsibilities and achievements"><?php echo e($editExp['description'] ?? ''); ?></textarea>
                                    <small class="text-muted">Use bullet points or short paragraphs</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="display_order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?php echo e($editExp['display_order'] ?? 0); ?>" 
                                           min="0" placeholder="Lower numbers appear first">
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if ($editExp): ?>
                                        <button type="submit" name="update_experience" class="btn btn-warning">
                                            <i class="bi bi-check-circle me-2"></i>Update Experience
                                        </button>
                                        <a href="manage-experience.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle me-2"></i>Cancel Edit
                                        </a>
                                    <?php else: ?>
                                        <button type="submit" name="add_experience" class="btn btn-info">
                                            <i class="bi bi-plus-circle me-2"></i>Add Experience
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Experience List -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-list-check me-2"></i>Experience Timeline (<?php echo count($experiences); ?>)
                        </div>
                        <div class="card-body">
                            <?php if (empty($experiences)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-briefcase fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">No experience added yet. Add your first experience!</p>
                                </div>
                            <?php else: ?>
                                <div class="timeline">
                                    <?php foreach($experiences as $exp): ?>
                                    <div class="timeline-item">
                                        <div class="experience-card">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <div>
                                                    <h5 class="mb-1"><?php echo e($exp['title']); ?></h5>
                                                    <h6 class="text-info mb-1">
                                                        <i class="bi bi-building me-1"></i>
                                                        <?php echo e($exp['company']); ?>
                                                    </h6>
                                                    <span class="badge bg-info">
                                                        <i class="bi bi-calendar me-1"></i>
                                                        <?php echo e($exp['period']); ?>
                                                    </span>
                                                </div>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="?edit=<?php echo e($exp['id']); ?>" class="btn btn-outline-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo e($exp['id']); ?>" 
                                                       class="btn btn-outline-danger"
                                                       onclick="return confirm('Are you sure you want to delete this experience?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            
                                            <?php if ($exp['description']): ?>
                                            <div class="mt-3">
                                                <?php 
                                                $description = nl2br(e($exp['description']));
                                                // Convert asterisks to bullet points
                                                $description = preg_replace('/\*\s*(.*?)(?=\n|$)/', '<li>$1</li>', $description);
                                                if (strpos($description, '<li>') !== false) {
                                                    $description = '<ul class="mb-0">' . $description . '</ul>';
                                                }
                                                echo $description;
                                                ?>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <div class="mt-2 text-muted small">
                                                <i class="bi bi-sort-numeric-down me-1"></i>
                                                Order: <?php echo e($exp['display_order']); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>