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
    if (isset($_POST['add_certification'])) {
        $title = $_POST['title'];
        $issuer = $_POST['issuer'];
        $year = $_POST['year'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "INSERT INTO certifications (title, issuer, year, display_order) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("sssi", $title, $issuer, $year, $display_order);
        
        if ($stmt->execute()) {
            $message = "Certification added successfully!";
            $messageType = 'success';
        } else {
            $message = "Error adding certification: " . $stmt->error;
            $messageType = 'error';
        }
    } elseif (isset($_POST['update_certification'])) {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $issuer = $_POST['issuer'];
        $year = $_POST['year'];
        $display_order = $_POST['display_order'] ?? 0;
        
        $sql = "UPDATE certifications SET title = ?, issuer = ?, year = ?, display_order = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("sssii", $title, $issuer, $year, $display_order, $id);
        
        if ($stmt->execute()) {
            $message = "Certification updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating certification: " . $stmt->error;
            $messageType = 'error';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM certifications WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Certification deleted successfully!";
        $messageType = 'success';
    } else {
        $message = "Error deleting certification: " . $stmt->error;
        $messageType = 'error';
    }
}

// Fetch all certifications
$certs = $db->fetchAll("SELECT * FROM certifications ORDER BY display_order, year DESC, title");

// Prepare data for editing
$editCert = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $editCert = $db->fetchOne("SELECT * FROM certifications WHERE id = ?", [$id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Certifications</title>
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
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 15px 15px;
        }
        
        .cert-card {
            background: white;
            border: 1px solid #ffc107;
            border-left: 4px solid #ffc107;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 0 8px 8px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .cert-badge {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-block;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            border: none;
            color: white;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
        }
        
        .year-badge {
            background-color: #fff3cd;
            color: #856404;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <?php 
    $pageTitle = "Manage Certifications";
    include 'sidebar.php'; 
    ?>
    
    <div class="main-content">
        <div class="page-header">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1><i class="bi bi-award me-2"></i>Manage Certifications</h1>
                        <p class="mb-0">Add and manage your professional certifications</p>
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
                            <?php echo $editCert ? 'Edit Certification' : 'Add New Certification'; ?>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php if ($editCert): ?>
                                    <input type="hidden" name="id" value="<?php echo e($editCert['id']); ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="title" class="form-label">Certification Title *</label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="<?php echo e($editCert['title'] ?? ''); ?>" 
                                           placeholder="e.g., Google IT Support Professional Certificate" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="issuer" class="form-label">Issuing Organization *</label>
                                    <input type="text" class="form-control" id="issuer" name="issuer" 
                                           value="<?php echo e($editCert['issuer'] ?? ''); ?>" 
                                           placeholder="e.g., Google, Microsoft, AWS" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="year" class="form-label">Year Earned *</label>
                                    <select class="form-select" id="year" name="year" required>
                                        <option value="">Select Year</option>
                                        <?php for($y = date('Y'); $y >= 2000; $y--): ?>
                                        <option value="<?php echo $y; ?>" 
                                            <?php echo ($editCert && $editCert['year'] == $y) ? 'selected' : ''; ?>>
                                            <?php echo $y; ?>
                                        </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="display_order" class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?php echo e($editCert['display_order'] ?? 0); ?>" 
                                           min="0" placeholder="Lower numbers appear first">
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if ($editCert): ?>
                                        <button type="submit" name="update_certification" class="btn btn-warning">
                                            <i class="bi bi-check-circle me-2"></i>Update Certification
                                        </button>
                                        <a href="manage-certifications.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle me-2"></i>Cancel Edit
                                        </a>
                                    <?php else: ?>
                                        <button type="submit" name="add_certification" class="btn btn-warning">
                                            <i class="bi bi-plus-circle me-2"></i>Add Certification
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Certifications List -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-list-check me-2"></i>All Certifications (<?php echo count($certs); ?>)
                        </div>
                        <div class="card-body">
                            <?php if (empty($certs)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-award fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">No certifications added yet. Add your first certification!</p>
                                </div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach($certs as $cert): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="cert-card">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <div>
                                                    <h6 class="mb-1"><?php echo e($cert['title']); ?></h6>
                                                    <p class="mb-1">
                                                        <i class="bi bi-building me-1"></i>
                                                        <?php echo e($cert['issuer']); ?>
                                                    </p>
                                                </div>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="?edit=<?php echo e($cert['id']); ?>" class="btn btn-outline-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo e($cert['id']); ?>" 
                                                       class="btn btn-outline-danger"
                                                       onclick="return confirm('Are you sure you want to delete this certification?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="year-badge">
                                                    <i class="bi bi-calendar me-1"></i>
                                                    <?php echo e($cert['year']); ?>
                                                </span>
                                                <span class="text-muted small">
                                                    <i class="bi bi-sort-numeric-down me-1"></i>
                                                    Order: <?php echo e($cert['display_order']); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Certificates by Year -->
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-calendar-range me-2"></i>Certifications by Year
                        </div>
                        <div class="card-body">
                            <?php 
                            $certsByYear = [];
                            foreach ($certs as $cert) {
                                $year = $cert['year'];
                                if (!isset($certsByYear[$year])) {
                                    $certsByYear[$year] = [];
                                }
                                $certsByYear[$year][] = $cert;
                            }
                            krsort($certsByYear); // Sort by year descending
                            ?>
                            
                            <?php foreach($certsByYear as $year => $yearCerts): ?>
                            <div class="mb-4">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="bi bi-calendar-check me-2"></i>
                                    <?php echo e($year); ?>
                                    <span class="badge bg-warning ms-2"><?php echo count($yearCerts); ?> certs</span>
                                </h6>
                                <div class="row row-cols-1 row-cols-md-2 g-3">
                                    <?php foreach($yearCerts as $cert): ?>
                                    <div class="col">
                                        <div class="d-flex align-items-start p-2 border rounded">
                                            <i class="bi bi-award-fill text-warning me-3 fs-5"></i>
                                            <div>
                                                <div class="fw-bold"><?php echo e($cert['title']); ?></div>
                                                <small class="text-muted"><?php echo e($cert['issuer']); ?></small>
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
</body>
</html>