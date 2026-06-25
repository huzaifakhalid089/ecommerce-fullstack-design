<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'orders.php';
    header('Location: ' . SITE_URL . '/login.php');
    exit();
}

$page_title = 'My Orders';
include 'includes/header.php';

$orders = getUserOrders();
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-primary-800 to-primary-600 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-white">My Orders</h1>
        <p class="text-primary-200 mt-2">View your order history</p>
    </div>
</section>

<section class="py-8">
    <div class="container mx-auto px-4">
        <?php if (count($orders) > 0): ?>
        <div class="space-y-6">
            <?php foreach ($orders as $order): ?>
            <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" data-aos="fade-up">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                        <div>
                            <h3 class="font-bold text-gray-900">Order #<?php echo h($order['order_number']); ?></h3>
                            <p class="text-sm text-gray-500">Placed on <?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1.5 rounded-full text-xs font-medium
                                <?php 
                                $status = $order['status'];
                                echo $status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 
                                     ($status === 'processing' ? 'bg-blue-100 text-blue-700' : 
                                     ($status === 'shipped' ? 'bg-purple-100 text-purple-700' : 
                                     ($status === 'delivered' ? 'bg-green-100 text-green-700' : 
                                     ($status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700'))));
                                ?>">
                                <?php echo ucfirst($status); ?>
                            </span>
                            <span class="text-lg font-bold text-gray-900"><?php echo formatPrice($order['total_amount']); ?></span>
                        </div>
                    </div>
                    
                    <div class="border-t pt-4">
                        <div class="grid sm:grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500">Payment</span>
                                <p class="font-medium text-gray-900"><?php echo $order['payment_method'] === 'cod' ? 'Cash on Delivery' : h($order['payment_method']); ?></p>
                            </div>
                            <div>
                                <span class="text-gray-500">Shipping To</span>
                                <p class="font-medium text-gray-900"><?php echo h($order['shipping_address']); ?></p>
                            </div>
                            <div>
                                <span class="text-gray-500">Total Items</span>
                                <p class="font-medium text-gray-900">
                                    <?php 
                                    $stmt = db()->prepare("SELECT SUM(quantity) as total FROM order_items WHERE order_id = ?");
                                    $stmt->execute([$order['id']]);
                                    $item_count = $stmt->fetch()['total'];
                                    echo $item_count . ' item(s)';
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <?php
                    $stmt = db()->prepare("SELECT * FROM order_items WHERE order_id = ?");
                    $stmt->execute([$order['id']]);
                    $items = $stmt->fetchAll();
                    ?>
                    <?php if (count($items) > 0): ?>
                    <div class="border-t mt-4 pt-4">
                        <h4 class="font-semibold text-gray-900 mb-3">Order Items</h4>
                        <div class="space-y-3">
                            <?php foreach ($items as $item): ?>
                            <div class="flex items-center justify-between bg-gray-50 rounded-xl px-4 py-3">
                                <div>
                                    <p class="font-medium text-gray-900"><?php echo h($item['product_name']); ?></p>
                                    <p class="text-sm text-gray-500">Qty: <?php echo $item['quantity']; ?> × <?php echo formatPrice($item['price']); ?></p>
                                </div>
                                <span class="font-semibold text-gray-900"><?php echo formatPrice($item['total']); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <!-- Empty State -->
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border">
            <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-receipt text-4xl text-gray-400"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-600 mb-2">No orders yet</h2>
            <p class="text-gray-500 mb-8">You haven't placed any orders yet. Start shopping!</p>
            <a href="<?php echo SITE_URL; ?>/shop.php" class="inline-flex items-center gap-2 bg-primary-600 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg">
                <i class="fas fa-store"></i> Start Shopping
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>