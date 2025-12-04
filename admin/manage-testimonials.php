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
    if (isset($_POST['add_testimonial']) || isset($_POST['update_testimonial'])) {
        $name = $_POST['name'];
        $position = $_POST['position'];
        $content = $_POST['content'];
        $display_order = $_POST['display_order'] ?? 0;
        $is_update = isset($_POST['update_testimonial']);
        $testimonial_id = $is_update ? $_POST['id'] : null;
        
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['person_image']) && $_FILES['person_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['person_image'], 'admin/uploads/testimonials/');
            if ($uploadResult['success']) {
                $image_path = 'admin/uploads/testimonials/' . $uploadResult['filename'];
                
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
                // Update testimonial
                if ($image_path) {
                    $sql = "UPDATE testimonials SET name = ?, position = ?, content = ?, image_path = ?, display_order = ? WHERE id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->bind_param("ssssii", $name, $position, $content, $image_path, $display_order, $testimonial_id);
                } else {
                    $sql = "UPDATE testimonials SET name = ?, position = ?, content = ?, display_order = ? WHERE id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->bind_param("sssii", $name, $position, $content, $display_order, $testimonial_id);
                }
                
                if ($stmt->execute()) {
                    $message = "Testimonial updated successfully!";
                    $messageType = 'success';
                } else {
                    $message = "Error updating testimonial: " . $stmt->error;
                    $messageType = 'error';
                }
            } else {
                // Add new testimonial
                $sql = "INSERT INTO testimonials (name, position, content, image_path, display_order) VALUES (?, ?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                $stmt->bind_param("ssssi", $name, $position, $content, $image_path, $display_order);
                
                if ($stmt->execute()) {
                    $message = "Testimonial added successfully!";
                    $messageType = 'success';
                } else {
                    $message = "Error adding testimonial: " . $stmt->error;
                    $messageType = 'error';
                }
            }
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get testimonial to delete image file
    $testimonial = $db->fetchOne("SELECT image_path FROM testimonials WHERE id = ?", [$id]);
    
    $sql = "DELETE FROM testimonials WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Delete associated image file
        if ($testimonial && $testimonial['image_path']) {
            deleteFile($testimonial['image_path']);
        }
        
        $message = "Testimonial deleted successfully!";
        $messageType = 'success';
    } else {
        $message = "Error deleting testimonial: " . $stmt->error;
        $messageType = 'error';
    }
}

// Fetch all testimonials
$testimonials = $db->fetchAll("SELECT * FROM testimonials ORDER BY display_order, name");

// Prepare data for editing
$editTestimonial = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $editTestimonial = $db->fetchOne("SELECT * FROM testimonials WHERE id = ?", [$id]);
}

// Image path helper function
function getTestimonialImagePath($imagePath) {
    if (empty($imagePath)) {
        return 'assets/img/testimonials/default-avatar.jpg';
    }
    
    if (strpos($imagePath, 'assets/') === 0) {
        return $imagePath;
    } else {
        return 'admin/' . $imagePath; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Testimonials</title>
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
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 15px 15px;
        }
        
        .testimonial-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border-left: 4px solid #dc3545;
            height: 100%;
        }
        
        .testimonial-image {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 15px;
            border: 3px solid #dc3545;
        }
        
        .quote-icon {
            color: #dc3545;
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
        }
        
        .image-preview-container {
            width: 100px;
            height: 100px;
            margin: 10px auto;
            position: relative;
        }
        
        .image-preview {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #dee2e6;
        }
        
        .image-placeholder {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #f8f9fa;
            border: 3px dashed #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
        
        .position-badge {
            background-color: #f8d7da;
            color: #721c24;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
        }
    </style>
</head>
<body>
    <?php 
    $pageTitle = "Manage Testimonials";
    include 'sidebar.php'; 
    ?>
    
    <div class="main-content">
        <div class="page-header">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1><i class="bi bi-chat-quote me-2"></i>Manage Testimonials</h1>
                        <p class="mb-0">Add and manage client testimonials and reviews</p>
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
                            <?php echo $editTestimonial ? 'Edit Testimonial' : 'Add New Testimonial'; ?>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" enctype="multipart/form-data">
                                <?php if ($editTestimonial): ?>
                                    <input type="hidden" name="id" value="<?php echo e($editTestimonial['id']); ?>">
                                    <input type="hidden" name="old_image" value="<?php echo e($editTestimonial['image_path'] ?? ''); ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="name" class="form-label">Person's Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo e($editTestimonial['name'] ?? ''); ?>" 
                                           placeholder="e.g., John Smith" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="position" class="form-label">Position/Company</label>
                                    <input type="text" class="form-control" id="position" name="position" 
                                           value="<?php echo e($editTestimonial['position'] ?? ''); ?>" 
                                           placeholder="e.g., CEO at Company Inc.">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="content" class="form-label">Testimonial Content *</label>
                                    <textarea class="form-control" id="content" name="content" 
                                              rows="4" placeholder="What they said about your work..." required><?php echo e($editTestimonial['content'] ?? ''); ?></textarea>
                                    <small class="text-muted">Keep it concise and impactful</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="person_image" class="form-label">Person's Photo</label>
                                    <input type="file" class="form-control" id="person_image" name="person_image" 
                                           accept="image/*" onchange="previewTestimonialImage(this)">
                                    <small class="text-muted">Optional: Square photo, max 5MB</small>
                                    
                                    <!-- Image Preview -->
                                    <div class="image-preview-container mt-2">
                                        <?php 
                                        if ($editTestimonial && $editTestimonial['image_path']): 
                                            $editImagePath = getTestimonialImagePath($editTestimonial['image_path']);
                                        ?>
                                            <img src="../<?php echo e($editImagePath); ?>" 
                                                class="image-preview" alt="Current Image" id="currentTestimonialImage">
                                            <div id="testimonialPreviewPlaceholder" style="display: none;">
                                                <div class="image-placeholder">
                                                    <i class="bi bi-person fs-3"></i>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div id="testimonialPreviewPlaceholder">
                                                <div class="image-placeholder">
                                                    <i class="bi bi-person fs-3"></i>
                                                </div>
                                            </div>
                                            <img src="" class="image-preview" alt="Preview" id="currentTestimonialImage" style="display: none;">
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if ($editTestimonial && $editTestimonial['image_path']): ?>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="keep_image" id="keep_image" checked>
                                        <label class="form-check-label" for="keep_image">
                                            Keep current photo
                                        </label>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="display_order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?php echo e($editTestimonial['display_order'] ?? 0); ?>" 
                                           min="0" placeholder="Lower numbers appear first">
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if ($editTestimonial): ?>
                                        <button type="submit" name="update_testimonial" class="btn btn-warning">
                                            <i class="bi bi-check-circle me-2"></i>Update Testimonial
                                        </button>
                                        <a href="manage-testimonials.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle me-2"></i>Cancel Edit
                                        </a>
                                    <?php else: ?>
                                        <button type="submit" name="add_testimonial" class="btn btn-danger">
                                            <i class="bi bi-plus-circle me-2"></i>Add Testimonial
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonials Grid -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-chat-square-quote me-2"></i>All Testimonials (<?php echo count($testimonials); ?>)
                        </div>
                        <div class="card-body">
                            <?php if (empty($testimonials)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-chat-quote fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">No testimonials added yet. Add your first testimonial!</p>
                                </div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach($testimonials as $testimonial): 
                                        $imagePath = getTestimonialImagePath($testimonial['image_path']);
                                    ?>
                                    <div class="col-md-6 mb-4">
                                        <div class="testimonial-card">
                                            <div class="text-center">
                                                <?php if ($testimonial['image_path']): ?>
                                                <img src="../<?php echo e($imagePath); ?>" 
                                                     class="testimonial-image" alt="<?php echo e($testimonial['name']); ?>"
                                                     onerror="this.onerror=null; this.src='../assets/img/testimonials/default-avatar.jpg';">
                                                <?php else: ?>
                                                <div class="testimonial-image bg-light d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-person fs-2 text-muted"></i>
                                                </div>
                                                <?php endif; ?>
                                                
                                                <div class="quote-icon">
                                                    <i class="bi bi-quote"></i>
                                                </div>
                                                
                                                <p class="mb-3">"<?php echo e($testimonial['content']); ?>"</p>
                                                
                                                <h6 class="mb-1"><?php echo e($testimonial['name']); ?></h6>
                                                <?php if ($testimonial['position']): ?>
                                                <div class="position-badge mb-3"><?php echo e($testimonial['position']); ?></div>
                                                <?php endif; ?>
                                                
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="text-muted small">
                                                        <i class="bi bi-sort-numeric-down me-1"></i>
                                                        <?php echo e($testimonial['display_order']); ?>
                                                    </span>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="?edit=<?php echo e($testimonial['id']); ?>" class="btn btn-outline-warning">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="?delete=<?php echo e($testimonial['id']); ?>" 
                                                           class="btn btn-outline-danger"
                                                           onclick="return confirm('Are you sure you want to delete this testimonial?')">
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
                    
                    <!-- Testimonials Table -->
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-list-check me-2"></i>Testimonials List
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Photo</th>
                                            <th>Name</th>
                                            <th>Position</th>
                                            <th>Testimonial</th>
                                            <th>Order</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($testimonials as $index => $testimonial): 
                                        $imagePath = getTestimonialImagePath($testimonial['image_path']);
                                    ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td>
                                            <?php if ($testimonial['image_path']): ?>
                                            <img src="../<?php echo e($imagePath); ?>" 
                                                class="rounded-circle" width="40" height="40" alt="<?php echo e($testimonial['name']); ?>"
                                                onerror="this.onerror=null; this.src='../assets/img/testimonials/default-avatar.jpg';">
                                            <?php else: ?>
                                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" 
                                                style="width: 40px; height: 40px;">
                                                <i class="bi bi-person text-muted"></i>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                            <td>
                                                <strong><?php echo e($testimonial['name']); ?></strong>
                                            </td>
                                            <td>
                                                <?php if ($testimonial['position']): ?>
                                                <small><?php echo e($testimonial['position']); ?></small>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <small class="text-muted">"<?php echo e(substr($testimonial['content'], 0, 50)); ?>..."</small>
                                            </td>
                                            <td><?php echo e($testimonial['display_order']); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="?edit=<?php echo e($testimonial['id']); ?>" class="btn btn-outline-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo e($testimonial['id']); ?>" 
                                                       class="btn btn-outline-danger"
                                                       onclick="return confirm('Are you sure you want to delete this testimonial?')">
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
        // Testimonial image preview
        function previewTestimonialImage(input) {
            const previewPlaceholder = document.getElementById('testimonialPreviewPlaceholder');
            const currentImage = document.getElementById('currentTestimonialImage');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    if (previewPlaceholder) {
                        previewPlaceholder.style.display = 'none';
                    }
                    
                    currentImage.src = e.target.result;
                    currentImage.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Handle keep image checkbox
        const keepImageCheckbox = document.getElementById('keep_image');
        const personImageInput = document.getElementById('person_image');
        
        if (keepImageCheckbox) {
            keepImageCheckbox.addEventListener('change', function() {
                personImageInput.disabled = this.checked;
                personImageInput.required = !this.checked;
            });
            
            // Initialize on page load
            personImageInput.disabled = keepImageCheckbox.checked;
            personImageInput.required = !keepImageCheckbox.checked;
        }
    </script>
</body>
</html>