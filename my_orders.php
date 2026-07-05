<?php
session_start();
require 'config/db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch the user's order history
$stmt = $conn->prepare("SELECT id, total_price, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders - QuickBite</title>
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

    <div class="container mt-5 mb-5">
        <h2 class="mb-4 fw-bold text-center">📦 Order History</h2>
        
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="alert alert-success text-center mb-4 shadow-sm">
                <strong>Success!</strong> Your order has been placed successfully and is now pending.
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <?php if ($result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order #</th>
                                            <th>Date placed</th>
                                            <th>Total Price</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td class="fw-bold text-secondary">#000<?php echo $row['id']; ?></td>
                                                <td><?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?></td>
                                                <td class="fw-bold">₹<?php echo number_format($row['total_price'], 2); ?></td>
                                                <td>
                                                    <?php 
                                                        // Badge styling based on status
                                                        $badge_class = 'bg-warning text-dark'; // Pending
                                                        if ($row['status'] === 'Preparing') $badge_class = 'bg-primary';
                                                        if ($row['status'] === 'Delivered') $badge_class = 'bg-success';
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>">
                                                        <?php echo htmlspecialchars($row['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <h5 class="text-muted">You haven't placed any orders yet.</h5>
                                <a href="index.php" class="btn btn-danger mt-3">Browse Menu</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $stmt->close(); ?>