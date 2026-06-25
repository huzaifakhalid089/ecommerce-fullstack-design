<?php
// order-confirmation.php - Order success page
session_start();
ob_start(); // Start output buffering
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Order Confirmation';
include 'includes/header.php';

// Get order ID
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if (!$order_id) {
    header('Location: ' . SITE_URL . '/index.php');
    exit();
}

// Get order details
try {
    $stmt = db()->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    
    if (!$order) {
        header('Location: ' . SITE_URL . '/orders.php');
        exit();
    }
    
    // Get order items
    $stmt = db()->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll();
} catch (Exception $e) {
    header('Location: ' . SITE_URL . '/orders.php');
    exit();
}
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-green-600 to-green-500 py-12">
    <div class="container mx-auto px-4 text-center">
        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-check text-4xl text-green-600"></i>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-white">Order Confirmed!</h1>
        <p class="text-green-100 mt-2">Thank you for your purchase</p>
    </div>
</section>

<section class="py-8">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <!-- Order Info -->
            <div class="bg-white rounded-2xl shadow-sm border p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Order #<?php echo h($order['order_number']); ?></h2>
                        <p class="text-sm text-gray-500 mt-1">Placed on <?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?></p>
                    </div>
                    <div>
                        <span class="px-4 py-2 rounded-full text-sm font-medium
                            <?php 
                            echo $order['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 
                                 ($order['status'] === 'processing' ? 'bg-blue-100 text-blue-700' : 
                                 ($order['status'] === 'shipped' ? 'bg-purple-100 text-purple-700' : 
                                 ($order['status'] === 'delivered' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700')));
                            ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                </div>
                
                <!-- Shipping Address -->
                <div class="border-t pt-6">
                    <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-primary-600"></i> Shipping Address
                    </h3>
                    <p class="text-gray-600"><?php echo h($order['shipping_address']); ?></p>
                    <p class="text-gray-600"><?php echo h($order['shipping_city'] . ', ' . $order['shipping_state'] . ' ' . $order['shipping_zip']); ?></p>
                    <p class="text-gray-600"><?php echo h($order['shipping_country']); ?></p>
                </div>
                
                <!-- Payment Method -->
                <div class="border-t pt-6">
                    <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-credit-card text-primary-600"></i> Payment Method
                    </h3>
                    <p class="text-gray-600"><?php echo $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Credit/Debit Card'; ?></p>
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="bg-white rounded-2xl shadow-sm border p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Order Items</h3>
                <div class="space-y-4">
                    <?php foreach ($order_items as $item): ?>
                    <div class="flex gap-4 pb-4 border-b last:border-b-0">
                        <div class="w-20 h-20 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                            <?php 
                            $product = getProduct($item['product_id']);
                            if ($product && $product['image']): 
                            ?>
                            <img src="<?php echo getImageUrl($product['image']); ?>" alt="" class="w-full h-full object-cover">
                            <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-box text-gray-400 text-2xl"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900"><?php echo h($item['product_name']); ?></h4>
                            <p class="text-sm text-gray-500 mt-1">Qty: <?php echo $item['quantity']; ?> × <?php echo formatPrice($item['price']); ?></p>
                            <p class="font-bold text-gray-900 mt-1"><?php echo formatPrice($item['total']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Order Total -->
            <div class="bg-white rounded-2xl shadow-sm border p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-medium"><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Shipping</span>
                        <span class="font-medium"><?php echo $order['shipping_cost'] > 0 ? formatPrice($order['shipping_cost']) : '<span class="text-green-600 font-semibold">Free</span>'; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tax</span>
                        <span class="font-medium"><?php echo formatPrice($order['tax_amount']); ?></span>
                    </div>
                    <div class="border-t pt-2 flex justify-between">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="font-bold text-xl text-primary-600"><?php echo formatPrice($order['total_amount'] + ($order['shipping_cost'] ?? 0) + ($order['tax_amount'] ?? 0)); ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="<?php echo SITE_URL; ?>/orders.php" class="flex-1 bg-primary-600 text-white text-center py-3.5 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg">
                    <i class="fas fa-list mr-2"></i> View All Orders
                </a>
                <a href="<?php echo SITE_URL; ?>/shop.php" class="flex-1 border border-gray-300 text-gray-700 text-center py-3.5 rounded-xl font-medium hover:bg-gray-50 transition">
                    <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</parameter>
</write_to_file>