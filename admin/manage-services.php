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
    if (isset($_POST['add_service'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $icon_class = $_POST['icon_class'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "INSERT INTO services (title, description, icon_class, display_order) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("sssi", $title, $description, $icon_class, $display_order);
        
        if ($stmt->execute()) {
            $message = "Service added successfully!";
            $messageType = 'success';
        } else {
            $message = "Error adding service: " . $stmt->error;
            $messageType = 'error';
        }
    } elseif (isset($_POST['update_service'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $icon_class = $_POST['icon_class'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "UPDATE services SET title = ?, description = ?, icon_class = ?, display_order = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("sssii", $title, $description, $icon_class, $display_order, $id);
        
        if ($stmt->execute()) {
            $message = "Service updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating service: " . $stmt->error;
            $messageType = 'error';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM services WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Service deleted successfully!";
        $messageType = 'success';
    } else {
        $message = "Error deleting service: " . $stmt->error;
        $messageType = 'error';
    }
}

// Fetch all services
$services = $db->fetchAll("SELECT * FROM services ORDER BY display_order, title");

// Prepare data for editing
$editService = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $editService = $db->fetchOne("SELECT * FROM services WHERE id = ?", [$id]);
}

// Bootstrap Icons list
$bootstrapIcons = [
    'bi bi-code-slash', 'bi bi-laptop', 'bi bi-robot', 'bi bi-database', 'bi bi-tools',
    'bi bi-journal-text', 'bi bi-mobile', 'bi bi-cloud', 'bi bi-shield-check',
    'bi bi-graph-up', 'bi bi-palette', 'bi bi-cart', 'bi bi-chat-dots', 'bi bi-search',
    'bi bi-lightbulb', 'bi bi-globe', 'bi bi-server', 'bi bi-terminal', 'bi bi-puzzle',
    'bi bi-box', 'bi bi-cpu', 'bi bi-display', 'bi bi-phone', 'bi bi-tablet'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services</title>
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
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 15px 15px;
        }
        
        .service-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            height: 100%;
            border-top: 4px solid #6c757d;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
        }
        
        .service-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 20px;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            border: none;
            color: white;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #6c757d;
            box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.25);
        }
        
        .icon-preview {
            width: 60px;
            height: 60px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 10px auto;
            color: #6c757d;
        }
        
        .icon-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            max-height: 200px;
            overflow-y: auto;
            padding: 10px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            background: #f8f9fa;
        }
        
        .icon-option {
            padding: 10px;
            text-align: center;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .icon-option:hover, .icon-option.selected {
            background-color: #6c757d;
            color: white;
        }
        
        .icon-option i {
            font-size: 20px;
            display: block;
            margin-bottom: 5px;
        }
        
        .icon-option span {
            font-size: 10px;
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <?php 
    $pageTitle = "Manage Services";
    include 'sidebar.php'; 
    ?>
    
    <div class="main-content">
        <div class="page-header">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1><i class="bi bi-hdd-stack me-2"></i>Manage Services</h1>
                        <p class="mb-0">Add and manage the services you offer</p>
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
                            <?php echo $editService ? 'Edit Service' : 'Add New Service'; ?>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php if ($editService): ?>
                                    <input type="hidden" name="id" value="<?php echo e($editService['id']); ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="title" class="form-label">Service Title *</label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="<?php echo e($editService['title'] ?? ''); ?>" 
                                           placeholder="e.g., Web Development" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control" id="description" name="description" 
                                              rows="3" placeholder="Describe the service you offer" required><?php echo e($editService['description'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="icon_class" class="form-label">Icon *</label>
                                    <input type="text" class="form-control" id="icon_class" name="icon_class" 
                                           value="<?php echo e($editService['icon_class'] ?? ''); ?>" 
                                           placeholder="e.g., bi bi-code-slash" required readonly>
                                    <small class="text-muted">Select an icon from below</small>
                                    
                                    <!-- Icon Preview -->
                                    <div class="icon-preview" id="iconPreview">
                                        <?php if ($editService && $editService['icon_class']): ?>
                                            <i class="<?php echo e($editService['icon_class']); ?>"></i>
                                        <?php else: ?>
                                            <i class="bi bi-question-circle"></i>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Icon Selector -->
                                    <div class="mt-2">
                                        <small class="text-muted d-block mb-2">Select Icon:</small>
                                        <div class="icon-grid" id="iconGrid">
                                            <?php foreach($bootstrapIcons as $icon): ?>
                                            <div class="icon-option <?php echo (($editService && $editService['icon_class'] == $icon) ? 'selected' : ''); ?>" 
                                                 data-icon="<?php echo e($icon); ?>">
                                                <i class="<?php echo e($icon); ?>"></i>
                                                <span><?php echo str_replace('bi bi-', '', $icon); ?></span>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="display_order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?php echo e($editService['display_order'] ?? 0); ?>" 
                                           min="0" placeholder="Lower numbers appear first">
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if ($editService): ?>
                                        <button type="submit" name="update_service" class="btn btn-warning">
                                            <i class="bi bi-check-circle me-2"></i>Update Service
                                        </button>
                                        <a href="manage-services.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle me-2"></i>Cancel Edit
                                        </a>
                                    <?php else: ?>
                                        <button type="submit" name="add_service" class="btn btn-secondary">
                                            <i class="bi bi-plus-circle me-2"></i>Add Service
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Services Grid -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-grid me-2"></i>All Services (<?php echo count($services); ?>)
                        </div>
                        <div class="card-body">
                            <?php if (empty($services)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-hdd-stack fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">No services added yet. Add your first service!</p>
                                </div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach($services as $service): ?>
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="service-card">
                                            <div class="service-icon">
                                                <i class="<?php echo e($service['icon_class']); ?>"></i>
                                            </div>
                                            <h5 class="mb-3"><?php echo e($service['title']); ?></h5>
                                            <p class="small text-muted mb-3"><?php echo e($service['description']); ?></p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-muted small">
                                                    <i class="bi bi-sort-numeric-down me-1"></i>
                                                    <?php echo e($service['display_order']); ?>
                                                </span>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="?edit=<?php echo e($service['id']); ?>" class="btn btn-outline-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo e($service['id']); ?>" 
                                                       class="btn btn-outline-danger"
                                                       onclick="return confirm('Are you sure you want to delete this service?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Services Summary -->
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-list-check me-2"></i>Services List
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Icon</th>
                                            <th>Service</th>
                                            <th>Description</th>
                                            <th>Order</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($services as $index => $service): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td>
                                                <i class="<?php echo e($service['icon_class']); ?> fs-5 text-secondary"></i>
                                            </td>
                                            <td>
                                                <strong><?php echo e($service['title']); ?></strong>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?php echo e(substr($service['description'], 0, 80)); ?>...</small>
                                            </td>
                                            <td><?php echo e($service['display_order']); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="?edit=<?php echo e($service['id']); ?>" class="btn btn-outline-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo e($service['id']); ?>" 
                                                       class="btn btn-outline-danger"
                                                       onclick="return confirm('Are you sure you want to delete this service?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Icon selection
        const iconOptions = document.querySelectorAll('.icon-option');
        const iconInput = document.getElementById('icon_class');
        const iconPreview = document.getElementById('iconPreview');
        
        iconOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Remove selected class from all options
                iconOptions.forEach(opt => opt.classList.remove('selected'));
                
                // Add selected class to clicked option
                this.classList.add('selected');
                
                // Get icon class
                const iconClass = this.getAttribute('data-icon');
                
                // Update input and preview
                iconInput.value = iconClass;
                iconPreview.innerHTML = `<i class="${iconClass}"></i>`;
            });
        });
        
        // Initialize icon selection if editing
        <?php if ($editService && $editService['icon_class']): ?>
        const currentIcon = "<?php echo e($editService['icon_class']); ?>";
        document.querySelectorAll('.icon-option').forEach(option => {
            if (option.getAttribute('data-icon') === currentIcon) {
                option.classList.add('selected');
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>