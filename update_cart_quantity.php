<?php
session_start();

if (isset($_POST['id']) && isset($_POST['qty'])) {
    $id = $_POST['id'];
    $qty = intval($_POST['qty']);

    if ($qty > 0) {
        // Update session with new quantity
        $_SESSION['cart'][$id] = $qty;
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
} else {
    echo json_encode(['status' => 'error']);
}