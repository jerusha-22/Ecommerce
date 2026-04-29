<?php
session_start();
include 'db.php';

$selected_ids = isset($_POST['selected_items']) ? $_POST['selected_items'] : [];
if (empty($selected_ids)) { header("Location: cart.php?error=no_selection"); exit; }

$cart = $_SESSION['cart'];
$total = 0;
$items = [];

$placeholders = implode(',', array_fill(0, count($selected_ids), '?'));
$stmt = $pdo->prepare("SELECT p.*, (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) as thumb 
                       FROM products p WHERE id IN ($placeholders)");
$stmt->execute($selected_ids);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364); min-height: 100vh; color: white; font-family: 'Segoe UI', sans-serif; }
        .checkout-grid { max-width: 1100px; margin: 60px auto; display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .glass-panel { background: rgba(255,255,255,0.1); backdrop-filter: blur(15px); padding: 35px; border-radius: 25px; border: 1px solid rgba(255,255,255,0.1); }
        .item-summary { display: flex; justify-content: space-between; margin-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 10px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border-radius: 10px; border: none; }
        .place-order-btn { width: 100%; padding: 15px; background: #27ae60; color: white; border: none; border-radius: 50px; font-weight: bold; cursor: pointer; font-size: 1.2rem; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="checkout-grid">
        <div class="glass-panel">
            <h2 style="font-family: 'Oswald';">YOUR SELECTION</h2>
            <?php foreach ($items as $item): 
                $qty = $cart[$item['id']];
                $subtotal = $item['discounted_rate'] * $qty;
                $total += $subtotal;
            ?>
                <div class="item-summary">
                    <span><?= htmlspecialchars($item['name']) ?> (x<?= $qty ?>)</span>
                    <span>$<?= number_format($subtotal, 2) ?></span>
                </div>
            <?php endforeach; ?>
            <h3 style="text-align: right; color: #27ae60; font-size: 2rem;">Total: $<?= number_format($total, 2) ?></h3>
        </div>

        <div class="glass-panel">
            <h2 style="font-family: 'Oswald';">SHIPPING & PAYMENT</h2>
            <form action="place_order.php" method="POST">
                <input type="text" name="customer_name" placeholder="Full Name" required>
                <input type="text" name="address" placeholder="Shipping Address" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
                
                <label style="font-size: 0.8rem; opacity: 0.7;">Payment Method</label>
                <select name="payment_method">
                    <option value="COD">Cash on Delivery</option>
                    <option value="Card">Credit/Debit Card (Mockup)</option>
                </select>

                <input type="hidden" name="total_amount" value="<?= $total ?>">
                <button type="submit" class="place-order-btn">PLACE ORDER NOW</button>
            </form>
        </div>
    </div>
</body>
</html>