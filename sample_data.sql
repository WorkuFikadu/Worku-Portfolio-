-- Sample data for GoldWorku Portfolio
USE `goldworku`;

-- Ensure categories exist
INSERT IGNORE INTO `categories` (`id`, `name`, `slug`, `color`) VALUES 
(1, 'Web Development', 'web-development', '#4a6bff'),
(2, 'Mobile Apps', 'mobile-apps', '#ff6b6b'),
(3, 'UI/UX Design', 'ui-ux-design', '#ffa500'),
(4, 'Graphics Design', 'graphics-design', '#28a745');

-- Insert sample projects
INSERT IGNORE INTO `projects` (`title`, `slug`, `description`, `image_url`, `live_url`, `github_url`, `category_id`, `is_featured`, `is_published`) VALUES 
('E-commerce Platform', 'ecommerce-platform', 'A full-featured e-commerce platform with payment gateway integration, user dashboard, and inventory management.', 'Image/imagesr.jpg', 'https://example.com/demo1', '#', 1, TRUE, TRUE),
('Corporate Web Solution', 'corporate-web-solution', 'A professional corporate website with CMS capabilities, multi-language support, and SEO optimization.', 'Image/imagesr.jpg', 'https://example.com/demo2', '#', 1, FALSE, TRUE),
('Mobile Booking App', 'mobile-booking-app', 'A cross-platform mobile application for appointment booking and service tracking.', 'Image/imagesr.jpg', '#', '#', 2, TRUE, TRUE),
('Digital Portfolio UX', 'digital-portfolio-ux', 'Designing a premium user experience for a digital agency portfolio, focusing on interaction and visuals.', 'Image/imagesr.jpg', '#', '#', 3, FALSE, TRUE);

-- Insert sample contact messages for testing
INSERT IGNORE INTO `contact_messages` (`name`, `email`, `subject`, `message`, `is_read`) VALUES 
('Test User', 'test@example.com', 'Inquiry about Web Service', 'Hello Worku, I am interested in building a new website for my business.', FALSE),
('Abel Tekle', 'abel@ethio-market.com', 'Collaboration Proposal', 'I would like to discuss a potential collaboration on our next project.', TRUE);
