<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => SITE_URL . '/login.php']);
    exit();
}

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit();
}

$action = toggleWishlist($product_id);

if ($action === false) {
    echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => SITE_URL . '/login.php']);
    exit();
}

echo json_encode([
    'success' => true,
    'action' => $action,
    'message' => $action === 'added' ? 'Added to wishlist!' : 'Removed from wishlist'
]);
?>