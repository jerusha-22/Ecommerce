<?php
session_start();
include 'db.php';

// 1. SECURE THE ID - If no ID is in the URL, go back to shop
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

try {
    // 2. FETCH PRODUCT
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if (!$product) {
        die("<h1 style='color:white; text-align:center;'>Product Not Found in Database</h1>");
    }

    // 3. FETCH IMAGES
    $imgStmt = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
    $imgStmt->execute([$id]);
    $images = $imgStmt->fetchAll();

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?> | Jerusha</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; background: linear-gradient(-45deg, #2c3e50, #4ca1af); min-height: 100vh; font-family: 'Segoe UI', sans-serif; color: white; }
        .view-container { max-width: 1100px; margin: 60px auto; display: flex; gap: 50px; padding: 20px; background: rgba(255,255,255,0.1); border-radius: 30px; backdrop-filter: blur(10px); }
        .gallery { flex: 1; }
        .main-img { width: 100%; height: 500px; border-radius: 20px; object-fit: cover; background: white; }
        .thumbs { display: flex; gap: 10px; margin-top: 15px; }
        .thumbs img { width: 70px; height: 70px; object-fit: cover; border-radius: 10px; cursor: pointer; border: 2px solid transparent; }
        .thumbs img:hover { border-color: white; }
        .details { flex: 1; }
        h1 { font-family: 'Oswald'; font-size: 3rem; text-transform: uppercase; margin: 0; }
        .price-tag { font-size: 2rem; color: #27ae60; font-weight: bold; margin: 20px 0; }
        .buy-btn { display: block; padding: 20px; background: white; color: #2c3e50; text-align: center; text-decoration: none; border-radius: 50px; font-family: 'Oswald'; font-size: 1.2rem; transition: 0.3s; }
        .buy-btn:hover { background: #2c3e50; color: white; }
    </style>
</head>
<body>
    <div class="view-container">
        <div class="gallery">
            <?php 
                // Display the first image found, or a placeholder
                $mainImgSrc = !empty($images) ? "uploads/".$images[0]['image_path'] : "https://via.placeholder.com/500x600";
            ?>
            <img src="<?= $mainImgSrc ?>" id="bigImage" class="main-img">
            
    
        </div>

        <div class="details">
            <p style="text-transform:uppercase; letter-spacing:3px;">Jerusha Exclusive</p>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p style="font-size: 1.1rem; opacity: 0.8; line-height: 1.6;"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            
            <div class="price-tag">
                $<?= number_format($product['discounted_rate'], 2) ?>
                <span style="text-decoration:line-through; font-size: 1rem; color: #e74c3c; margin-left: 10px;">$<?= number_format($product['rate'], 2) ?></span>
            </div>

            <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="buy-btn">ADD TO BAG</a>
            <a href="index.php" style="display:block; text-align:center; margin-top:20px; color:white; text-decoration:none; opacity:0.5;">← Back to Shop</a>
        </div>
    </div>
</body>
</html>