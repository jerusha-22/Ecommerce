<?php
session_start();
include 'db.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$items = [];
$total = 0;

if (!empty($cart)) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $sql = "SELECT p.*, pi.image_path as thumb 
            FROM products p 
            LEFT JOIN product_images pi ON p.id = pi.product_id 
            WHERE p.id IN ($placeholders) 
            GROUP BY p.id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($ids);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
include 'header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&family=Poppins:wght@300;600&display=swap" rel="stylesheet">

<style>
    body { background: #1a2a2d; color: white; font-family: 'Poppins', sans-serif; }
    .cart-box { max-width: 900px; margin: 60px auto; background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); padding: 40px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.1); }
    .item-row { display: flex; align-items: center; justify-content: space-between; padding: 25px 0; border-bottom: 1px solid rgba(255,255,255,0.1); }
    .qty-controls { display: flex; align-items: center; gap: 15px; background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 50px; }
    .qty-btn { background: none; border: none; color: #27ae60; font-size: 1.5rem; font-weight: bold; cursor: pointer; transition: 0.3s; padding: 0 10px; }
    .qty-btn:hover { color: white; transform: scale(1.2); }
    .subtotal-text { color: #27ae60; font-weight: 600; font-size: 1.2rem; min-width: 100px; text-align: right; }
    .checkout-btn { width: 100%; padding: 20px; background: #27ae60; color: white; border: none; border-radius: 50px; font-weight: bold; cursor: pointer; font-size: 1.2rem; margin-top: 40px; transition: 0.4s; font-family: 'Oswald'; letter-spacing: 2px; }
    .checkout-btn:hover { background: #2ecc71; box-shadow: 0 10px 20px rgba(39, 174, 96, 0.3); transform: translateY(-3px); }
</style>

<div class="cart-box">
    <h2 style="font-family: 'Oswald'; letter-spacing: 3px; border-bottom: 2px solid #27ae60; display: inline-block; padding-bottom: 10px;">YOUR SHOPPING BAG</h2>

    <?php if (!empty($items)): ?>
        <form action="checkout.php" method="POST">
            <?php foreach ($items as $item): 
                $qty = $cart[$item['id']];
                $price = $item['discounted_rate'];
                $subtotal = $price * $qty;
                $total += $subtotal;
                $img = !empty($item['thumb']) ? "uploads/".$item['thumb'] : "https://via.placeholder.com/80";
            ?>
                <div class="item-row" id="row-<?= $item['id'] ?>">
                    <div style="display: flex; align-items: center; gap: 20px;">
                        <input type="checkbox" name="selected_items[]" value="<?= $item['id'] ?>" checked style="transform: scale(1.5); accent-color: #27ae60;">
                        <img src="<?= $img ?>" width="80" height="80" style="object-fit: cover; border-radius: 15px;">
                        <div>
                            <div style="font-weight: 600; font-size: 1.1rem;"><?= htmlspecialchars($item['name']) ?></div>
                            <div style="color: #888; font-size: 0.9rem;">Unit Price: $<?= number_format($price, 2) ?></div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 30px;">
                        <div class="qty-controls">
                            <button type="button" class="qty-btn" onclick="updateQty(<?= $item['id'] ?>, -1, <?= $price ?>)">−</button>
                            <span id="qty-<?= $item['id'] ?>" style="font-weight: 600; width: 20px; text-align: center;"><?= $qty ?></span>
                            <button type="button" class="qty-btn" onclick="updateQty(<?= $item['id'] ?>, 1, <?= $price ?>)">+</button>
                        </div>
                        
                        <div class="subtotal-text">$<span id="sub-<?= $item['id'] ?>"><?= number_format($subtotal, 2) ?></span></div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div style="text-align: right; margin-top: 30px; font-size: 1.8rem; font-family: 'Oswald';">
                Total: <span style="color: #27ae60;">$</span><span id="grand-total" style="color: #27ae60;"><?= number_format($total, 2) ?></span>
            </div>

            <button type="submit" class="checkout-btn">PROCEED TO CHECKOUT</button>
        </form>
    <?php else: ?>
        <div style="text-align: center; padding: 60px 0;">
            <p style="font-size: 1.2rem; opacity: 0.6;">Your bag is empty.</p>
            <a href="shop.php" style="color: #27ae60; text-decoration: none; font-weight: 600;">EXPLORE COLLECTION →</a>
        </div>
    <?php endif; ?>
</div>

<script>
function updateQty(id, change, price) {
    const qtySpan = document.getElementById('qty-' + id);
    const subSpan = document.getElementById('sub-' + id);
    const totalSpan = document.getElementById('grand-total');
    
    let currentQty = parseInt(qtySpan.innerText);
    let newQty = currentQty + change;

    if (newQty < 1) return; // Prevent 0 or negative quantities

    // AJAX to update Session in background
    fetch('update_cart_logic.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}&qty=${newQty}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update UI values immediately
            qtySpan.innerText = newQty;
            
            let newSubtotal = newQty * price;
            subSpan.innerText = newSubtotal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
            
            // Recalculate Grand Total
            let newGrandTotal = 0;
            document.querySelectorAll('.subtotal-text span').forEach(el => {
                newGrandTotal += parseFloat(el.innerText.replace(/,/g, ''));
            });
            totalSpan.innerText = newGrandTotal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
    });
}
</script>