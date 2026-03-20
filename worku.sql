-- GoldWorku Database Maintenance Script
-- Updated to match current structures and add missing fields

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Database: `goldworku`
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `goldworku`;
USE `goldworku`;

-- --------------------------------------------------------

--
-- Adjusting table `users`
--
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `email` varchar(100) NOT NULL AFTER `username`;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `full_name` varchar(100) DEFAULT NULL AFTER `password_hash`;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `role` enum('admin', 'editor') DEFAULT 'admin' AFTER `full_name`;
ALTER TABLE `users` ADD UNIQUE KEY IF NOT EXISTS `email` (`email`);

--
-- Dumping sample admin if empty
--
INSERT IGNORE INTO `users` (`username`, `email`, `password_hash`, `full_name`, `role`) VALUES
('admin', 'admin@goldworku.com', '$2y$10$U6U.G8Xm/z7j4r/nO6F7V.P5w7PZl3zQn7Wk/M9/Y7R5/E0v2XfP6', 'Worku Fikadu', 'admin');

-- --------------------------------------------------------

--
-- Adjusting table `categories` (already looks good, just adding sample data)
--
INSERT IGNORE INTO `categories` (`name`, `slug`, `color`) VALUES
('Web Development', 'web-development', '#4a6bff'),
('Mobile Apps', 'mobile-apps', '#ff6b6b'),
('UI/UX Design', 'ui-ux-design', '#ffa500'),
('Graphics Design', 'graphics-design', '#28a745');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
