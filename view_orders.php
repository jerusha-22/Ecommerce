<?php
include 'db.php';
$orders = $pdo->query("SELECT o.*, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY created_at DESC")->fetchAll();
?>

<h2>Incoming Orders</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Products (IDs)</th>
        <th>Total</th>
        <th>Address</th>
        <th>Status</th>
    </tr>
    <?php foreach ($orders as $o): ?>
    <tr>
        <td><?= $o['id'] ?></td>
        <td><?= $o['email'] ?></td>
        <td><?= $o['product_ids'] ?></td>
        <td>$<?= $o['total_amount'] ?></td>
        <td><?= nl2br($o['address']) ?></td>
        <td><strong><?= $o['status'] ?></strong></td>
    </tr>
    <?php endforeach; ?>
</table>