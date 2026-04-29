<?php
session_start();
// Security check: Only let logged-in users see this
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jerusha Admin - Product Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 40px;
            font-family: 'Segoe UI', sans-serif;
            /* Uniform Motion Background */
            background: linear-gradient(-45deg, #2c3e50, #4ca1af, #c4e0e5, #4ca1af);
            background-size: 400% 400%;
            animation: gradientBG 20s ease infinite;
            min-height: 100vh;
            color: white;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .admin-container {
            max-width: 1000px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .brand-name {
            font-family: 'Oswald', sans-serif;
            font-size: 2.5rem;
            text-transform: uppercase;
            letter-spacing: 0.4rem;
            margin-bottom: 10px;
            display: block;
        }

        h2 {
            font-weight: 300;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding-bottom: 10px;
        }

        .btn-add {
            display: inline-block;
            background: #27ae60;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .btn-add:hover { background: #2ecc71; transform: scale(1.05); }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            border-radius: 10px;
            overflow: hidden; /* Rounds the table corners */
        }

        th {
            background: #2c3e50;
            color: white;
            text-align: left;
            padding: 15px;
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover { background: #f1f1f1; }

        /* Action Links */
        .action-links a {
            text-decoration: none;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .edit-link { color: #2980b9; }
        .delete-link { color: #c0392b; }

        .edit-link:hover { background: #d6eaf8; }
        .delete-link:hover { background: #f9ebea; }
        
        .nav-back {
            display: block;
            margin-top: 20px;
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="admin-container">
        <span class="brand-name">Jerusha</span>
        <h2>Admin Product Management</h2>

        <a href="add_product.php" class="btn-add">+ Add New Product</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td>#<?= $p['id'] ?></td>
                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                    <td>$<?= number_format($p['discounted_rate'], 2) ?></td>
                    <td class="action-links">
                        <a href="edit_product.php?id=<?= $p['id'] ?>" class="edit-link">Edit</a> | 
                        <a href="delete_product.php?id=<?= $p['id'] ?>" class="delete-link" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="index.php" class="nav-back">← Back to Shop</a>
    </div>

</body>
</html>