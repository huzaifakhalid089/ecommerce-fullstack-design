<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$review_id = isset($_POST['review_id']) ? (int)$_POST['review_id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($review_id <= 0 || !in_array($action, ['approved', 'rejected'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit();
}

try {
    $db = db();
    $db->beginTransaction();
    
    // Update review status
    $stmt = $db->prepare("UPDATE reviews SET status = ? WHERE id = ?");
    $stmt->execute([$action, $review_id]);
    
    // Get the product_id for this review
    $stmt = $db->prepare("SELECT product_id FROM reviews WHERE id = ?");
    $stmt->execute([$review_id]);
    $review = $stmt->fetch();
    
    if ($review) {
        // Recalculate product rating
        $stmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE product_id = ? AND status = 'approved'");
        $stmt->execute([$review['product_id']]);
        $rating_data = $stmt->fetch();
        
        $stmt = $db->prepare("UPDATE products SET rating = ?, review_count = ? WHERE id = ?");
        $stmt->execute([$rating_data['avg_rating'] ?: 0, $rating_data['count'] ?: 0, $review['product_id']]);
    }
    
    $db->commit();
    
    echo json_encode(['success' => true, 'message' => 'Review ' . $action . ' successfully!']);
} catch (Exception $e) {
    $db->rollBack();
    echo json_encode(['success' => false, 'message' => 'Failed to update review.']);
}
?>