<?php
session_start();
require 'config/db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$grand_total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - QuickBite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🍔 QuickBite</a>
            <div class="d-flex align-items-center">
                <a href="index.php" class="btn btn-sm btn-outline-light me-3">Back to Menu</a>
                <a href="logout.php" class="btn btn-sm btn-light text-danger fw-bold">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4 fw-bold text-center">🛒 Your Cart</h2>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <?php if (empty($cart_items)): ?>
                            <div class="text-center py-5">
                                <h5 class="text-muted">Your cart is completely empty!</h5>
                                <p class="text-muted mb-4">Looks like you haven't added any delicious food yet.</p>
                                <a href="index.php" class="btn btn-danger">Browse Menu</a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        foreach ($cart_items as $product_id => $quantity): 
                                            // Fetch product details
                                            $stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
                                            $stmt->bind_param("i", $product_id);
                                            $stmt->execute();
                                            $stmt->bind_result($name, $price);
                                            if ($stmt->fetch()) {
                                                $subtotal = $price * $quantity;
                                                $grand_total += $subtotal;
                                        ?>
                                            <tr>
                                                <td class="fw-bold"><?php echo htmlspecialchars($name); ?></td>
                                                <td>₹<?php echo number_format($price, 2); ?></td>
                                                <td><?php echo $quantity; ?></td>
                                                <td class="text-end fw-bold text-success">₹<?php echo number_format($subtotal, 2); ?></td>
                                            </tr>
                                        <?php 
                                            }
                                            $stmt->close();
                                        endforeach; 
                                        ?>
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="3" class="text-end fw-bold fs-5">Grand Total:</td>
                                            <td class="text-end fw-bold fs-5 text-danger">₹<?php echo number_format($grand_total, 2); ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="card-footer bg-white text-end p-3">
                                <form action="place_order.php" method="POST">
                                    <input type="hidden" name="total_price" value="<?php echo $grand_total; ?>">
                                    <button type="submit" class="btn btn-success btn-lg fw-bold">Place Order (Cash on Delivery)</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>