<?php
session_start();
require 'config/db.php';

// Security Check: Only Admins allowed
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_class = "";

// Handle Status Update (The 'U' in CRUD: Update)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    
    if ($stmt->execute()) {
        $msg = "Order #000{$order_id} status updated to {$new_status}!";
        $msg_class = "alert-success";
    } else {
        $msg = "Failed to update order status.";
        $msg_class = "alert-danger";
    }
    $stmt->close();
}

// Fetch all orders and join with the users table to get the customer's name
$query = "SELECT orders.id, users.full_name, orders.total_price, orders.status, orders.created_at 
          FROM orders 
          JOIN users ON orders.user_id = users.id 
          ORDER BY orders.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Admin Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="admin_dashboard.php">👑 QuickBite Admin</a>
            <div class="d-flex align-items-center">
                <a href="admin_dashboard.php" class="btn btn-sm btn-outline-light me-2">Back to Dashboard</a>
                <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <h2 class="mb-4">📦 Order Management</h2>
        
        <?php if($msg): ?>
            <div class="alert <?php echo $msg_class; ?> shadow-sm"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Order #</th>
                                <th>Customer Name</th>
                                <th>Date & Time</th>
                                <th>Total Amount</th>
                                <th>Status Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-bold">#000<?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo date('M j, g:i A', strtotime($row['created_at'])); ?></td>
                                        <td class="fw-bold text-success">₹<?php echo number_format($row['total_price'], 2); ?></td>
                                        <td>
                                            <!-- Status Update Form -->
                                            <form method="POST" action="" class="d-flex align-items-center m-0">
                                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                                <select name="status" class="form-select form-select-sm me-2" style="width: 130px;">
                                                    <option value="Pending" <?php echo ($row['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="Preparing" <?php echo ($row['status'] == 'Preparing') ? 'selected' : ''; ?>>Preparing</option>
                                                    <option value="Delivered" <?php echo ($row['status'] == 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
                                                </select>
                                                <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">No orders have been placed yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>