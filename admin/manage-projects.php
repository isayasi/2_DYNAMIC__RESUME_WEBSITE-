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
    if (isset($_POST['add_project']) || isset($_POST['update_project'])) {
        $title = $_POST['title'];
        $category = $_POST['category'];
        $description = $_POST['description'];
        $display_order = $_POST['display_order'] ?? 0;
        $is_update = isset($_POST['update_project']);
        $project_id = $is_update ? $_POST['id'] : null;
        
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['project_image'], 'admin/uploads/projects/');
            if ($uploadResult['success']) {
                $image_path = 'admin/uploads/projects/' . $uploadResult['filename'];
                
                // Delete old image if updating
                if ($is_update && !empty($_POST['old_image'])) {
                    deleteFile($_POST['old_image']);
                }
            } else {
                $message = "Error uploading image: " . $uploadResult['error'];
                $messageType = 'error';
            }
        } elseif ($is_update && isset($_POST['keep_image'])) {
            // Keep existing image
            $image_path = $_POST['old_image'];
        }
        
        if (!$message) { // No error from image upload
            if ($is_update) {
                // Update project
                if ($image_path) {
                    $sql = "UPDATE projects SET title = ?, category = ?, description = ?, image_path = ?, display_order = ? WHERE id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->bind_param("ssssii", $title, $category, $description, $image_path, $display_order, $project_id);
                } else {
                    $sql = "UPDATE projects SET title = ?, category = ?, description = ?, display_order = ? WHERE id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->bind_param("sssii", $title, $category, $description, $display_order, $project_id);
                }
                
                if ($stmt->execute()) {
                    $message = "Project updated successfully!";
                    $messageType = 'success';
                } else {
                    $message = "Error updating project: " . $stmt->error;
                    $messageType = 'error';
                }
            } else {
                // Add new project
                $sql = "INSERT INTO projects (title, category, description, image_path, display_order) VALUES (?, ?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                $stmt->bind_param("ssssi", $title, $category, $description, $image_path, $display_order);
                
                if ($stmt->execute()) {
                    $message = "Project added successfully!";
                    $messageType = 'success';
                } else {
                    $message = "Error adding project: " . $stmt->error;
                    $messageType = 'error';
                }
            }
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get project to delete image file
    $project = $db->fetchOne("SELECT image_path FROM projects WHERE id = ?", [$id]);
    
    $sql = "DELETE FROM projects WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Delete associated image file
        if ($project && $project['image_path']) {
            deleteFile($project['image_path']);
        }
        
        $message = "Project deleted successfully!";
        $messageType = 'success';
    } else {
        $message = "Error deleting project: " . $stmt->error;
        $messageType = 'error';
    }
}

// Fetch all projects
$projects = $db->fetchAll("SELECT * FROM projects ORDER BY display_order, category, title");

// Get unique categories
$categories = $db->fetchAll("SELECT DISTINCT category FROM projects ORDER BY category");

// Prepare data for editing
$editProject = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $editProject = $db->fetchOne("SELECT * FROM projects WHERE id = ?", [$id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects</title>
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
            background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 15px 15px;
        }
        
        .project-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            height: 100%;
        }
        
        .project-card:hover {
            transform: translateY(-5px);
        }
        
        .project-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .project-category {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(32, 201, 151, 0.9);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        .btn-teal {
            background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
            border: none;
            color: white;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #20c997;
            box-shadow: 0 0 0 0.25rem rgba(32, 201, 151, 0.25);
        }
        
        .image-preview {
            width: 100%;
            height: 200px;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #f8f9fa;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        
        .category-badge {
            background-color: #d1f7eb;
            color: #20c997;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <?php 
    $pageTitle = "Manage Projects";
    include 'sidebar.php'; 
    ?>
    
    <div class="main-content">
        <div class="page-header">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1><i class="bi bi-images me-2"></i>Manage Projects</h1>
                        <p class="mb-0">Showcase your portfolio projects with images</p>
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
                            <?php echo $editProject ? 'Edit Project' : 'Add New Project'; ?>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" enctype="multipart/form-data">
                                <?php if ($editProject): ?>
                                    <input type="hidden" name="id" value="<?php echo e($editProject['id']); ?>">
                                    <input type="hidden" name="old_image" value="<?php echo e($editProject['image_path'] ?? ''); ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="title" class="form-label">Project Title *</label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="<?php echo e($editProject['title'] ?? ''); ?>" 
                                           placeholder="e.g., E-commerce Website" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo e($cat['category']); ?>" 
                                            <?php echo ($editProject && $editProject['category'] == $cat['category']) ? 'selected' : ''; ?>>
                                            <?php echo e($cat['category']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                        <option value="new_category">-- Add New Category --</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3" id="newCategoryDiv" style="display: none;">
                                    <label for="new_category" class="form-label">New Category Name</label>
                                    <input type="text" class="form-control" id="new_category" name="new_category" 
                                           placeholder="Enter new category name">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Project Description</label>
                                    <textarea class="form-control" id="description" name="description" 
                                              rows="4" placeholder="Describe the project, technologies used, etc."><?php echo e($editProject['description'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="project_image" class="form-label">Project Image</label>
                                    <input type="file" class="form-control" id="project_image" name="project_image" 
                                           accept="image/*" onchange="previewImage(this)">
                                    <small class="text-muted">Recommended: 800x600px, JPG/PNG format, max 5MB</small>
                                    
                                    <!-- Image Preview -->
                                    <div class="image-preview mt-2" id="imagePreview">
                                        <?php if ($editProject && $editProject['image_path']): ?>
                                            <img src="../<?php echo e($editProject['image_path']); ?>" alt="Current Image" id="currentImage">
                                            <div id="previewText" style="display: none;">
                                                <i class="bi bi-image fs-1 text-muted"></i>
                                                <p class="mt-2 text-muted">Image Preview</p>
                                            </div>
                                        <?php else: ?>
                                            <div id="previewText">
                                                <i class="bi bi-image fs-1 text-muted"></i>
                                                <p class="mt-2 text-muted">Image Preview</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if ($editProject && $editProject['image_path']): ?>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="keep_image" id="keep_image" checked>
                                        <label class="form-check-label" for="keep_image">
                                            Keep current image
                                        </label>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="display_order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?php echo e($editProject['display_order'] ?? 0); ?>" 
                                           min="0" placeholder="Lower numbers appear first">
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if ($editProject): ?>
                                        <button type="submit" name="update_project" class="btn btn-warning">
                                            <i class="bi bi-check-circle me-2"></i>Update Project
                                        </button>
                                        <a href="manage-projects.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle me-2"></i>Cancel Edit
                                        </a>
                                    <?php else: ?>
                                        <button type="submit" name="add_project" class="btn btn-teal">
                                            <i class="bi bi-plus-circle me-2"></i>Add Project
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
               <!-- Projects Gallery -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-grid me-2"></i>Projects Gallery (<?php echo count($projects); ?>)
                        </div>
                        <div class="card-body">
                            <?php if (empty($projects)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-images fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">No projects added yet. Add your first project!</p>
                                </div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach($projects as $project): ?>
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="project-card">
                                            <div class="position-relative">
                                                <?php if ($project['image_path']): 
                                                    // Determine correct path
                                                    $imageSrc = strpos($project['image_path'], 'assets/') === 0 
                                                                ? '../' . $project['image_path'] // old SQL images
                                                                : $project['image_path'];        // new uploads
                                                ?>
                                                <img src="<?php echo e($imageSrc); ?>" 
                                                    class="project-image" alt="<?php echo e($project['title']); ?>">
                                                <?php else: ?>
                                                <div class="project-image bg-light d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-image fs-1 text-muted"></i>
                                                </div>
                                                <?php endif; ?>
                                                <span class="project-category"><?php echo e($project['category']); ?></span>
                                            </div>
                                            <div class="p-3">
                                                <h6 class="mb-2"><?php echo e($project['title']); ?></h6>
                                                <?php if ($project['description']): ?>
                                                <p class="small text-muted mb-2" style="height: 60px; overflow: hidden;">
                                                    <?php echo e(substr($project['description'], 0, 100)); ?>...
                                                </p>
                                                <?php endif; ?>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="text-muted small">
                                                        <i class="bi bi-sort-numeric-down me-1"></i>
                                                        <?php echo e($project['display_order']); ?>
                                                    </span>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="?edit=<?php echo e($project['id']); ?>" class="btn btn-outline-warning">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="?delete=<?php echo e($project['id']); ?>" 
                                                        class="btn btn-outline-danger"
                                                        onclick="return confirm('Are you sure you want to delete this project?')">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                    
                    <!-- Projects by Category -->
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-tags me-2"></i>Projects by Category
                        </div>
                        <div class="card-body">
                            <?php 
                            $projectsByCategory = [];
                            foreach ($projects as $project) {
                                $category = $project['category'];
                                if (!isset($projectsByCategory[$category])) {
                                    $projectsByCategory[$category] = [];
                                }
                                $projectsByCategory[$category][] = $project;
                            }
                            ?>
                            
                            <?php foreach($projectsByCategory as $category => $catProjects): ?>
                            <div class="mb-4">
                                <h6 class="d-flex align-items-center mb-3">
                                    <span class="category-badge me-2">
                                        <?php echo e($category); ?>
                                    </span>
                                    <span class="badge bg-teal"><?php echo count($catProjects); ?> projects</span>
                                </h6>
                                <div class="row row-cols-1 row-cols-md-2 g-3">
                                    <?php foreach($catProjects as $project): ?>
                                    <div class="col">
                                        <div class="d-flex p-2 border rounded">
                                            <?php if ($project['image_path']): ?>
                                            <img src="../<?php echo e($project['image_path']); ?>" 
                                                 class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                            <?php else: ?>
                                            <div class="rounded me-3 bg-light d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-bold small"><?php echo e($project['title']); ?></div>
                                                <small class="text-muted">Order: <?php echo e($project['display_order']); ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const previewText = document.getElementById('previewText');
            const currentImage = document.getElementById('currentImage');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    if (currentImage) {
                        currentImage.style.display = 'none';
                    }
                    if (previewText) {
                        previewText.style.display = 'none';
                    }
                    
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.maxWidth = '100%';
                    img.style.maxHeight = '200px';
                    img.style.objectFit = 'cover';
                    
                    // Clear previous preview
                    while (preview.firstChild) {
                        preview.removeChild(preview.firstChild);
                    }
                    
                    preview.appendChild(img);
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Show/hide new category input
        const categorySelect = document.getElementById('category');
        const newCategoryDiv = document.getElementById('newCategoryDiv');
        
        categorySelect.addEventListener('change', function() {
            if (this.value === 'new_category') {
                newCategoryDiv.style.display = 'block';
                document.getElementById('new_category').required = true;
            } else {
                newCategoryDiv.style.display = 'none';
                document.getElementById('new_category').required = false;
            }
        });
        
        // Set category for new category
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            if (categorySelect.value === 'new_category') {
                const newCategory = document.getElementById('new_category').value.trim();
                if (newCategory) {
                    // Create a hidden input with the actual category value
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'category';
                    hiddenInput.value = newCategory;
                    form.appendChild(hiddenInput);
                    
                    // Remove the select value to prevent conflict
                    categorySelect.disabled = true;
                }
            }
        });
    </script>
</body>
</html>