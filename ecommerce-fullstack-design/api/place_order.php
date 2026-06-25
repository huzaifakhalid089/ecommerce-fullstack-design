<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => SITE_URL . '/login.php']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$address = trim($_POST['shipping_address'] ?? '');
$city = trim($_POST['shipping_city'] ?? '');
$state = trim($_POST['shipping_state'] ?? '');
$zip = trim($_POST['shipping_zip'] ?? '');
$country = trim($_POST['shipping_country'] ?? 'United States');
$payment_method = $_POST['payment_method'] ?? 'cod';
$notes = trim($_POST['notes'] ?? '');

if (empty($address) || empty($city) || empty($state) || empty($zip)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all shipping fields.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_items = getCartItems();
$cart_total = getCartTotal();

if (count($cart_items) === 0) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty.', 'redirect' => SITE_URL . '/cart.php']);
    exit();
}

try {
    $db = db();
    $db->beginTransaction();
    
    $shipping = $cart_total > FREE_SHIPPING_MIN ? 0 : SHIPPING_COST;
    $tax = $cart_total * TAX_RATE;
    $total = $cart_total + $shipping + $tax;
    $order_number = createOrderNumber();
    $shipping_address = "$address, $city, $state, $zip, $country";
    
    $stmt = $db->prepare("INSERT INTO orders (order_number, user_id, total_amount, subtotal, shipping, tax, payment_method, shipping_address, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$order_number, $user_id, $total, $cart_total, $shipping, $tax, $payment_method, $shipping_address, $notes]);
    $order_id = $db->lastInsertId();
    
    foreach ($cart_items as $item) {
        $item_total = $item['price'] * $item['quantity'];
        $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, total) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['id'], $item['name'], $item['quantity'], $item['price'], $item_total]);
        
        $stmt = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt->execute([$item['quantity'], $item['id']]);
    }
    
    // Clear cart
    $db->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);
    
    $db->commit();
    
    // Notify admin about new order
    $stmt = $db->prepare("SELECT id FROM users WHERE role = 'admin'");
    $stmt->execute();
    $admins = $stmt->fetchAll();
    foreach ($admins as $admin) {
        createNotification(
            $admin['id'],
            'order_placed',
            'New Order Placed',
            "Order #$order_number has been placed by {$_SESSION['user_name']}. Total: " . formatPrice($total),
            SITE_URL . '/admin/orders.php',
            $admin['id']
        );
    }
    
    // Notify user
    createNotification(
        $user_id,
        'order_update',
        'Order Placed Successfully',
        "Your order #$order_number has been placed successfully. Total: " . formatPrice($total),
        SITE_URL . '/orders.php'
    );
    
    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully!',
        'order_id' => $order_id,
        'order_number' => $order_number
    ]);
    
} catch (Exception $e) {
    $db->rollBack();
    error_log("Order placement failed: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to place order. Please try again.']);
}
?>