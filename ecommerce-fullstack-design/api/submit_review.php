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
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$comment = trim($_POST['comment'] ?? '');
$user_id = $_SESSION['user_id'];

if ($product_id <= 0 || $rating < 1 || $rating > 5 || empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Please provide a rating and comment.']);
    exit();
}

// Check if user already reviewed this product
$stmt = db()->prepare("SELECT id FROM reviews WHERE product_id = ? AND user_id = ?");
$stmt->execute([$product_id, $user_id]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'You have already reviewed this product.']);
    exit();
}

// Check product exists
$product = getProduct($product_id);
if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
    exit();
}

try {
    $stmt = db()->prepare("INSERT INTO reviews (product_id, user_id, rating, comment, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->execute([$product_id, $user_id, $rating, $comment]);
    
    echo json_encode(['success' => true, 'message' => 'Your review has been submitted and is pending approval.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to submit review.']);
}
?>