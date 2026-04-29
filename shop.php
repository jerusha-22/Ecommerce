<?php
session_start();
include 'db.php';

// 1. Filter Logic
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    // Basic query with the first image found for each product
    $query = "SELECT p.*, (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) as thumb 
              FROM products p";
    
    $params = [];
    if ($search !== '') {
        $query .= " WHERE p.name LIKE ? OR p.description LIKE ?";
        $params = ["%$search%", "%$search%"];
    }

    $query .= " ORDER BY p.id DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop Collection | Jerusha</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --glass: rgba(255, 255, 255, 0.15);
            --border: rgba(255, 255, 255, 0.2);
            --accent: #4ca1af;
        }

        body {
            margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(-45deg, #2c3e50, #4ca1af, #2c3e50, #000);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh; color: white;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .shop-layout {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 40px;
            max-width: 1300px;
            margin: 50px auto;
            padding: 0 20px;
        }

        /* Sidebar Styling */
        .sidebar {
            background: var(--glass);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid var(--border);
            height: fit-content;
        }

        .sidebar h2 { font-family: 'Oswald'; text-transform: uppercase; letter-spacing: 2px; }
        .cat-list { list-style: none; padding: 0; }
        .cat-list li { margin: 15px 0; }
        .cat-list a { color: white; text-decoration: none; opacity: 0.7; transition: 0.3s; }
        .cat-list a:hover { opacity: 1; color: var(--accent); padding-left: 5px; }

        /* Search Bar */
        .search-box {
            background: white;
            padding: 5px;
            border-radius: 50px;
            display: flex;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .search-box input {
            flex: 1; border: none; padding: 12px 20px; border-radius: 50px; outline: none;
        }
        .search-box button {
            background: #2c3e50; color: white; border: none; padding: 0 25px; 
            border-radius: 50px; cursor: pointer; font-family: 'Oswald';
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: 0.4s ease;
            text-align: center;
            padding-bottom: 25px;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border-color: rgba(255,255,255,0.5);
        }

        .img-container {
            width: 100%;
            height: 320px;
            background: rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .product-card:hover .img-container img {
            transform: scale(1.1);
        }

        .product-card h3 {
            font-family: 'Oswald';
            text-transform: uppercase;
            margin: 20px 0 10px;
            letter-spacing: 1px;
        }

        .price-tag {
            font-size: 1.4rem;
            color: #27ae60;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn-view {
            display: inline-block;
            text-decoration: none;
            color: white;
            border: 1px solid white;
            padding: 10px 25px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-view:hover {
            background: white;
            color: #2c3e50;
        }

        @media (max-width: 900px) {
            .shop-layout { grid-template-columns: 1fr; }
            .sidebar { display: none; }
        }
    </style>
</head>
<body>

<div class="shop-layout">
    <aside class="sidebar">
        <h2>Categories</h2>
        <ul class="cat-list">
            <li><a href="shop.php">All Collection</a></li>
            <li><a href="#">New Arrivals</a></li>
            <li><a href="#">Premium Shoes</a></li>
            <li><a href="#">Luxury Bags</a></li>
            <li><a href="#">Accessories</a></li>
        </ul>
        
        <div style="margin-top: 40px; font-size: 0.8rem; opacity: 0.5;">
            <p>JERUSHA © 2026</p>
        </div>
    </aside>

    <main>
        <form class="search-box" action="shop.php" method="GET">
            <input type="text" name="search" placeholder="Search the collection..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">SEARCH</button>
        </form>

        <div class="product-grid">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $p): ?>
                    <div class="product-card">
                        <div class="img-container">
                            <?php 
                                $imgName = $p['thumb'];
                                $finalPath = "uploads/" . $imgName;
                                if (empty($imgName) || !file_exists($finalPath)) {
                                    $finalPath = "https://via.placeholder.com/400x500?text=Jerusha+Luxury";
                                }
                            ?>
                            <img src="<?= $finalPath ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                        </div>
                        
                        <h3><?= htmlspecialchars($p['name']) ?></h3>
                        <div class="price-tag">$<?= number_format($p['discounted_rate'], 2) ?></div>
                        
                        <a href="product_view.php?id=<?= $p['id'] ?>" class="btn-view">Details</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 50px;">
                    <h3>No items found.</h3>
                    <p>Try a different search term or check back later!</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

</body>
</html>