-- Standardize database for GoldWorku
CREATE DATABASE IF NOT EXISTS `goldworku`;
USE `goldworku`;

-- Categories table
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `color` VARCHAR(7) DEFAULT '#007bff',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Projects table
CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(200) NOT NULL UNIQUE,
    `description` TEXT NOT NULL,
    `image_url` VARCHAR(500),
    `live_url` VARCHAR(500),
    `github_url` VARCHAR(500),
    `category_id` INT,
    `is_featured` BOOLEAN DEFAULT FALSE,
    `is_published` BOOLEAN DEFAULT TRUE,
    `view_count` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
);

-- Contact messages table
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `subject` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `is_read` BOOLEAN DEFAULT FALSE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20),
    `service` VARCHAR(50) NOT NULL,
    `budget` VARCHAR(50),
    `timeline` VARCHAR(50),
    `description` TEXT NOT NULL,
    `features` TEXT,
    `reference` VARCHAR(500),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample categories if empty
INSERT IGNORE INTO `categories` (`id`, `name`, `slug`, `color`) VALUES 
(1, 'Web Development', 'web-development', '#007bff'),
(2, 'Mobile Apps', 'mobile-apps', '#28a745'),
(3, 'UI/UX Design', 'ui-ux-design', '#ffc107'),
(4, 'Data Science', 'data-science', '#dc3545');
