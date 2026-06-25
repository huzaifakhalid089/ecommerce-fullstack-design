<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireAdmin();

$page_title = 'Manage Orders';
include '../includes/header.php';

$orders = getAllOrders();
?>

<div class="bg-gradient-to-r from-primary-800 to-primary-600 py-8">
    <div class="container mx-auto px-4 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white">Manage Orders</h1>
            <p class="text-primary-200 mt-1">View and manage customer orders</p>
        </div>
        <a href="index.php" class="bg-white text-primary-900 px-4 py-2 rounded-lg hover:bg-gray-100 transition font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Dashboard
        </a>
    </div>
</div>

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
                            <p class="text-sm text-gray-500">
                                Placed by <strong><?php echo h($order['user_name']); ?></strong> 
                                (<?php echo h($order['user_email']); ?>) on 
                                <?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?>
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-lg font-bold text-gray-900"><?php echo formatPrice($order['total_amount']); ?></span>
                        </div>
                    </div>
                    
                    <div class="grid sm:grid-cols-4 gap-4 text-sm mb-4">
                        <div>
                            <span class="text-gray-500">Status</span>
                            <div class="mt-1">
                                <select class="order-status-select px-3 py-1.5 rounded-xl text-sm font-medium border
                                    <?php echo $order['status'] === 'pending' ? 'border-yellow-300 bg-yellow-50 text-yellow-700' : 
                                         ($order['status'] === 'processing' ? 'border-blue-300 bg-blue-50 text-blue-700' : 
                                         ($order['status'] === 'shipped' ? 'border-purple-300 bg-purple-50 text-purple-700' : 
                                         ($order['status'] === 'delivered' ? 'border-green-300 bg-green-50 text-green-700' : 
                                         ($order['status'] === 'cancelled' ? 'border-red-300 bg-red-50 text-red-700' : 'border-gray-300')))); ?>"
                                    data-order-id="<?php echo $order['id']; ?>">
                                    <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <span class="text-gray-500">Payment</span>
                            <p class="font-medium text-gray-900"><?php echo $order['payment_method'] === 'cod' ? 'Cash on Delivery' : h($order['payment_method']); ?></p>
                        </div>
                        <div>
                            <span class="text-gray-500">Payment Status</span>
                            <p class="font-medium text-gray-900"><?php echo ucfirst($order['payment_status']); ?></p>
                        </div>
                        <div>
                            <span class="text-gray-500">Shipping To</span>
                            <p class="font-medium text-gray-900"><?php echo h($order['shipping_address']); ?></p>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <?php
                    $stmt = db()->prepare("SELECT * FROM order_items WHERE order_id = ?");
                    $stmt->execute([$order['id']]);
                    $items = $stmt->fetchAll();
                    ?>
                    <?php if (count($items) > 0): ?>
                    <div class="border-t pt-4 mt-4">
                        <h4 class="font-semibold text-gray-900 mb-3">Items Purchased</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="text-left p-3 font-medium text-gray-500">Product</th>
                                        <th class="text-center p-3 font-medium text-gray-500">Qty</th>
                                        <th class="text-right p-3 font-medium text-gray-500">Price</th>
                                        <th class="text-right p-3 font-medium text-gray-500">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="p-3 font-medium text-gray-900"><?php echo h($item['product_name']); ?></td>
                                        <td class="p-3 text-center"><?php echo $item['quantity']; ?></td>
                                        <td class="p-3 text-right"><?php echo formatPrice($item['price']); ?></td>
                                        <td class="p-3 text-right font-medium"><?php echo formatPrice($item['total']); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="p-3 text-right font-medium">Subtotal</td>
                                        <td class="p-3 text-right"><?php echo formatPrice($order['subtotal']); ?></td>
                                    </tr>
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="p-3 text-right font-medium">Shipping</td>
                                        <td class="p-3 text-right"><?php echo $order['shipping'] > 0 ? formatPrice($order['shipping']) : 'Free'; ?></td>
                                    </tr>
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="p-3 text-right font-medium">Tax</td>
                                        <td class="p-3 text-right"><?php echo formatPrice($order['tax']); ?></td>
                                    </tr>
                                    <tr class="bg-gray-50 font-bold">
                                        <td colspan="3" class="p-3 text-right">Total</td>
                                        <td class="p-3 text-right text-lg"><?php echo formatPrice($order['total_amount']); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border">
            <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shopping-cart text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-600 mb-2">No orders yet</h3>
            <p class="text-gray-500">No orders have been placed yet.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
$(document).ready(function() {
    $('.order-status-select').change(function() {
        var select = $(this);
        var orderId = select.data('order-id');
        var status = select.val();
        
        $.ajax({
            url: SITE_URL + '/api/order_status.php',
            type: 'POST',
            data: {
                order_id: orderId,
                status: status
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    showToast('success', 'Order status updated to: ' + status.charAt(0).toUpperCase() + status.slice(1));
                } else {
                    showToast('error', res.message);
                }
            },
            error: function() {
                showToast('error', 'Failed to update order status.');
            }
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>