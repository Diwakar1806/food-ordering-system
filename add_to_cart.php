<?php
session_start();

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    // Initialize the cart session array if it doesn't exist yet
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // If the item is already in the cart, increase the quantity by 1
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += 1;
    } else {
        // Otherwise, add the item to the cart with a quantity of 1
        $_SESSION['cart'][$product_id] = 1;
    }
}

// Immediately redirect the user back to the menu so they can keep shopping
header("Location: index.php");
exit();
?>