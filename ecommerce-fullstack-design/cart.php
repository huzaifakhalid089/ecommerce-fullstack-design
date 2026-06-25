<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = 'Shopping Cart';
$page_scripts = ['cart.js'];
include 'includes/header.php';

$cart_items = getCartItems();
$cart_total = getCartTotal();
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-primary-800 to-primary-600 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-white">Shopping Cart</h1>
        <p class="text-primary-200 mt-2"><?php echo count($cart_items); ?> item(s) in your cart</p>
    </div>
</section>

<section class="py-8">
    <div class="container mx-auto px-4">
        <?php if (count($cart_items) > 0): ?>
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                <?php foreach ($cart_items as $item): ?>
                <div class="cart-item bg-white rounded-2xl shadow-sm border p-4 md:p-6 flex flex-col sm:flex-row gap-4 md:gap-6">
                    <div class="w-full sm:w-24 h-24 rounded-xl overflow-hidden flex-shrink-0 bg-gray-100 flex items-center justify-center">
                        <?php if ($item['image']): ?>
                        <img src="<?php echo getImageUrl($item['image']); ?>" alt="<?php echo h($item['name']); ?>" 
                             class="w-full h-full object-cover"
                             onerror="this.parentElement.innerHTML='<div class=\'w-full h-full bg-gray-100 flex items-center justify-center\'><i class=\'fas fa-box text-gray-400 text-2xl\'></i></div>'">
                        <?php else: ?>
                        <i class="fas fa-box text-gray-400 text-2xl"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start gap-4">
                            <div>
                                <a href="<?php echo SITE_URL; ?>/product-details.php?id=<?php echo $item['id']; ?>" class="font-semibold text-gray-900 hover:text-primary-600 transition line-clamp-2">
                                    <?php echo h($item['name']); ?>
                                </a>
                                <p class="text-sm text-gray-500 mt-1">Unit Price: <span class="font-medium text-gray-700"><?php echo formatPrice($item['price']); ?></span></p>
                                <?php if ($item['compare_price']): ?>
                                <p class="text-xs text-gray-400 line-through"><?php echo formatPrice($item['compare_price']); ?></p>
                                <?php endif; ?>
                            </div>
                            <button class="remove-from-cart text-gray-400 hover:text-red-600 transition p-2" data-cart-id="<?php echo $item['cart_id']; ?>" title="Remove">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="flex items-center justify-between mt-4">
                            <div class="qty-controls flex items-center border border-gray-200 rounded-xl">
                                <button class="qty-update px-3 py-2 text-gray-600 hover:bg-gray-50 transition rounded-l-xl" data-cart-id="<?php echo $item['cart_id']; ?>" data-action="decrease">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <input type="text" class="qty-value w-12 text-center border-x py-2 text-sm font-medium outline-none" value="<?php echo $item['quantity']; ?>" readonly>
                                <button class="qty-update px-3 py-2 text-gray-600 hover:bg-gray-50 transition rounded-r-xl" data-cart-id="<?php echo $item['cart_id']; ?>" data-action="increase">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                            <span class="item-total font-bold text-lg text-gray-900"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">Order Summary</h3>
                    
                    <?php 
                    $subtotal = $cart_total;
                    $shipping = $subtotal > FREE_SHIPPING_MIN ? 0 : SHIPPING_COST;
                    $tax = $subtotal * TAX_RATE;
                    $total = $subtotal + $shipping + $tax;
                    ?>
                    
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal</span>
                            <span id="cartSubtotal" class="font-medium"><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Shipping</span>
                            <span id="shippingCost" class="font-medium"><?php echo $shipping > 0 ? formatPrice($shipping) : '<span class="text-green-600 font-semibold">Free</span>'; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tax (<?php echo TAX_RATE * 100; ?>%)</span>
                            <span id="taxAmount" class="font-medium"><?php echo formatPrice($tax); ?></span>
                        </div>
                        <?php if ($subtotal < FREE_SHIPPING_MIN): ?>
                        <div class="bg-yellow-50 text-yellow-700 text-xs px-3 py-2 rounded-lg">
                            <i class="fas fa-info-circle mr-1"></i> Add <?php echo formatPrice(FREE_SHIPPING_MIN - $subtotal); ?> more for free shipping!
                        </div>
                        <?php endif; ?>
                        <div class="border-t pt-3 flex justify-between">
                            <span class="font-bold text-gray-900">Total</span>
                            <span id="cartTotal" class="font-bold text-2xl text-primary-600"><?php echo formatPrice($total); ?></span>
                        </div>
                    </div>

                    <a href="<?php echo SITE_URL; ?>/checkout.php" class="block w-full bg-primary-600 text-white text-center py-3.5 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg shadow-primary-600/20 mt-6">
                        Proceed to Checkout <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="<?php echo SITE_URL; ?>/shop.php" class="block w-full text-center py-3 text-primary-600 hover:text-primary-700 font-medium mt-2">
                        <i class="fas fa-arrow-left mr-1"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
        <?php else: ?>
        <!-- Empty Cart -->
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border">
            <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-shopping-bag text-4xl text-gray-400"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-600 mb-2">Your cart is empty</h2>
            <p class="text-gray-500 mb-8">Looks like you haven't added anything yet. Start exploring our products!</p>
            <a href="<?php echo SITE_URL; ?>/shop.php" class="inline-flex items-center gap-2 bg-primary-600 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg">
                <i class="fas fa-store"></i> Start Shopping
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>