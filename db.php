<?php
$host = 'localhost';
$db   = 'ecommerce_db';
$user = 'root';
$pass = '';

try {
    // Ensure this variable is exactly $pdo
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>