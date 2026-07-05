<?php
session_start();
require 'config/db.php';

// Security: Kick out anyone who is not an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch Analytics
$user_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='user'")->fetch_assoc()['total'];
$product_count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$order_count = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Food Ordering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Admin Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="admin_dashboard.php">👑 QuickBite Admin</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Admin: <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">Admin Command Center</h2>
        
        <!-- Analytics Cards -->
        <div class="row mb-5">
            <div class="col-md-4">
                <div class="card text-white bg-primary shadow">
                    <div class="card-body">
                        <h5 class="card-title">Total Customers</h5>
                        <h2 class="display-5 fw-bold"><?php echo $user_count; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success shadow">
                    <div class="card-body">
                        <h5 class="card-title">Menu Items</h5>
                        <h2 class="display-5 fw-bold"><?php echo $product_count; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-danger shadow">
                    <div class="card-body">
                        <h5 class="card-title">Total Orders</h5>
                        <h2 class="display-5 fw-bold"><?php echo $order_count; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Management Links -->
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-5">
                        <h4 class="mb-3">🍔 Manage Menu</h4>
                        <p class="text-muted">Add new food items, update prices, or remove unavailable dishes.</p>
                        <a href="admin_menu.php" class="btn btn-success btn-lg w-100">Go to Menu Manager</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-5">
                        <h4 class="mb-3">📦 Manage Orders</h4>
                        <p class="text-muted">Track customer orders and update delivery statuses.</p>
                        <a href="admin_orders.php" class="btn btn-primary btn-lg w-100">Go to Order Manager</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>