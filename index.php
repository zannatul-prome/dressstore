<?php
session_start();
require_once 'config/db.php';

// Fetch products for the services/products section
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 6");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Fresh - Organic Groceries</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-success fs-4" href="index.php">🌿 Green Fresh</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" aria-current="page" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#products">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#contact">Contact</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="darkModeToggle">
                        <label class="form-check-label" for="darkModeToggle">🌓</label>
                    </div>
                    
                    <a href="cart.php" class="btn btn-light text-success position-relative fw-bold shadow-sm border">
                        🛒 Cart
                        <?php if($cart_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $cart_count; ?>
                        </span>
                        <?php endif; ?>
                    </a>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn btn-outline-success fw-bold">Dashboard</a>
                        <a href="logout.php" class="btn btn-danger fw-bold">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-success fw-bold">Login</a>
                        <a href="register.php" class="btn btn-success fw-bold">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container mt-5">
            <h1 class="display-3 fw-bold mb-4">Fresh Organic Food <br>Delivered to You</h1>
            <p class="lead mb-4">Experience the best quality products sourced directly from nature. Healthy, fresh, and delicious.</p>
            <a href="#products" class="btn btn-light btn-lg text-success fw-bold px-4 rounded-pill">Shop Now</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80" alt="About Us" class="img-fluid rounded-4 shadow-lg">
                </div>
                <div class="col-md-6">
                    <h2 class="text-success fw-bold mb-3">About Green Fresh</h2>
                    <p class="fs-5">We are dedicated to bringing the freshest organic produce from local farms right to your doorstep. Our mission is to promote healthy living while supporting sustainable farming practices.</p>
                    <ul class="list-unstyled mt-4">
                        <li class="mb-2">✅ 100% Organic Products</li>
                        <li class="mb-2">✅ Locally Sourced</li>
                        <li class="mb-2">✅ Fast & Fresh Delivery</li>
                        <li class="mb-2">✅ Eco-friendly Packaging</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="text-success fw-bold">Our Fresh Products</h2>
                <p class="text-muted">Discover our hand-picked selection of daily fresh arrivals.</p>
            </div>
            
            <div class="row g-4">
                <?php if(count($products) > 0): ?>
                    <?php foreach($products as $product): ?>
                        <div class="col-md-4">
                            <div class="card h-100 rounded-4 overflow-hidden border-0 shadow-sm">
                                <img src="<?php echo htmlspecialchars($product['image_path']); ?>" class="card-img-top product-img" alt="<?php echo htmlspecialchars($product['title']); ?>" onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80'">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?php echo htmlspecialchars($product['title']); ?></h5>
                                    <p class="card-text text-muted"><?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?></p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="fs-4 fw-bold text-success">$<?php echo number_format($product['price'], 2); ?></span>
                                        <form action="cart_action.php" method="POST" class="m-0">
                                            <input type="hidden" name="action" value="add">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn btn-outline-success rounded-pill px-3">Add to Cart</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="lead">No products available at the moment. Check back soon!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card rounded-4 border-0 shadow p-5">
                        <h2 class="text-center text-success fw-bold mb-4">Get In Touch</h2>
                        <form onsubmit="event.preventDefault(); showNotification('Thank you for your message. We will get back to you soon!', 'success'); this.reset();">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Your Name</label>
                                    <input type="text" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Your Email</label>
                                    <input type="email" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Subject</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Message</label>
                                <textarea class="form-control" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-pill">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 text-center">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Green Fresh Website. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS & Custom Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
