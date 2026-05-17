<?php
session_start();
require_once 'config/db.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $product_id = $_POST['product_id'] ?? 0;
        
        if ($product_id) {
            // Check if product exists in database
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {
                // Check if already in cart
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
                
                // Redirect back to referring page or index
                $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
                header("Location: " . $referer . "#products");
                exit;
            }
        }
    } elseif ($action === 'remove') {
        $product_id = $_POST['product_id'] ?? 0;
        
        if ($product_id) {
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['id'] == $product_id) {
                    unset($_SESSION['cart'][$key]);
                    break;
                }
            }
            // Re-index array
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            
            header("Location: cart.php");
            exit;
        }
    }
}

// Fallback redirect
header("Location: index.php");
exit;
?>
