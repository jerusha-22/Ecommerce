<?php
session_start();

if (isset($_POST['id']) && isset($_POST['qty'])) {
    $id = $_POST['id'];
    $qty = intval($_POST['qty']);

    if ($qty > 0) {
        $_SESSION['cart'][$id] = $qty;
        echo json_encode(['success' => true]);
    } else {
        unset($_SESSION['cart'][$id]); // Remove item if qty is 0
        echo json_encode(['success' => true]);
    }
} else {
    echo json_encode(['success' => false]);
}
?>