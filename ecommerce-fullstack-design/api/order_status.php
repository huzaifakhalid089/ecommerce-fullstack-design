<?php
// api/order_status.php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$status = isset($_POST['status']) ? trim($_POST['status']) : '';

$valid_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

if ($order_id <= 0 || !in_array($status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit();
}

try {
    $db = db();
    
    // Check if order exists
    $stmt = $db->prepare("SELECT id, user_id, order_number FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
    
    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit();
    }
    
    // Update order status
    $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $result = $stmt->execute([$status, $order_id]);
    
    if ($result) {
        // Notify user about order status update
        try {
            createNotification(
                $order['user_id'],
                'order_update',
                'Order Status Updated',
                "Your order #{$order['order_number']} status has been updated to: " . ucfirst($status),
                SITE_URL . '/orders.php'
            );
        } catch (Exception $e) {
            // Notification failed but order update succeeded
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'Order status updated successfully to: ' . ucfirst($status)
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update order status. Please try again.']);
    }
} catch (PDOException $e) {
    error_log("Order status update error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    error_log("Order status update error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>