<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['customer_name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $total = $_POST['total_amount'];

    try {
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, address, phone, total_amount) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $address, $phone, $total]);
        
        unset($_SESSION['cart']); // Clear bag

        echo "<div style='background:#0f2027; color:white; height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; font-family:sans-serif;'>
                <h1 style='color:#27ae60; font-size:4rem;'>✔</h1>
                <h1>ORDER PLACED!</h1>
                <p>Thank you for shopping with Jerusha.</p>
                <a href='shop.php' style='color:#4ca1af; text-decoration:none; margin-top:20px;'>Back to Shop</a>
              </div>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}