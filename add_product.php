<?php
session_start();
include 'db.php'; 

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $rate = $_POST['rate'];
    $discounted_rate = $_POST['discounted_rate'];

    try {
        // 2. Ensure 'uploads' folder exists
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $sql = "INSERT INTO products (name, description, rate, discounted_rate) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $description, $rate, $discounted_rate]);
        $productId = $pdo->lastInsertId();

        // 3. Handle Images with Name Sanitization
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                
                // Get the file extension (e.g., .jpg)
                $ext = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                
                // CREATE A SHORT, CLEAN NAME to avoid the 'Unable to move' error
                $cleanName = "item_" . time() . "_" . $key . "." . $ext;
                $targetPath = "uploads/" . $cleanName;

                if (move_uploaded_file($tmp_name, $targetPath)) {
                    $imgSql = "INSERT INTO product_images (product_id, image_path) VALUES (?, ?)";
                    $imgStmt = $pdo->prepare($imgSql);
                    $imgStmt->execute([$productId, $cleanName]);
                    $message = "Product and images uploaded successfully!";
                } else {
                    $message = "Error: System could not move the file to the uploads folder.";
                }
            }
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jerusha | Add Inventory</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0; padding: 20px; font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(-45deg, #2c3e50, #4ca1af, #c4e0e5, #4ca1af);
            background-size: 400% 400%;
            animation: gradientBG 20s ease infinite;
            min-height: 100vh; display: flex; justify-content: center; align-items: center;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px; border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            width: 100%; max-width: 600px; color: white;
        }

        .brand-title {
            font-family: 'Oswald', sans-serif; font-size: 2.5rem;
            text-transform: uppercase; letter-spacing: 5px;
            text-align: center; margin-bottom: 30px;
        }

        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; }

        input, textarea {
            width: 100%; padding: 12px; margin-bottom: 20px;
            border-radius: 8px; border: none; background: rgba(255, 255, 255, 0.9);
            color: #333; box-sizing: border-box; font-size: 1rem;
        }

        .btn-save {
            width: 100%; padding: 15px; background: #2c3e50; color: white;
            border: none; border-radius: 8px; font-family: 'Oswald', sans-serif;
            font-size: 1.2rem; text-transform: uppercase; cursor: pointer; transition: 0.3s;
        }

        .btn-save:hover { background: #000; transform: translateY(-3px); }

        .msg {
            text-align: center; padding: 15px; border-radius: 8px; margin-bottom: 20px;
            background: <?= strpos($message, 'Error') !== false ? 'rgba(231, 76, 60, 0.8)' : 'rgba(39, 174, 96, 0.8)' ?>;
        }

        .nav-link { display: block; text-align: center; margin-top: 20px; color: white; text-decoration: none; font-size: 0.8rem; opacity: 0.8; }
    </style>
</head>
<body>

    <div class="glass-card">
        <div class="brand-title">Jerusha Admin</div>
        
        <?php if($message): ?>
            <div class="msg"><?= $message ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <label>Product Name</label>
            <input type="text" name="name" placeholder="e.g. Nike White Shoes" required>

            <label>Description</label>
            <textarea name="description" rows="3" placeholder="Describe the item..."></textarea>

            <div style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label>Regular Rate ($)</label>
                    <input type="number" step="0.01" name="rate" required>
                </div>
                <div style="flex: 1;">
                    <label>Discount Rate ($)</label>
                    <input type="number" step="0.01" name="discounted_rate">
                </div>
            </div>

            <label>Product Images</label>
            <input type="file" name="images[]" multiple required style="background: transparent; color: white;">

            <button type="submit" class="btn-save">Save to Collection</button>
        </form>

        <a href="admin.php" class="nav-link">← Back to Dashboard</a>
    </div>

</body>
</html>