<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized access"]);
    exit;
}

$is_admin = ($_SESSION['user_role'] === 'admin');

try {
    $data = [];
    
    // Fetch Products
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    $data['products'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch Users (Admin only)
    if ($is_admin) {
        $stmt = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
        $data['users'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    echo json_encode(["status" => "success", "data" => $data, "is_admin" => $is_admin]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
