<?php
session_start();
require_once 'config/db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch product to get image path
    $stmt = $pdo->prepare("SELECT image_path FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($product) {
        // Delete image file if it exists
        if (file_exists($product['image_path'])) {
            unlink($product['image_path']);
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$id])) {
            header("Location: dashboard.php?msg=Product+deleted+successfully");
            exit;
        } else {
            header("Location: dashboard.php?err=Failed+to+delete+product");
            exit;
        }
    } else {
        header("Location: dashboard.php?err=Product+not+found");
        exit;
    }
} else {
    header("Location: dashboard.php");
    exit;
}
?>
