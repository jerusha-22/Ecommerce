<?php
session_start();
include 'db.php';

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = $_GET['id'];

// 1. Fetch current product data
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

// 2. Fetch current images
$imgStmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
$imgStmt->execute([$id]);
$currentImages = $imgStmt->fetchAll();

// 3. Handle the Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $rate = $_POST['rate'];
    $d_rate = $_POST['discounted_rate'];

    try {
        // Update text fields
        $updateSql = "UPDATE products SET name=?, description=?, rate=?, discounted_rate=? WHERE id=?";
        $pdo->prepare($updateSql)->execute([$name, $desc, $rate, $d_rate, $id]);

        // Handle new images (optional)
        if (!empty($_FILES['new_images']['name'][0])) {
            foreach ($_FILES['new_images']['tmp_name'] as $key => $tmp_name) {
                $ext = pathinfo($_FILES['new_images']['name'][$key], PATHINFO_EXTENSION);
                $fileName = "updated_" . time() . "_" . $key . "." . $ext;
                
                if (move_uploaded_file($tmp_name, "uploads/" . $fileName)) {
                    $pdo->prepare("INSERT INTO product_images (product_id, image_path) VALUES (?, ?)")
                        ->execute([$id, $fileName]);
                }
            }
        }
        header("Location: admin.php?msg=Success");
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jerusha | Edit Inventory</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0; padding: 20px; font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(-45deg, #2c3e50, #4ca1af, #c4e0e5, #4ca1af);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh; display: flex; justify-content: center; align-items: center;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px; border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            width: 100%; max-width: 700px; color: white;
        }

        .header-section { text-align: center; margin-bottom: 30px; }
        .brand-title { font-family: 'Oswald', sans-serif; font-size: 2rem; text-transform: uppercase; letter-spacing: 4px; margin: 0; }
        .sub-title { font-size: 0.8rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 2px; }

        label { display: block; margin-bottom: 8px; font-weight: bold; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: #c4e0e5; }

        input[type="text"], input[type="number"], textarea {
            width: 100%; padding: 12px; margin-bottom: 20px;
            border-radius: 10px; border: none; background: rgba(255, 255, 255, 0.9);
            color: #333; font-size: 1rem; box-sizing: border-box;
        }

        /* Current Image List */
        .current-images {
            display: flex; gap: 10px; overflow-x: auto; 
            padding: 10px; background: rgba(0,0,0,0.1); 
            border-radius: 15px; margin-bottom: 20px;
        }
        .current-images img {
            width: 80px; height: 80px; object-fit: cover;
            border-radius: 8px; border: 2px solid rgba(255,255,255,0.3);
        }

        .button-group { display: flex; gap: 15px; margin-top: 10px; }

        .btn-update {
            flex: 2; padding: 15px; background: #27ae60; color: white;
            border: none; border-radius: 10px; font-family: 'Oswald', sans-serif;
            font-size: 1.2rem; text-transform: uppercase; cursor: pointer;
            transition: 0.3s; box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
        }
        .btn-update:hover { background: #1e8449; transform: translateY(-2px); }

        .btn-cancel {
            flex: 1; padding: 15px; background: rgba(255,255,255,0.2); color: white;
            text-decoration: none; text-align: center; border-radius: 10px;
            font-family: 'Oswald', sans-serif; font-size: 1.2rem; text-transform: uppercase;
            transition: 0.3s;
        }
        .btn-cancel:hover { background: rgba(231, 76, 60, 0.8); }

        .file-input { background: transparent !important; color: white !important; }
    </style>
</head>
<body>

    <div class="glass-card">
        <div class="header-section">
            <h1 class="brand-title">Edit Product</h1>
            <p class="sub-title">Inventory ID: #<?= $id ?></p>
        </div>
        
        <form method="POST" enctype="multipart/form-data">
            <label>Product Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

            <label>Description</label>
            <textarea name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>

            <div style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label>Regular Rate ($)</label>
                    <input type="number" step="0.01" name="rate" value="<?= $product['rate'] ?>">
                </div>
                <div style="flex: 1;">
                    <label>Discounted Rate ($)</label>
                    <input type="number" step="0.01" name="discounted_rate" value="<?= $product['discounted_rate'] ?>">
                </div>
            </div>

            <label>Existing Collection Images</label>
            <div class="current-images">
                <?php foreach ($currentImages as $img): ?>
                    <img src="uploads/<?= $img['image_path'] ?>" title="Current Image">
                <?php endforeach; ?>
            </div>

            <label>Add New Images to Gallery</label>
            <input type="file" name="new_images[]" multiple class="file-input">

            <div class="button-group">
                <button type="submit" class="btn-update">Update Product</button>
                <a href="admin.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>