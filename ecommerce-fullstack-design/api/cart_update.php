<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($quantity < 1) $quantity = 1;

$result = updateCartQuantity($cart_id, $quantity);

if ($result) {
    echo json_encode([
        'success' => true,
        'cart_count' => getCartCount(),
        'cart_total' => getCartTotal(),
        'item_total' => 0 // Will be updated client-side
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update cart.']);
}
?>