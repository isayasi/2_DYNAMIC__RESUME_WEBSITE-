-- Drop database if exists and create fresh
DROP DATABASE IF EXISTS resume_db;
CREATE DATABASE resume_db;
USE resume_db;

-- Admin user table
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100),
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- About information
CREATE TABLE about_info (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section_type VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_section (section_type)
);

-- Technical skills
CREATE TABLE technical_skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category VARCHAR(50) NOT NULL,
    skill_name VARCHAR(100) NOT NULL,
    proficiency INT DEFAULT 0,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Experience
CREATE TABLE experience (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    company VARCHAR(200) NOT NULL,
    period VARCHAR(100) NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Education
CREATE TABLE education (
    id INT PRIMARY KEY AUTO_INCREMENT,
    degree VARCHAR(200) NOT NULL,
    institution VARCHAR(200) NOT NULL,
    period VARCHAR(100) NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Certifications
CREATE TABLE certifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    issuer VARCHAR(200),
    year VARCHAR(20),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Projects
CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    image_path VARCHAR(500),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Services
CREATE TABLE services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    icon_class VARCHAR(100),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Testimonials (fixed with highlight + aos_delay)
CREATE TABLE testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100),
    content TEXT NOT NULL,
    image_path VARCHAR(500),
    highlight BOOLEAN DEFAULT FALSE,
    aos_delay INT DEFAULT 0,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


-- Insert admin user --password
INSERT INTO admin_users (username, password_hash, email, full_name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@resume.com', 'Administrator');

-- Insert about data
INSERT INTO about_info (section_type, content) VALUES
('hero_title', 'Resu<span class="accent-text">Folio</span>'),
('name', 'Quenzzy Navelgas'),
('tagline', 'I''m a <span class="typed" data-typed-items="Web Developer, Software Developer, Automation Engineer"></span>'),
('description', 'Turning concepts into seamless digital experiences through clean code, smart automation, and intuitive design.'),
('email', 'quenzzynavelgas123@example.com'),
('phone', '+639 916 683 7582'),
('address', 'Dasmarinas, Cavite, Philippines'),
('personal_summary', 'I''m an aspiring software developer, web developer, and automation engineer dedicated to building reliable and efficient digital solutions.');

-- Skills
INSERT INTO technical_skills (category, skill_name, proficiency, display_order) VALUES
('Front-end Development', 'HTML/CSS', 95, 1),
('Front-end Development', 'JavaScript', 85, 2),
('Front-end Development', 'React', 60, 3),
('Back-end & Database', 'Python', 95, 1),
('Back-end & Database', 'PHP', 80, 2),
('Back-end & Database', 'SQL', 75, 3),
('Back-end & Database', 'Git & GitHub', 80, 4);

-- stats 
CREATE TABLE stats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    icon VARCHAR(50) NOT NULL,
    counter_start INT DEFAULT 0,
    counter_end INT NOT NULL,
    counter_duration INT DEFAULT 1,
    label VARCHAR(100) NOT NULL,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO stats (icon, counter_end, label, display_order) VALUES
('bi-emoji-smile', 50, 'Personal & Academic Projects', 1),
('bi-journal-richtext', 5, 'Non Academic Projects', 2),
('bi-headset', 700, 'Hours of Coding Practice', 3),
('bi-people', 3, 'Automation Workflows Built', 4);

-- Experience
INSERT INTO experience (title, company, period, description, display_order) VALUES
('Quality Assurance Intern', 'QNE Software Philippines, Inc.', 'June 2025 - July 2025', 'Assisted in creating and executing automated test cases for website modules, ensuring functionality and usability', 1);

-- Education
INSERT INTO education (degree, institution, period, description, display_order) VALUES
('Bachelor of Science in Computer Science', 'Emilio Aguinaldo College Cavite', '2023 - 2026', 'Specialized in Software and Web Development.', 1);

-- Certifications
INSERT INTO certifications (title, issuer, year, display_order) VALUES
('Google IT Support Professional Certificate', 'Google', '2025', 1),
('Google AI Essentials', 'Google', '2025', 2);

-- Projects
INSERT INTO projects (title, category, description, image_path, display_order) VALUES
('Classic Pinoy Snacks Simple POS', 'Web Development', 'Point of Sale system for local snacks business', 'assets/img/portfolio/project-1.jpeg', 1),
('Simple Attendance System', 'Web Development', 'Web-based attendance tracking system', 'assets/img/portfolio/project-2.jpeg', 2),
('Simple School Newspaper System', 'Web Development', 'Online newspaper management system', 'assets/img/portfolio/project-3.jpeg', 3),
('Google Docs Clone', 'Web Development', 'A web app similar to Google Docs', 'assets/img/portfolio/project-4.jpeg', 4),
('POS System', 'Web Development', 'Desktop sales and inventory app', 'assets/img/portfolio/project-5.jpeg', 5),
('Simple Kiosk', 'Web Development', 'Kiosk management system', 'assets/img/portfolio/project-6.jpeg', 6);

-- Services 
INSERT INTO services (title, description, icon_class, display_order) VALUES
('Web Development', 'Building responsive, modern, and interactive websites.', 'bi bi-code-slash', 1),
('Software Development', 'Designing and developing applications.', 'bi bi-laptop', 2),
('Automation Solutions', 'Creating automation tools and workflows.', 'bi bi-robot', 3),
('Database & Data Management', 'Designing and managing SQL databases.', 'bi bi-database', 4),
('Technical Support', 'Troubleshooting and debugging.', 'bi bi-tools', 5),
('Portfolio Projects', 'Showcasing web apps and academic projects.', 'bi bi-journal-text', 6);

-- Testimonials 
INSERT INTO testimonials (name, position, content, image_path, highlight, aos_delay) VALUES
('Person 1', 'Job', 'Implementing innovative strategies has revolutionized our approach to market challenges and competitive positioning.', 'assets/img/person/person-f-7.webp', FALSE, 0),
('Person 2', 'Job', 'Exceptional service delivery and innovative solutions have transformed our business operations, leading to remarkable growth and enhanced customer satisfaction across all touchpoints.', 'assets/img/person/person-m-7.webp', TRUE, 100),
('Person 3', 'Job', 'Strategic partnership has enabled seamless digital transformation and operational excellence.', 'assets/img/person/person-f-8.webp', FALSE, 200),
('Person 4', 'Job', 'Professional expertise and dedication have significantly improved our project delivery timelines and quality metrics.', 'assets/img/person/person-m-8.webp', FALSE, 300),
('Person 5', 'Job', 'Collaborative approach and industry expertise have revolutionized our product development cycle, resulting in faster time-to-market and increased customer engagement levels.', 'assets/img/person/person-f-9.webp', TRUE, 400),
('Person 6', 'Job', 'Innovative approach to user experience design has significantly enhanced our platforms engagement metrics and customer retention rates.', 'assets/img/person/person-m-13.webp', FALSE, 500);
