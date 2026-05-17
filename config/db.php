<?php
$host = 'localhost';
$db_name = 'greenfresh_db';
$username = 'root';
$password = '';

try {
    // Connect to MySQL server without specifying the database first
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
    
    // Connect to the newly created database
    $pdo->exec("USE `$db_name`");

    // Create Users Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Create Products Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        image_path VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Create default admin user if no users exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    if ($stmt->fetchColumn() == 0) {
        $admin_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO users (name, email, password, role) VALUES ('Admin', 'admin@greenfresh.com', '$admin_hash', 'admin')");
    }

    // Create default products if no products exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() == 0) {
        $default_products = [
            ['title' => 'Fresh Apple', 'desc' => 'Crisp and sweet organic apples.', 'price' => 2.99, 'img' => 'https://images.unsplash.com/photo-1560806887-1e4cd0b6fac6?auto=format&fit=crop&q=80'],
            ['title' => 'Juicy Orange', 'desc' => 'Vitamin C rich, perfectly ripe oranges.', 'price' => 3.49, 'img' => 'https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?auto=format&fit=crop&q=80'],
            ['title' => 'Organic Banana', 'desc' => 'Fresh, yellow bananas rich in potassium.', 'price' => 1.99, 'img' => 'https://images.unsplash.com/photo-1603833665858-e61d17a86224?auto=format&fit=crop&q=80'],
            ['title' => 'Sweet Grapes', 'desc' => 'Seedless, juicy green grapes.', 'price' => 4.99, 'img' => 'https://images.unsplash.com/photo-1596363505729-4190a9506133?auto=format&fit=crop&q=80'],
            ['title' => 'Tropical Coconut', 'desc' => 'Fresh whole coconuts with refreshing water inside.', 'price' => 5.99, 'img' => 'https://images.unsplash.com/photo-1526656892012-7b336603ed46?auto=format&fit=crop&q=80']
        ];
        
        $insert_stmt = $pdo->prepare("INSERT INTO products (title, description, price, image_path) VALUES (?, ?, ?, ?)");
        foreach ($default_products as $p) {
            $insert_stmt->execute([$p['title'], $p['desc'], $p['price'], $p['img']]);
        }
    }

} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
