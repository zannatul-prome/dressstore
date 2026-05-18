<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'] ?? 0;
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0;
    
    if (empty($id) || empty($title) || empty($description) || empty($price)) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }

    try {
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                $new_name = uniqid() . '.' . $ext;
                $upload_path = '../../uploads/' . $new_name;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_path = 'uploads/' . $new_name;
                    $stmt = $pdo->prepare("UPDATE products SET title=?, description=?, price=?, image_path=? WHERE id=?");
                    $stmt->execute([$title, $description, $price, $image_path, $id]);
                }
            } else {
                echo json_encode(["status" => "error", "message" => "Invalid image format"]);
                exit;
            }
        } else {
            $stmt = $pdo->prepare("UPDATE products SET title=?, description=?, price=? WHERE id=?");
            $stmt->execute([$title, $description, $price, $id]);
        }
        
        echo json_encode(["status" => "success", "message" => "Product updated successfully"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
