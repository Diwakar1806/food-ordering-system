<?php
session_start();
require 'config/db.php';

// Security Check: Only logged-in customers allowed
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

// Fetch all available food items from the database
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");

// Calculate total items in the cart (we will build the cart logic next!)
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu - QuickBite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .food-img { height: 200px; object-fit: cover; }
        .card:hover { transform: scale(1.02); transition: 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🍔 QuickBite</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3 d-none d-md-block">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                
                <!-- Cart Button -->
                <a href="cart.php" class="btn btn-warning fw-bold me-3">
                    🛒 Cart <span class="badge bg-dark rounded-pill"><?php echo $cart_count; ?></span>
                </a>
                
                <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Menu Area -->
    <div class="container mt-5 mb-5">
        <h2 class="mb-4 text-center fw-bold">Our Delicious Menu</h2>
        
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="uploads/<?php echo htmlspecialchars($row['image_url']); ?>" class="card-img-top food-img" alt="Food Image">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <p class="card-text text-muted small mb-3 flex-grow-1"><?php echo htmlspecialchars($row['description']); ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="fs-5 text-success fw-bold">₹<?php echo number_format($row['price'], 2); ?></span>
                                    
                                    <!-- Add to Cart Form -->
                                    <form action="add_to_cart.php" method="POST" class="m-0">
                                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Add to Cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <h4 class="text-muted">The menu is currently empty. Check back later!</h4>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>