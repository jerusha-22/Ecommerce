<?php
include 'db.php';
$id = $_GET['id'];

// 1. Find images to delete from folder
$stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
$stmt->execute([$id]);
$images = $stmt->fetchAll();

foreach ($images as $img) {
    unlink("uploads/" . $img['image_path']); // Deletes physical file
}

// 2. Delete from Database (Cascading will handle the images table)
$pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);

header("Location: admin.php");