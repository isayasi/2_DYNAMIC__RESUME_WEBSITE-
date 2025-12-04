<?php
// Load configuration first
require_once 'includes/config.php';

// Initialize database and auth separately
require_once 'includes/database.php';
require_once 'includes/functions.php';

$db = new Database();

// Fetch all data
$aboutData = getAboutInfo();
$skills = $db->fetchAll("SELECT * FROM technical_skills ORDER BY category, display_order");
$experience = $db->fetchAll("SELECT * FROM experience ORDER BY display_order");
$education = $db->fetchAll("SELECT * FROM education ORDER BY display_order");
$certifications = $db->fetchAll("SELECT * FROM certifications ORDER BY display_order");
$projects = $db->fetchAll("SELECT * FROM projects ORDER BY display_order");
$services = $db->fetchAll("SELECT * FROM services ORDER BY display_order");
$testimonials = $db->fetchAll("SELECT * FROM testimonials ORDER BY display_order");
$stats_result = $db->fetchAll("SELECT * FROM stats ORDER BY display_order");



// Group skills by category
$skillsByCategory = [];
foreach ($skills as $skill) {
    $skillsByCategory[$skill['category']][] = $skill;
}

// Group projects by category
$projectsByCategory = [];
foreach ($projects as $project) {
    if (!isset($projectsByCategory[$project['category']])) {
        $projectsByCategory[$project['category']] = [];
    }
    $projectsByCategory[$project['category']][] = $project;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Quenzzy Navelgas - Resume Website (Dynamic)</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

  <header id="header" class="header dark-background d-flex flex-column justify-content-center">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="header-container d-flex flex-column align-items-start">
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active"><i class="bi bi-house navicon"></i>Home</a></li>
          <li><a href="#about"><i class="bi bi-person navicon"></i> About</a></li>
          <li><a href="#resume"><i class="bi bi-file-earmark-text navicon"></i> Resume</a></li>
          <li><a href="#projects"><i class="bi bi-images navicon"></i> Projects</a></li>
          <li><a href="#services"><i class="bi bi-hdd-stack navicon"></i> Services</a></li>
          <li><a href="#contact"><i class="bi bi-envelope navicon"></i> Contact</a></li>
        </ul>
      </nav>

      <div class="social-links text-center">
        <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
        <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
        <a href="https://www.linkedin.com/in/quenzzy-navelgas-b4a588359/"><i class="bi bi-linkedin"></i></a>
      </div>
    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">
      <div class="background-elements">
        <div class="bg-circle circle-1"></div>
        <div class="bg-circle circle-2"></div>
      </div>

      <div class="hero-content">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
              <div class="hero-text">
                <h1><?php echo isset($aboutData['hero_title']) ? $aboutData['hero_title'] : 'Resu<span class="accent-text">Folio</span>'; ?></h1>
                <h2><?php echo e($aboutData['name'] ?? 'Quenzzy Navelgas'); ?></h2>
                <p class="lead"><?php echo isset($aboutData['tagline']) ? $aboutData['tagline'] : 'I\'m a <span class="typed" data-typed-items="Web Developer, Software Developer, Automation Engineer"></span>'; ?></p>
                <p class="description"><?php echo e($aboutData['description'] ?? 'Turning concepts into seamless digital experiences through clean code, smart automation, and intuitive design.'); ?></p>

                <div class="hero-actions">
                  <a href="#projects" class="btn btn-primary">View My Work</a>
                  <a href="#contact" class="btn btn-outline">Get In Touch</a>
                </div>

                <div class="social-links">
                  <a href="https://github.com/isayasi"><i class="bi bi-github"></i></a>
                  <a href="https://www.linkedin.com/in/quenzzy-navelgas-b4a588359/"><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
              <div class="hero-visual">
                <div class="profile-container">
                  <div class="profile-background"></div>
                  <img src="assets/img/profile/profile-2.jpg" alt="Quenzzy Navelgas" class="profile-image">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row">
          <div class="col-lg-5" data-aos="zoom-in" data-aos-delay="200">
            <div class="profile-card">
              <div class="profile-header">
                <div class="profile-image">
                  <img src="assets/img/profile/profile-square-3.jpg" alt="Profile Image" class="img-fluid">
                </div>
                <div class="profile-badge">
                  <i class="bi bi-check-circle-fill"></i>
                </div>
              </div>

              <div class="profile-content">
                <h3><?php echo e($aboutData['name'] ?? 'Quenzzy Navelgas'); ?></h3>
                <p class="profession">Engineer &amp; Developer</p>

                <div class="contact-links">
                  <a href="mailto:<?php echo e($aboutData['email'] ?? 'quenzzynavelgas123@example.com'); ?>" class="contact-item">
                    <i class="bi bi-envelope"></i>
                    <?php echo e($aboutData['email'] ?? 'quenzzynavelgas123@example.com'); ?>
                  </a>
                  <a href="tel:<?php echo e($aboutData['phone'] ?? '+6399166837582'); ?>" class="contact-item">
                    <i class="bi bi-telephone"></i>
                    <?php echo e($aboutData['phone'] ?? '+639 916 683 7582'); ?>
                  </a>
                  <a href="#" class="contact-item">
                    <i class="bi bi-geo-alt"></i>
                    <?php echo e($aboutData['address'] ?? 'Dasmarinas, Cavite, Philippines'); ?>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
            <div class="about-content">
              <div class="section-header">
                <span class="badge-text">Get to Know Me</span>
                <h2>Driven to Build Smart and Efficient Digital Solutions</h2>
              </div>

              <div class="description">
                <p><?php echo e($aboutData['personal_summary'] ?? 'I\'m an aspiring software developer, web developer, and automation engineer dedicated to building reliable and efficient digital solutions.'); ?></p>
                
                <p><strong>Interests:</strong> Coding, web development, automation, AI, gaming, and problem-solving.<br>
                  <strong>Strengths:</strong> Analytical thinking, adaptability, attention to detail, and persistence.<br>
                  <strong>Weaknesses:</strong> Can get too focused on small details, sometimes overthinking solutions.<br>
                  <strong>Talents:</strong> Quick learner, debugging, building efficient algorithms, and designing user-friendly interfaces.<br>
                  <strong>Greatest Fear:</strong> Stagnation or not using my skills to their fullest potential.</p>

                <div class="stats-grid">
                  <div class="stat-item">
                    <div class="stat-number">25+</div>
                    <div class="stat-label">Software & Web Projects</div>
                  </div>
                  <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Hours of Coding Practice</div>
                  </div>
                  <div class="stat-item">
                    <div class="stat-number">3+</div>
                    <div class="stat-label">Automation Workflows Created</div>
                  </div>
                </div>

                <div class="cta-section">
                  <a href="assets/file/Navelgas_Resume.pdf" class="btn btn-primary" download>
                    <i class="bi bi-download"></i>
                    Download Resume
                  </a>
                  <a href="#contact" class="btn btn-outline">
                    <i class="bi bi-chat-dots"></i>
                    Let's Talk
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section light-background">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="stats-wrapper">
                        <?php
                        $delay = 150; 
                        
                        if (!empty($stats_result)) {
                           foreach ($stats_result as $stat) {
                        ?>
                                <div class="stats-item" data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>">
                                    <div class="icon-wrapper">
                                        <i class="bi <?php echo htmlspecialchars($stat['icon']); ?>"></i>
                                    </div>
                                    <span data-purecounter-start="<?php echo $stat['counter_start']; ?>" 
                                          data-purecounter-end="<?php echo $stat['counter_end']; ?>" 
                                          data-purecounter-duration="<?php echo $stat['counter_duration']; ?>" 
                                          class="purecounter">
                                        <?php echo $stat['counter_end']; ?>
                                    </span>
                                    <p><?php echo htmlspecialchars($stat['label']); ?></p>
                                </div><!-- End Stats Item -->
                        <?php
                                $delay += 50; // Increment delay for next item
                            }
                        } else {
                            // Fallback default data if database is empty
                            $default_stats = [
                                ['icon' => 'bi-emoji-smile', 'end' => 50, 'label' => 'Personal & Academic Projects'],
                                ['icon' => 'bi-journal-richtext', 'end' => 5, 'label' => 'Non Academic Projects'],
                                ['icon' => 'bi-headset', 'end' => 700, 'label' => 'Hours of Coding Practice'],
                                ['icon' => 'bi-people', 'end' => 3, 'label' => 'Automation Workflows Built'],
                            ];
                            
                            foreach ($default_stats as $index => $stat) {
                                $current_delay = 150 + ($index * 50);
                        ?>
                                <div class="stats-item" data-aos="zoom-in" data-aos-delay="<?php echo $current_delay; ?>">
                                    <div class="icon-wrapper">
                                        <i class="bi <?php echo $stat['icon']; ?>"></i>
                                    </div>
                                    <span data-purecounter-start="0" 
                                          data-purecounter-end="<?php echo $stat['end']; ?>" 
                                          data-purecounter-duration="1" 
                                          class="purecounter">
                                        <?php echo $stat['end']; ?>
                                    </span>
                                    <p><?php echo $stat['label']; ?></p>
                                </div><!-- End Stats Item -->
                        <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="skills section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Skills</h2>
        <p>Technical skills that allow me to build efficient web applications, software solutions, and automation workflows.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row">
          <?php foreach($skillsByCategory as $category => $categorySkills): ?>
          <div class="col-lg-6">
            <div class="skills-category" data-aos="fade-up" data-aos-delay="200">
              <h3><?php echo e($category); ?></h3>
              <div class="skills-animation">
                <?php foreach($categorySkills as $skill): ?>
                <div class="skill-item">
                  <div class="d-flex justify-content-between align-items-center">
                    <h4><?php echo e($skill['skill_name']); ?></h4>
                    <span class="skill-percentage"><?php echo e($skill['proficiency']); ?>%</span>
                  </div>
                  <div class="progress">
                    <div class="progress-bar" role="progressbar" aria-valuenow="<?php echo e($skill['proficiency']); ?>" 
                         aria-valuemin="0" aria-valuemax="100" style="width: <?php echo e($skill['proficiency']); ?>%"></div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section><!-- /Skills Section -->

    <!-- Resume Section -->
    <section id="resume" class="resume section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Resume</h2>
        <p>Explore my professional journey, technical skills, and certifications that demonstrate my commitment to building efficient and innovative digital solutions.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <!-- Left column with summary and contact -->
          <div class="col-lg-4">
            <div class="resume-side" data-aos="fade-right" data-aos-delay="100">
              <div class="profile-img mb-4">
                <img src="assets/img/profile/profile-square-2.png" alt="Profile" class="img-fluid rounded">
              </div>

              <h3>Professional Summary</h3>
              <p><?php echo e($aboutData['personal_summary'] ?? 'Aspiring software developer, web developer, and automation engineer with hands-on experience in building websites, applications, and automated workflows.'); ?></p>

              <h3 class="mt-4">Contact Information</h3>
              <ul class="contact-info list-unstyled">
                <li><i class="bi bi-geo-alt"></i> <?php echo e($aboutData['address'] ?? 'San Antonio De Padua II, Dasmarinas, Cavite, Philippines'); ?></li>
                <li><i class="bi bi-envelope"></i> <?php echo e($aboutData['email'] ?? 'quenzzynavelgas123@example.com'); ?></li>
                <li><i class="bi bi-phone"></i> <?php echo e($aboutData['phone'] ?? '+639 916 6837 582'); ?></li>
                <li><i class="bi bi-linkedin"></i> linkedin.com/in/quenzzy-navelgas</li>
              </ul>
            </div>
          </div>

          <!-- Right column with experience and education -->
          <div class="col-lg-8 ps-4 ps-lg-5">
            <!-- Experience Section -->
            <div class="resume-section" data-aos="fade-up">
              <h3><i class="bi bi-briefcase me-2"></i>Professional Experience</h3>
              <?php foreach($experience as $exp): ?>
              <div class="resume-item">
                <h4><?php echo e($exp['title']); ?></h4>
                <h5><?php echo e($exp['period']); ?></h5>
                <p class="company"><i class="bi bi-building"></i> <?php echo e($exp['company']); ?></p>
                <?php if($exp['description']): ?>
                <p><?php echo nl2br(e($exp['description'])); ?></p>
                <?php endif; ?>
              </div>
              <?php endforeach; ?>

            <!-- Education Section -->
            <div class="resume-section" data-aos="fade-up" data-aos-delay="100">
              <h3><i class="bi bi-mortarboard me-2"></i>Education</h3>
              <?php foreach($education as $edu): ?>
              <div class="resume-item">
                <h4><?php echo e($edu['degree']); ?></h4>
                <h5><?php echo e($edu['period']); ?></h5>
                <p class="company"><i class="bi bi-building"></i> <?php echo e($edu['institution']); ?></p>
                <?php if($edu['description']): ?>
                <p><?php echo nl2br(e($edu['description'])); ?></p>
                <?php endif; ?>
              </div>
              <?php endforeach; ?>

            <!-- Certifications Section -->
            <div class="resume-section" data-aos="fade-up" data-aos-delay="200">
              <h3><i class="bi bi-award me-2"></i>Certifications</h3>
              <?php foreach($certifications as $cert): ?>
              <div class="resume-item">
                <h4><?php echo e($cert['title']); ?></h4>
                <h5><?php echo e($cert['year']); ?></h5>
                <?php if($cert['issuer']): ?>
                <p class="company"><i class="bi bi-building"></i> <?php echo e($cert['issuer']); ?></p>
                <?php endif; ?>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Resume Section -->

    <!-- Portfolio Section -->
    <section id="projects" class="portfolio section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Projects</h2>
        <p>Explore my web development and software projects that showcase my technical skills and problem-solving abilities.</p>
      </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
        <div class="row">
          <div class="col-lg-3 filter-sidebar">
            <div class="filters-wrapper" data-aos="fade-right" data-aos-delay="150">
              <ul class="portfolio-filters isotope-filters">
                <li data-filter="*" class="filter-active">All Projects</li>
                <?php 
                $categories = array_unique(array_column($projects, 'category'));
                foreach($categories as $category): 
                ?>
                <li data-filter=".filter-<?php echo strtolower(str_replace(' ', '-', $category)); ?>">
                  <?php echo e($category); ?>
                </li>
                <?php endforeach; ?>
              </ul>
            </div>
        </div>

        <div class="col-lg-9">
          <div class="row gy-4 portfolio-container isotope-container" data-aos="fade-up" data-aos-delay="200">
            <?php foreach($projects as $project): 
            // Determine correct image path
            if (!empty($project['image_path'])) {
                if (strpos($project['image_path'], 'assets/') === 0) {
                    $imageSrc = $project['image_path'];
                } else {
                    $imageSrc = 'admin/' . $project['image_path']; 
                }
            } else {
                $imageSrc = 'assets/img/portfolio/default-project.jpg';
            }
        ?>
        <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-<?php echo strtolower(str_replace(' ', '-', $project['category'])); ?>">
          <div class="portfolio-wrap">
            <img src="<?php echo e($imageSrc); ?>" class="img-fluid" alt="<?php echo e($project['title']); ?>" loading="lazy">
            <div class="portfolio-info">
              <div class="content">
                <span class="category"><?php echo e($project['category']); ?></span>
                <h4><?php echo e($project['title']); ?></h4>
                <?php if($project['description']): ?>
                <p><?php echo e($project['description']); ?></p>
                <?php endif; ?>
                <div class="portfolio-links">
                  <a href="<?php echo e($imageSrc); ?>" class="glightbox" title="<?php echo e($project['title']); ?>">
                    <i class="bi bi-plus-lg"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>

          </div><!-- End Portfolio Container -->
        </div>
      </div>
    </div>
  </div>
</section><!-- /Portfolio Section -->


    <!-- Services Section -->
    <section id="services" class="services section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Services</h2>
        <p>As an aspiring software developer, web developer, and automation engineer, I offer services that turn ideas into efficient and user-friendly digital solutions.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row justify-content-center">
          <?php 
          $i = 0;
          foreach($services as $service): 
          ?>
          <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="<?php echo ($i * 100) + 100; ?>">
              <div class="service-card position-relative z-1 w-100">
                
                <?php if(!empty($service['icon_class'])): ?>
                <div class="service-icon">
                <i class="<?php echo htmlspecialchars($service['icon_class']); ?>"></i>
                </div>
                <?php endif; ?>

                <h3>
                <a href="#"><?php echo htmlspecialchars($service['title']); ?></a>
                </h3>

                <?php if(!empty($service['description'])): ?>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
                <?php endif; ?>

            </div>
            </div>
            <?php 
            $i++; 
            endforeach; 
            ?>
        </div>
        </div>


    <!-- Testimonials Section -->
  <section id="testimonials" class="testimonials section light-background">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Testimonials</h2>
        <p>Hear from my mentors, instructors, and project collaborators about my skills, work ethic, and dedication to delivering quality software and web solutions.</p>
    </div>

    <div class="container">
        <div class="testimonial-masonry">

            <?php if (!empty($testimonials)): ?>
                <?php foreach ($testimonials as $row): ?>
                    <?php
                    // Determine correct image path for testimonial
                    if (!empty($row['image_path'])) {
                        if (strpos($row['image_path'], 'assets/') === 0) {
                            $testimonialImageSrc = $row['image_path'];
                        } else {
                            $testimonialImageSrc = 'admin/' . $row['image_path']; 
                        }
                    } else {
                        $testimonialImageSrc = 'assets/img/testimonials/default-avatar.jpg';
                    }
                    ?>
                    
                    <div class="testimonial-item <?php echo ($row['highlight'] ? 'highlight' : ''); ?>" 
                         data-aos="fade-up" 
                         data-aos-delay="<?php echo $row['aos_delay']; ?>">

                        <div class="testimonial-content">
                            <div class="quote-pattern">
                                <i class="bi bi-quote"></i>
                            </div>

                            <p><?php echo $row['content']; ?></p>

                            <div class="client-info">
                                <div class="client-image">
                                    <img src="<?php echo $testimonialImageSrc; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" loading="lazy">
                                </div>
                                <div class="client-details">
                                    <h3><?php echo $row['name']; ?></h3>
                                    <span class="position"><?php echo $row['position']; ?></span>
                                </div>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No testimonials available.</p>
            <?php endif; ?>

        </div>
    </div>

  </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Have a question or want to work together? Reach out and let's connect!</p>
      </div>

      <div class="container">
        <div class="row g-4 g-lg-5">
          <div class="col-lg-5">
            <div class="info-box">
              <h3>Contact Info</h3>
              <p>I'm always open to discussing new projects, creative ideas, or opportunities to be part of your visions.</p>

              <div class="info-item">
                <div class="icon-box">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div class="content">
                  <h4>Our Location</h4>
                  <p><?php echo e($aboutData['address'] ?? 'San Antonio De Padua II'); ?></p>
                  <p>Dasmarinas, Cavite, Philippines</p>
                </div>
              </div>

              <div class="info-item">
                <div class="icon-box">
                  <i class="bi bi-telephone"></i>
                </div>
                <div class="content">
                  <h4>Phone Number</h4>
                  <p><?php echo e($aboutData['phone'] ?? '+639 9166 837 582'); ?></p>
                </div>
              </div>

              <div class="info-item">
                <div class="icon-box">
                  <i class="bi bi-envelope"></i>
                </div>
                <div class="content">
                  <h4>Email Address</h4>
                  <p><?php echo e($aboutData['email'] ?? 'quenzzynavelgas123@example.com'); ?></p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="contact-form">
              <h3>Get In Touch</h3>
              <p>I'd love to hear from you! Whether it's a project, collaboration, or just a question, feel free to reach out and let's connect.</p>

              <form action="forms/contact.php" method="post" class="php-email-form">
                <div class="row gy-4">
                  <div class="col-md-6">
                    <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                  </div>

                  <div class="col-md-6 ">
                    <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                  </div>

                  <div class="col-12">
                    <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                  </div>

                  <div class="col-12">
                    <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                  </div>

                  <div class="col-12 text-center">
                    <div class="loading">Loading</div>
                    <div class="error-message"></div>
                    <div class="sent-message">Your message has been sent. Thank you!</div>

                    <button type="submit" class="btn">Send Message</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer position-relative">

    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">iPortfolio</strong> <span>All Rights Reserved</span></p>
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/typed.js/typed.umd.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>
</html>