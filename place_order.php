<?php
session_start();
require 'config/db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['total_price'])) {
    $user_id = $_SESSION['user_id'];
    $total_price = $_POST['total_price'];

    // Prevent placing an order if the cart is empty or total is 0
    if ($total_price > 0 && !empty($_SESSION['cart'])) {
        
        // Insert the order into the database
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'Pending')");
        $stmt->bind_param("id", $user_id, $total_price);
        
        if ($stmt->execute()) {
            // Empty the cart after a successful order
            unset($_SESSION['cart']);
            
            // Redirect to their order history page
            header("Location: my_orders.php?success=1");
            exit();
        }
        $stmt->close();
    }
}

// Fallback redirect
header("Location: cart.php");
exit();
?>