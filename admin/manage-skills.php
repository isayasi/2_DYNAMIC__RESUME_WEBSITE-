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
    if (isset($_POST['add_skill'])) {
        // Add new skill
        $category = $_POST['category'];
        $skill_name = $_POST['skill_name'];
        $proficiency = $_POST['proficiency'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "INSERT INTO technical_skills (category, skill_name, proficiency, display_order) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssii", $category, $skill_name, $proficiency, $display_order);
        
        if ($stmt->execute()) {
            $message = "Skill added successfully!";
            $messageType = 'success';
        } else {
            $message = "Error adding skill: " . $stmt->error;
            $messageType = 'error';
        }
    } elseif (isset($_POST['update_skill'])) {
        // Update skill
        $id = $_POST['id'];
        $category = $_POST['category'];
        $skill_name = $_POST['skill_name'];
        $proficiency = $_POST['proficiency'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "UPDATE technical_skills SET category = ?, skill_name = ?, proficiency = ?, display_order = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssiii", $category, $skill_name, $proficiency, $display_order, $id);
        
        if ($stmt->execute()) {
            $message = "Skill updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating skill: " . $stmt->error;
            $messageType = 'error';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM technical_skills WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Skill deleted successfully!";
        $messageType = 'success';
    } else {
        $message = "Error deleting skill: " . $stmt->error;
        $messageType = 'error';
    }
}

// Fetch all skills
$skills = $db->fetchAll("SELECT * FROM technical_skills ORDER BY category, display_order, skill_name");

// Get unique categories
$categories = $db->fetchAll("SELECT DISTINCT category FROM technical_skills ORDER BY category");

// Prepare data for editing
$editSkill = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $editSkill = $db->fetchOne("SELECT * FROM technical_skills WHERE id = ?", [$id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Technical Skills</title>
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
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 15px 15px;
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border: none;
            margin-bottom: 20px;
            
        }

        .card-header {
            background-color: white;
            border-bottom: 2px solid #28a745;
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .skill-progress {
            height: 20px;
            border-radius: 10px;
            margin-top: 5px;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            border: none;
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(40, 167, 69, 0.05);
        }
        
        .badge-category {
            background-color: #e9f7ef;
            color: #28a745;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 20px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
        }
        
        .skill-item {
            border-left: 4px solid #28a745;
            padding-left: 15px;
            margin-bottom: 20px;
        }

    </style>
</head>
<body>
    <!-- Include Sidebar -->
    <?php 
    $pageTitle = "Manage Technical Skills";
    include 'sidebar.php'; 
    ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1><i class="bi bi-code-slash me-2"></i>Manage Technical Skills</h1>
                        <p class="mb-0">Add, edit, or remove your technical skills</p>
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
                            <?php echo $editSkill ? 'Edit Skill' : 'Add New Skill'; ?>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php if ($editSkill): ?>
                                    <input type="hidden" name="id" value="<?php echo e($editSkill['id']); ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo e($cat['category']); ?>" 
                                            <?php echo ($editSkill && $editSkill['category'] == $cat['category']) ? 'selected' : ''; ?>>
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
                                    <label for="skill_name" class="form-label">Skill Name *</label>
                                    <input type="text" class="form-control" id="skill_name" name="skill_name" 
                                           value="<?php echo e($editSkill['skill_name'] ?? ''); ?>" 
                                           placeholder="e.g., JavaScript, Python, React" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="proficiency" class="form-label">Proficiency Level *</label>
                                    <input type="range" class="form-range" id="proficiency" name="proficiency" 
                                           min="0" max="100" value="<?php echo e($editSkill['proficiency'] ?? 50); ?>">
                                    <div class="d-flex justify-content-between">
                                        <small>Beginner</small>
                                        <span id="proficiencyValue" class="fw-bold"><?php echo e($editSkill['proficiency'] ?? 50); ?>%</span>
                                        <small>Expert</small>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="display_order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?php echo e($editSkill['display_order'] ?? 0); ?>" 
                                           min="0" placeholder="Lower numbers appear first">
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if ($editSkill): ?>
                                        <button type="submit" name="update_skill" class="btn btn-warning">
                                            <i class="bi bi-check-circle me-2"></i>Update Skill
                                        </button>
                                        <a href="manage-skills.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle me-2"></i>Cancel Edit
                                        </a>
                                    <?php else: ?>
                                        <button type="submit" name="add_skill" class="btn btn-success">
                                            <i class="bi bi-plus-circle me-2"></i>Add Skill
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Skills List -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-list-check me-2"></i>All Skills (<?php echo count($skills); ?>)
                        </div>
                        <div class="card-body">
                            <?php if (empty($skills)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-code-slash fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">No skills added yet. Add your first skill!</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Skill</th>
                                                <th>Category</th>
                                                <th>Proficiency</th>
                                                <th>Order</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($skills as $index => $skill): ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td>
                                                    <strong><?php echo e($skill['skill_name']); ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge-category"><?php echo e($skill['category']); ?></span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-grow-1 me-3">
                                                            <div class="progress skill-progress">
                                                                <div class="progress-bar bg-success" role="progressbar" 
                                                                     style="width: <?php echo e($skill['proficiency']); ?>%"></div>
                                                            </div>
                                                        </div>
                                                        <span class="fw-bold"><?php echo e($skill['proficiency']); ?>%</span>
                                                    </div>
                                                </td>
                                                <td><?php echo e($skill['display_order']); ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="?edit=<?php echo e($skill['id']); ?>" class="btn btn-outline-warning">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="?delete=<?php echo e($skill['id']); ?>" 
                                                           class="btn btn-outline-danger"
                                                           onclick="return confirm('Are you sure you want to delete this skill?')">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Categories Summary -->
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-tags me-2"></i>Skills by Category
                        </div>
                        <div class="card-body">
                            <?php 
                            $skillsByCategory = [];
                            foreach ($skills as $skill) {
                                $category = $skill['category'];
                                if (!isset($skillsByCategory[$category])) {
                                    $skillsByCategory[$category] = [];
                                }
                                $skillsByCategory[$category][] = $skill;
                            }
                            ?>
                            
                            <?php foreach($skillsByCategory as $category => $categorySkills): ?>
                            <div class="skill-item">
                                <h6 class="mb-2">
                                    <i class="bi bi-folder me-1"></i>
                                    <?php echo e($category); ?>
                                    <span class="badge bg-success ms-2"><?php echo count($categorySkills); ?> skills</span>
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach($categorySkills as $skill): ?>
                                    <span class="badge bg-light text-dark border">
                                        <?php echo e($skill['skill_name']); ?> (<?php echo e($skill['proficiency']); ?>%)
                                    </span>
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
        // Update proficiency value display
        const proficiencySlider = document.getElementById('proficiency');
        const proficiencyValue = document.getElementById('proficiencyValue');
        
        proficiencySlider.addEventListener('input', function() {
            proficiencyValue.textContent = this.value + '%';
        });
        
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