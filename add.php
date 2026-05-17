<?php
session_start();
require_once 'config/db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';

    // Handle Image Upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'assets/images/';
        
        // Ensure directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_path = $upload_dir . $file_name;
        $file_type = strtolower(pathinfo($target_path, PATHINFO_EXTENSION));

        // Validate file type
        $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_path = $target_path;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG & WEBP files are allowed.";
        }
    } else {
        $error = "Please select an image to upload.";
    }

    if (empty($error)) {
        if (empty($title) || empty($description) || empty($price) || empty($image_path)) {
            $error = "All fields are required.";
        } elseif (!is_numeric($price)) {
            $error = "Price must be a number.";
        } else {
            // Insert into database
            $stmt = $pdo->prepare("INSERT INTO products (title, description, price, image_path) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$title, $description, $price, $image_path])) {
                header("Location: dashboard.php?msg=Product+added+successfully");
                exit;
            } else {
                $error = "Failed to add product to database.";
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
    <title>Add Product - Green Fresh</title>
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
            <h3 class="mb-4 text-success fw-bold">Add New Product</h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="add.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Product Title</label>
                    <input type="text" class="form-control" name="title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" name="description" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Price ($)</label>
                    <input type="number" step="0.01" class="form-control" name="price" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Product Image</label>
                    <input type="file" class="form-control" name="image" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-success w-100 py-2 fw-bold">Save Product</button>
            </form>
        </div>
    </div>

</body>
</html>
