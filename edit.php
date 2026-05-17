<?php
session_start();
require_once 'config/db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$error = '';
$product = null;

// Fetch product details
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        header("Location: dashboard.php?err=Product+not+found");
        exit;
    }
} else {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    
    $image_path = $product['image_path']; // Keep existing image by default

    // Handle Image Upload if new image is provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'assets/images/';
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_path = $upload_dir . $file_name;
        $file_type = strtolower(pathinfo($target_path, PATHINFO_EXTENSION));

        $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                // Delete old image if it exists
                if (file_exists($product['image_path'])) {
                    unlink($product['image_path']);
                }
                $image_path = $target_path;
            } else {
                $error = "Failed to upload new image.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG & WEBP files are allowed.";
        }
    }

    if (empty($error)) {
        if (empty($title) || empty($description) || empty($price)) {
            $error = "All fields are required.";
        } elseif (!is_numeric($price)) {
            $error = "Price must be a number.";
        } else {
            $stmt = $pdo->prepare("UPDATE products SET title = ?, description = ?, price = ?, image_path = ? WHERE id = ?");
            if ($stmt->execute([$title, $description, $price, $image_path, $id])) {
                header("Location: dashboard.php?msg=Product+updated+successfully");
                exit;
            } else {
                $error = "Failed to update product in database.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Green Fresh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold text-success" href="dashboard.php">🌿 Green Fresh Admin</a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm fw-bold">Back to Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-5 d-flex justify-content-center">
        <div class="card p-4 shadow-sm" style="width: 100%; max-width: 600px;">
            <h3 class="mb-4 text-success fw-bold">Edit Product</h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="edit.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Product Title</label>
                    <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($product['title']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Price ($)</label>
                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Product Image (Leave blank to keep existing)</label>
                    <div class="mb-2">
                        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="Current Image" width="100" class="rounded border">
                    </div>
                    <input type="file" class="form-control" name="image" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Update Product</button>
            </form>
        </div>
    </div>

</body>
</html>
