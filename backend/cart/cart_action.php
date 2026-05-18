<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $product_id = $_POST['product_id'] ?? 0;
        
        if ($product_id) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {
                $found = false;
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $product_id) {
                        $item['quantity'] += 1;
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    $_SESSION['cart'][] = [
                        'id' => $product['id'],
                        'title' => $product['title'],
                        'price' => $product['price'],
                        'image_path' => $product['image_path'],
                        'quantity' => 1
                    ];
                }
                
                echo json_encode(["status" => "success", "message" => "Added to cart"]);
                exit;
            }
        }
        echo json_encode(["status" => "error", "message" => "Product not found"]);
        exit;
    } 
    elseif ($action === 'remove') {
        $product_id = $_POST['product_id'] ?? 0;
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $product_id) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
                break;
            }
        }
        echo json_encode(["status" => "success", "message" => "Removed from cart"]);
        exit;
    }
    elseif ($action === 'fetch') {
        $cart_items = $_SESSION['cart'];
        $total_price = 0;
        $count = 0;
        foreach ($cart_items as $item) {
            $total_price += ($item['price'] * $item['quantity']);
            $count += $item['quantity'];
        }
        echo json_encode([
            "status" => "success", 
            "data" => $cart_items, 
            "total" => $total_price,
            "count" => $count
        ]);
        exit;
    }

    echo json_encode(["status" => "error", "message" => "Invalid action"]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
