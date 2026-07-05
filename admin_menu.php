<?php
session_start();
require 'config/db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_class = "";

// Handle Form Submission (The 'C' in CRUD: Create)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $image_url = 'default_food.png'; // Fallback image

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB

        if (!in_array($_FILES['image']['type'], $allowed_types)) {
            $msg = "Invalid image format. Only JPG, PNG, and GIF allowed.";
            $msg_class = "alert-danger";
        } elseif ($_FILES['image']['size'] > $max_size) {
            $msg = "Image is too large. Maximum size is 2MB.";
            $msg_class = "alert-danger";
        } else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_filename = "food_" . time() . "." . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $new_filename)) {
                $image_url = $new_filename;
            }
        }
    }

    // Insert into Database if no errors
    if (empty($msg)) {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, image_url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $name, $description, $price, $image_url);
        
        if ($stmt->execute()) {
            $msg = "Food item added successfully!";
            $msg_class = "alert-success";
        } else {
            $msg = "Error adding item to the database.";
            $msg_class = "alert-danger";
        }
        $stmt->close();
    }
}

// Fetch all products (The 'R' in CRUD: Read)
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Menu - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="admin_dashboard.php">👑 QuickBite Admin</a>
            <div class="d-flex align-items-center">
                <a href="admin_dashboard.php" class="btn btn-sm btn-outline-light me-2">Back to Dashboard</a>
                <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <!-- Add New Product Form -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Add Menu Item</h5>
                    </div>
                    <div class="card-body">
                        <?php if($msg): ?>
                            <div class="alert <?php echo $msg_class; ?>"><?php echo $msg; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Food Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Food Image (Max 2MB)</label>
                                <input type="file" name="image" class="form-control" accept="image/jpeg, image/png, image/gif">
                            </div>
                            <button type="submit" name="add_product" class="btn btn-success w-100">Add to Menu</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Current Menu Table -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Current Menu</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result->num_rows > 0): ?>
                                        <?php while($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <img src="uploads/<?php echo htmlspecialchars($row['image_url']); ?>" alt="Food" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                                </td>
                                                <td class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></td>
                                                <td class="text-muted small"><?php echo htmlspecialchars($row['description']); ?></td>
                                                <td class="text-success fw-bold">₹<?php echo number_format($row['price'], 2); ?></td>
                                                <td>
                                                    <a href="admin_delete_food.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4">No food items found. Add some to the menu!</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>