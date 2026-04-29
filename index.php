<?php
session_start();
include 'db.php'; 

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    // Get products and their first image
    $query = "SELECT p.*, (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) as thumb 
              FROM products p";
    
    if ($search !== '') {
        $query .= " WHERE p.name LIKE :search OR p.description LIKE :search";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['search' => "%$search%"]);
    } else {
        $stmt = $pdo->query($query);
    }
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jerusha | Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; background: linear-gradient(-45deg, #2c3e50, #4ca1af); min-height: 100vh; font-family: 'Segoe UI', sans-serif; color: white; }
        .container { width: 90%; max-width: 1200px; margin: 0 auto; padding: 40px 0; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        .card { background: white; border-radius: 20px; overflow: hidden; color: #333; text-align: center; padding-bottom: 20px; transition: 0.3s; }
        .card:hover { transform: translateY(-10px); }
        .img-wrap { width: 100%; height: 300px; background: #eee; overflow: hidden; }
        .img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .price { color: #27ae60; font-weight: bold; font-size: 1.2rem; margin: 10px 0; }
        .btn { display: inline-block; padding: 10px 20px; background: #2c3e50; color: white; text-decoration: none; border-radius: 50px; font-family: 'Oswald'; }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-align:center; font-family:'Oswald'; letter-spacing:10px;">SHOP COLLECTION</h1>
        <div class="grid">
            <?php foreach ($products as $p): ?>
                <div class="card">
                    <div class="img-wrap">
                        <?php 
                            $img = !empty($p['thumb']) ? "uploads/".$p['thumb'] : "https://via.placeholder.com/300x400";
                        ?>
                        <img src="<?= $img ?>" alt="">
                    </div>
                    <h3 style="font-family:'Oswald';"><?= htmlspecialchars($p['name']) ?></h3>
                    <p class="price">$<?= number_format($p['discounted_rate'], 2) ?></p>
                    <a href="product_view.php?id=<?= $p['id'] ?>" class="btn">VIEW PRODUCT</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>