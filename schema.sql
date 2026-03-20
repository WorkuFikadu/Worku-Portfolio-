-- Worku Fikadu Portfolio Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS worku_portfolio 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE worku_portfolio;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'editor', 'viewer') DEFAULT 'viewer',
    avatar VARCHAR(255) DEFAULT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username)
);

-- Portfolio categories
CREATE TABLE IF NOT EXISTS portfolio_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    color VARCHAR(7) DEFAULT '#007bff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Portfolio projects
CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    short_description VARCHAR(500),
    client_name VARCHAR(100),
    project_date DATE,
    project_url VARCHAR(255),
    github_url VARCHAR(255),
    featured_image VARCHAR(255),
    images JSON, -- Store multiple images
    technologies JSON, -- Store tech stack
    category_id INT,
    is_featured BOOLEAN DEFAULT FALSE,
    is_published BOOLEAN DEFAULT TRUE,
    view_count INT DEFAULT 0,
    sort_order INT DEFAULT 0,
    meta_title VARCHAR(200),
    meta_description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES portfolio_categories(id) ON DELETE SET NULL,
    INDEX idx_published (is_published),
    INDEX idx_featured (is_featured),
    INDEX idx_category (category_id),
    INDEX idx_date (project_date)
);

-- Services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(100), -- Font Awesome icon class
    image VARCHAR(255),
    price DECIMAL(10,2),
    price_type ENUM('fixed', 'hourly', 'project') DEFAULT 'fixed',
    features JSON, -- Store service features
    is_popular BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (is_active),
    INDEX idx_popular (is_popular)
);

-- Contact messages
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    status ENUM('new', 'read', 'replied', 'archived') DEFAULT 'new',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    assigned_to INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_email (email),
    INDEX idx_created (created_at)
);

-- Newsletter subscribers
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(100),
    status ENUM('active', 'unsubscribed', 'bounced') DEFAULT 'active',
    token VARCHAR(255) UNIQUE,
    ip_address VARCHAR(45),
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_status (status)
);

-- Blog posts (optional)
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    content LONGTEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    author_id INT,
    category VARCHAR(100),
    tags JSON,
    is_published BOOLEAN DEFAULT FALSE,
    view_count INT DEFAULT 0,
    comment_count INT DEFAULT 0,
    meta_title VARCHAR(200),
    meta_description TEXT,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_published (is_published),
    INDEX idx_author (author_id),
    INDEX idx_published_date (published_at)
);

-- Testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    client_company VARCHAR(100),
    client_position VARCHAR(100),
    client_image VARCHAR(255),
    rating INT DEFAULT 5, -- 1-5 stars
    testimonial TEXT NOT NULL,
    project_id INT,
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES portfolio(id) ON DELETE SET NULL,
    INDEX idx_active (is_active),
    INDEX idx_featured (is_featured)
);

-- Settings
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
);

-- Analytics
CREATE TABLE IF NOT EXISTS analytics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_type VARCHAR(50) NOT NULL,
    event_data JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    referrer VARCHAR(255),
    page_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_event_type (event_type),
    INDEX idx_created (created_at)
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, full_name, role) VALUES 
('admin', 'admin@workufikadu.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Worku Fikadu', 'admin')
ON DUPLICATE KEY UPDATE username = username;

-- Insert default categories
INSERT INTO portfolio_categories (name, slug, description, color) VALUES 
('Web Development', 'web-development', 'Custom websites and web applications', '#007bff'),
('Mobile Apps', 'mobile-apps', 'iOS and Android applications', '#28a745'),
('Digital Marketing', 'digital-marketing', 'SEO and marketing campaigns', '#ffc107'),
('UI/UX Design', 'ui-ux-design', 'User interface and experience design', '#e83e8c')
ON DUPLICATE KEY UPDATE name = name;

-- Insert default services
INSERT INTO services (title, slug, description, icon, price, price_type, features, is_popular) VALUES 
('Web Development', 'web-development', 'Custom website development using modern technologies', 'fas fa-laptop-code', 1500.00, 'project', '["Responsive Design", "SEO Optimized", "Fast Loading", "Secure"]', TRUE),
('Mobile App Development', 'mobile-app-development', 'Native and cross-platform mobile applications', 'fas fa-mobile-alt', 3000.00, 'project', '["iOS & Android", "Cross-platform", "App Store Submission", "Maintenance"]', FALSE),
('Digital Marketing', 'digital-marketing', 'Comprehensive digital marketing strategies', 'fas fa-chart-line', 500.00, 'hourly', '["SEO", "Social Media", "PPC Campaigns", "Analytics"]', FALSE),
('UI/UX Design', 'ui-ux-design', 'Beautiful and functional user interfaces', 'fas fa-palette', 800.00, 'project', '["User Research", "Wireframing", "Prototyping", "Testing"]', FALSE)
ON DUPLICATE KEY UPDATE title = title;

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES 
('site_name', 'Worku Fikadu Portfolio', 'string', 'Website name'),
('site_description', 'Full Stack Developer & Digital Marketing Expert', 'string', 'Site description'),
('contact_email', 'worku.fikadu@example.com', 'string', 'Contact email'),
('social_links', '{"facebook": "#", "twitter": "#", "linkedin": "#", "github": "#"}', 'json', 'Social media links'),
('analytics_code', '', 'string', 'Google Analytics code')
ON DUPLICATE KEY UPDATE setting_key = setting_key;