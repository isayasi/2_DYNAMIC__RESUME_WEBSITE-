<?php
if (!isset($auth)) {
    require_once '../includes/config.php';
    $auth->requireLogin();
}
$user = $auth->getCurrentUser();
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-0 sidebar d-md-block">
            <div class="sidebar-header">
                <h3><i class="bi bi-speedometer2 me-2"></i>Resume Admin</h3>
                <p>Control Panel</p>
            </div>
            
            <nav class="nav flex-column mt-4">
                <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
                <a href="manage-about.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-about.php' ? 'active' : ''; ?>">
                    <i class="bi bi-person"></i>
                    About Section
                </a>
                <a href="manage-skills.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-skills.php' ? 'active' : ''; ?>">
                    <i class="bi bi-code-slash"></i>
                    Technical Skills
                </a>
                <a href="manage-experience.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-experience.php' ? 'active' : ''; ?>">
                    <i class="bi bi-briefcase"></i>
                    Experience
                </a>
                <a href="manage-education.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-education.php' ? 'active' : ''; ?>">
                    <i class="bi bi-mortarboard"></i>
                    Education
                </a>
                <a href="manage-certifications.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-certifications.php' ? 'active' : ''; ?>">
                    <i class="bi bi-award"></i>
                    Certifications
                </a>
                <a href="manage-projects.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-projects.php' ? 'active' : ''; ?>">
                    <i class="bi bi-images"></i>
                    Projects
                </a>
                <a href="manage-services.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-services.php' ? 'active' : ''; ?>">
                    <i class="bi bi-hdd-stack"></i>
                    Services
                </a>
                <a href="manage-testimonials.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage-testimonials.php' ? 'active' : ''; ?>">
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
                        <h4 class="mb-0"><?php echo $pageTitle ?? 'Admin Panel'; ?></h4>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="me-3">Welcome, <strong><?php echo e($user['name']); ?></strong></span>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="../index.php" target="_blank"><i class="bi bi-eye me-2"></i>View Website</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>