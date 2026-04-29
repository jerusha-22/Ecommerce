<?php
// CRITICAL: This must be the very first line of the file!
session_start();

// 1. Check if a Product ID was sent in the URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $product_id = $_GET['id'];

    // 2. If the cart doesn't exist yet, create it as an empty array
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // 3. If the item is already in the cart, increase the quantity
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        // Otherwise, add the item with a quantity of 1
        $_SESSION['cart'][$product_id] = 1;
    }

    // 4. Send the user to the cart page to see their item
    header("Location: cart.php");
    exit;
} else {
    // If someone tries to access this file without an ID, send them back to shop
    header("Location: shop.php");
    exit;
}
?>