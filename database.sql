-- Portfolio CMS Database Schema
-- Import this file into MySQL/MariaDB

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

-- Admin users
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: username=admin — run install.php once to set password to Admin@123
INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$placeholderRunInstallPhpFileToSetPasswordHash');

-- Projects
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    technologies VARCHAR(500) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    demo_link VARCHAR(500) DEFAULT NULL,
    screenshots TEXT DEFAULT NULL,
    video_url VARCHAR(500) DEFAULT NULL,
    explanation TEXT DEFAULT NULL,
    is_featured TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Blog posts
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    image VARCHAR(255) DEFAULT NULL,
    content LONGTEXT NOT NULL,
    published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Testimonials
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    role VARCHAR(150) NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact messages
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_project_request TINYINT(1) DEFAULT 0,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Visitors analytics
CREATE TABLE visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    browser VARCHAR(100) DEFAULT NULL,
    device VARCHAR(50) DEFAULT NULL,
    page_url VARCHAR(255) DEFAULT NULL,
    visit_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Site settings (SEO, GA, GitHub, profile)
CREATE TABLE site_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT
);

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'Your Name'),
('site_tagline', 'Full Stack Developer'),
('site_description', 'Professional portfolio showcasing web development projects and skills.'),
('developer_role', 'Full Stack Developer'),
('hero_intro', 'I build modern, responsive web applications with clean code and great user experience.'),
('about_intro', 'Passionate developer dedicated to creating impactful digital experiences.'),
('about_education', 'Bachelor of Science in Computer Science'),
('about_background', 'Experienced in PHP, MySQL, JavaScript, and modern frontend frameworks.'),
('about_training', 'Completed intensive web development bootcamp and continuous online courses.'),
('about_goals', 'To contribute to innovative projects and grow as a senior full-stack engineer.'),
('profile_image', 'assets/images/profile.svg'),
('resume_file', ''),
('github_url', 'https://github.com/yourusername'),
('linkedin_url', 'https://linkedin.com/in/yourusername'),
('instagram_url', 'https://instagram.com/yourusername'),
('email_contact', 'hello@example.com'),
('google_analytics_id', ''),
('github_username', ''),
('github_integration_enabled', '0'),
('phone', '');

-- Skills (managed via settings or separate - using defaults in about)
CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('frontend','backend','tools') NOT NULL,
    proficiency INT DEFAULT 80,
    sort_order INT DEFAULT 0
);

INSERT INTO skills (name, category, proficiency, sort_order) VALUES
('HTML', 'frontend', 95, 1),
('CSS', 'frontend', 90, 2),
('Bootstrap', 'frontend', 88, 3),
('JavaScript', 'frontend', 85, 4),
('PHP', 'backend', 90, 5),
('MySQL', 'backend', 88, 6),
('Git', 'tools', 85, 7),
('WordPress', 'tools', 80, 8);

-- Sample data
INSERT INTO projects (title, description, technologies, category, image, demo_link, is_featured, explanation) VALUES
('E-Commerce Platform', 'A full-featured online store with cart, checkout, and admin dashboard.', 'PHP, MySQL, Bootstrap, JavaScript', 'Web Application', 'uploads/sample-project.jpg', 'https://example.com', 1, 'Built with secure authentication and payment-ready architecture.'),
('Portfolio CMS', 'Dynamic portfolio website with content management system.', 'PHP, MySQL, Bootstrap', 'CMS', 'uploads/sample-project.jpg', 'https://example.com', 1, 'Custom CMS for managing projects, blog, and testimonials.');

INSERT INTO testimonials (name, role, comment) VALUES
('Jane Smith', 'Project Manager', 'Exceptional work quality and communication throughout the project.'),
('Dr. Ahmed Hassan', 'University Instructor', 'Demonstrates strong technical skills and creative problem-solving.');

INSERT INTO blog_posts (title, slug, content, published_at) VALUES
('Getting Started with PHP Development', 'getting-started-php', '<p>PHP remains a powerful choice for web development. In this post, we explore best practices for building secure applications.</p>', NOW());
