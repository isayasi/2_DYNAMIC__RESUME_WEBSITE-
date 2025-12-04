<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth(); 
$auth->requireLogin();

// Create a database connection
$db = new Database();

$user = $auth->getCurrentUser();

// Get counts for dashboard
$aboutCount = $db->fetchOne("SELECT COUNT(*) as count FROM about_info")['count'];
$skillsCount = $db->fetchOne("SELECT COUNT(*) as count FROM technical_skills")['count'];
$experienceCount = $db->fetchOne("SELECT COUNT(*) as count FROM experience")['count'];
$projectsCount = $db->fetchOne("SELECT COUNT(*) as count FROM projects")['count'];
$servicesCount = $db->fetchOne("SELECT COUNT(*) as count FROM services")['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
        
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        .navbar {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        
        .content-header {
            padding: 20px 0;
            border-bottom: 1px solid #dee2e6;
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="sidebar-header">
                    <h3><i class="bi bi-speedometer2 me-2"></i>Resume Admin</h3>
                    <p>Control Panel</p>
                </div>
                
                <nav class="nav flex-column mt-4">
                    <a href="dashboard.php" class="nav-link active">
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </a>
                    <a href="manage-about.php" class="nav-link">
                        <i class="bi bi-person"></i>
                        About Section
                    </a>
                    <a href="manage-skills.php" class="nav-link">
                        <i class="bi bi-code-slash"></i>
                        Technical Skills
                    </a>
                    <a href="manage-experience.php" class="nav-link">
                        <i class="bi bi-briefcase"></i>
                        Experience
                    </a>
                    <a href="manage-education.php" class="nav-link">
                        <i class="bi bi-mortarboard"></i>
                        Education
                    </a>
                    <a href="manage-certifications.php" class="nav-link">
                        <i class="bi bi-award"></i>
                        Certifications
                    </a>
                    <a href="manage-projects.php" class="nav-link">
                        <i class="bi bi-images"></i>
                        Projects
                    </a>
                    <a href="manage-services.php" class="nav-link">
                        <i class="bi bi-hdd-stack"></i>
                        Services
                    </a>
                    <a href="manage-testimonials.php" class="nav-link">
                        <i class="bi bi-chat-quote"></i>
                        Testimonials
                    </a>
                </nav>
                
                <div class="mt-auto p-3">
                    <div class="d-grid">
                        <a href="../logout.php" class="btn btn-logout">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg">
                    <div class="container-fluid">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-list me-3 fs-4 d-md-none" id="sidebarToggle"></i>
                            <h4 class="mb-0">Dashboard</h4>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="me-3">Welcome, <strong><?php echo e($user['name']); ?></strong></span>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-gear"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="bi bi-lock me-2"></i>Change Password</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
                
                <!-- Content -->
                <div class="container-fluid py-4">
                    <!-- Welcome Card -->
                    <div class="welcome-card">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4>Hello, <?php echo e($user['name']); ?>! 👋</h4>
                                <p>Welcome to your resume website admin panel. Here you can manage all sections of your portfolio website.</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <i class="bi bi-laptop fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stats Cards -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6 col-lg-3">
                            <div class="stat-card card-primary">
                                <div class="stat-icon icon-primary">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div class="stat-number"><?php echo e($aboutCount); ?></div>
                                <div class="stat-label">About Sections</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-3">
                            <div class="stat-card card-success">
                                <div class="stat-icon icon-success">
                                    <i class="bi bi-code-slash"></i>
                                </div>
                                <div class="stat-number"><?php echo e($skillsCount); ?></div>
                                <div class="stat-label">Technical Skills</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-3">
                            <div class="stat-card card-info">
                                <div class="stat-icon icon-info">
                                    <i class="bi bi-briefcase"></i>
                                </div>
                                <div class="stat-number"><?php echo e($experienceCount); ?></div>
                                <div class="stat-label">Experience Items</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-3">
                            <div class="stat-card card-warning">
                                <div class="stat-icon icon-warning">
                                    <i class="bi bi-images"></i>
                                </div>
                                <div class="stat-number"><?php echo e($projectsCount); ?></div>
                                <div class="stat-label">Projects</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="quick-actions">
                                <h5 class="mb-4">Quick Actions</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <a href="manage-about.php" class="action-item">
                                            <div class="action-icon" style="background: var(--primary-color);">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            <div>
                                                <div class="action-title">Update About Info</div>
                                                <div class="action-desc">Edit your personal information</div>
                                            </div>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <a href="manage-skills.php" class="action-item">
                                            <div class="action-icon" style="background: var(--success-color);">
                                                <i class="bi bi-code-slash"></i>
                                            </div>
                                            <div>
                                                <div class="action-title">Add New Skill</div>
                                                <div class="action-desc">Add technical skills to your resume</div>
                                            </div>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <a href="manage-projects.php" class="action-item">
                                            <div class="action-icon" style="background: var(--warning-color);">
                                                <i class="bi bi-images"></i>
                                            </div>
                                            <div>
                                                <div class="action-title">Add Project</div>
                                                <div class="action-desc">Showcase your latest work</div>
                                            </div>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <a href="manage-experience.php" class="action-item">
                                            <div class="action-icon" style="background: var(--info-color);">
                                                <i class="bi bi-briefcase"></i>
                                            </div>
                                            <div>
                                                <div class="action-title">Add Experience</div>
                                                <div class="action-desc">Update your work experience</div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="quick-actions">
                                <h5 class="mb-4">Recent Activity</h5>
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item border-0 px-0 py-3">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-check-circle-fill text-success me-3"></i>
                                            <div>
                                                <small class="text-muted">Today</small>
                                                <div>Logged in successfully</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="list-group-item border-0 px-0 py-3">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-info-circle-fill text-info me-3"></i>
                                            <div>
                                                <small class="text-muted">System</small>
                                                <div>Welcome to your admin panel</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('d-none');
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>