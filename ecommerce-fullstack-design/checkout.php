<?php
// checkout.php - Complete checkout process
session_start();
ob_start(); // Start output buffering
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Require login
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: ' . SITE_URL . '/login.php');
    exit();
}

$page_title = 'Checkout';
include 'includes/header.php';

// Get cart items
$cart_items = getCartItems();
$cart_total = getCartTotal();

// Redirect if cart is empty
if (count($cart_items) == 0) {
    header('Location: ' . SITE_URL . '/cart.php');
    exit();
}

// Calculate totals
$subtotal = $cart_total;
$shipping = $subtotal > FREE_SHIPPING_MIN ? 0 : SHIPPING_COST;
$tax = $subtotal * TAX_RATE;
$total = $subtotal + $shipping + $tax;

$error = '';
$success = '';

// Get user data
try {
    $stmt = db()->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
} catch (Exception $e) {
    $user = [];
}

// Remove PHP form handling - will use AJAX
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-primary-800 to-primary-600 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-white">Checkout</h1>
        <p class="text-primary-200 mt-2">Complete your order</p>
    </div>
</section>

<section class="py-8">
    <div class="container mx-auto px-4">
        <?php if ($error): ?>
        <div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
        </div>
        <?php endif; ?>
        
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2">
                <form id="checkoutForm" method="POST" class="space-y-6">
                    <!-- Shipping Address -->
                    <div class="bg-white rounded-2xl shadow-sm border p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-primary-600"></i> Shipping Address
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Address *</label>
                                <input type="text" name="shipping_address" value="<?php echo h($user['address'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                            </div>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">City *</label>
                                    <input type="text" name="shipping_city" value="<?php echo h($user['city'] ?? ''); ?>"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">State *</label>
                                    <input type="text" name="shipping_state" value="<?php echo h($user['state'] ?? ''); ?>"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                            </div>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">ZIP Code *</label>
                                    <input type="text" name="shipping_zip" value="<?php echo h($user['zip'] ?? ''); ?>"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Country *</label>
                                    <input type="text" name="shipping_country" value="<?php echo h($user['country'] ?? 'United States'); ?>"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="bg-white rounded-2xl shadow-sm border p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-credit-card text-primary-600"></i> Payment Method
                        </h2>
                        <div class="space-y-3">
                            <label class="flex items-center gap-3 p-4 border-2 border-primary-500 rounded-xl cursor-pointer bg-primary-50">
                                <input type="radio" name="payment_method" value="cod" checked class="w-4 h-4 text-primary-600">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Cash on Delivery</p>
                                    <p class="text-xs text-gray-500">Pay when you receive your order</p>
                                </div>
                                <i class="fas fa-money-bill-wave text-2xl text-green-600"></i>
                            </label>
                            <label class="flex items-center gap-3 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition">
                                <input type="radio" name="payment_method" value="card" class="w-4 h-4 text-primary-600">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Credit/Debit Card</p>
                                    <p class="text-xs text-gray-500">Pay securely with your card</p>
                                </div>
                                <i class="fas fa-credit-card text-2xl text-blue-600"></i>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Order Notes -->
                    <div class="bg-white rounded-2xl shadow-sm border p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-sticky-note text-primary-600"></i> Order Notes (Optional)
                        </h2>
                        <textarea name="notes" rows="3" placeholder="Any special instructions for your order..."
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none"></textarea>
                    </div>
                    
                    <button type="button" id="placeOrderBtn" class="w-full bg-primary-600 text-white py-4 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg shadow-primary-600/20 text-lg">
                        <i class="fas fa-lock mr-2"></i> Place Order - <?php echo formatPrice($total); ?>
                    </button>
                </form>
                
                <div id="checkoutResult"></div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>
                    
                    <!-- Cart Items -->
                    <div class="space-y-3 mb-4 max-h-96 overflow-y-auto">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="flex gap-3 pb-3 border-b">
                            <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                <?php if ($item['image']): ?>
                                <img src="<?php echo getImageUrl($item['image']); ?>" alt="" class="w-full h-full object-cover">
                                <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-box text-gray-400"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 line-clamp-2"><?php echo h($item['name']); ?></p>
                                <p class="text-xs text-gray-500">Qty: <?php echo $item['quantity']; ?></p>
                                <p class="text-sm font-bold text-gray-900"><?php echo formatPrice($item['price'] * $item['quantity']); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Totals -->
                    <div class="space-y-2 text-sm border-t pt-4">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-medium"><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Shipping</span>
                            <span class="font-medium"><?php echo $shipping > 0 ? formatPrice($shipping) : '<span class="text-green-600 font-semibold">Free</span>'; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tax (<?php echo TAX_RATE * 100; ?>%)</span>
                            <span class="font-medium"><?php echo formatPrice($tax); ?></span>
                        </div>
                        <div class="border-t pt-2 flex justify-between">
                            <span class="font-bold text-gray-900">Total</span>
                            <span class="font-bold text-xl text-primary-600"><?php echo formatPrice($total); ?></span>
                        </div>
                    </div>
                    
                    <a href="cart.php" class="block w-full text-center py-2 text-primary-600 hover:text-primary-700 font-medium mt-4 text-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Payment method selection
$('input[name="payment_method"]').on('change', function() {
    $('input[name="payment_method"]').closest('label').removeClass('border-primary-500 bg-primary-50').addClass('border-gray-200');
    $(this).closest('label').removeClass('border-gray-200').addClass('border-primary-500 bg-primary-50');
});

// Place order via AJAX
$('#placeOrderBtn').on('click', function() {
    var btn = $(this);
    var form = $('#checkoutForm'); // Get the checkout form by ID
    
    btn.prop('disabled', true).html('<span class="spinner inline-block"></span> Processing...');
    
    var formData = new FormData(form.get(0));
    
    $.ajax({
        url: SITE_URL + '/api/place_order.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                window.location.href = SITE_URL + '/order-confirmation.php?order_id=' + res.order_id;
            } else {
                $('#checkoutResult').html(
                    '<div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">' +
                        '<i class="fas fa-exclamation-circle"></i> ' + res.message +
                    '</div>'
                );
                btn.prop('disabled', false).html('<i class="fas fa-lock mr-2"></i> Place Order - <?php echo formatPrice($total); ?>');
            }
        },
        error: function(xhr, status, error) {
            $('#checkoutResult').html(
                '<div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">' +
                    '<i class="fas fa-exclamation-circle"></i> Something went wrong: ' + error +
                '</div>'
            );
            btn.prop('disabled', false).html('<i class="fas fa-lock mr-2"></i> Place Order - <?php echo formatPrice($total); ?>');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
</parameter>
</write_to_file>