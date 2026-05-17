CREATE DATABASE IF NOT EXISTS greenfresh_db;
USE greenfresh_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin account: admin@greenfresh.com / admin123
-- The password hash is for 'admin123'
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@greenfresh.com', '$2y$10$Ew.qM7A4q28p9q8.Q/tVGuU.K.mE62C92zM0j.2Y2vY3XWj8T7m.K', 'admin');
