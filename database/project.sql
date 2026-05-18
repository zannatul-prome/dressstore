CREATE DATABASE IF NOT EXISTS `greenfresh_db`;
USE `greenfresh_db`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('user', 'admin') DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin User (Password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`) 
VALUES ('Admin', 'admin@greenfresh.com', '$2y$10$U4t3B/5w8x5L2R2G4g7N8uC5T0B3J4l6K4H6K4H6K4H6K4H6K4H6K', 'admin');

-- Default Products
INSERT INTO `products` (`title`, `description`, `price`, `image_path`) VALUES 
('Fresh Apple', 'Crisp and sweet organic apples.', 2.99, 'assets/images/apple.jpg'),
('Juicy Orange', 'Vitamin C rich, perfectly ripe oranges.', 3.49, 'assets/images/orange.jpg'),
('Organic Banana', 'Fresh, yellow bananas rich in potassium.', 1.99, 'assets/images/banana.jpg'),
('Sweet Grapes', 'Seedless, juicy green grapes.', 4.99, 'assets/images/grapes.jpg'),
('Tropical Coconut', 'Fresh whole coconuts with refreshing water inside.', 5.99, 'assets/images/coconut.jpg');
