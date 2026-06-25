<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'wishlist.php';
    header('Location: ' . SITE_URL . '/login.php');
    exit();
}

$page_title = 'My Wishlist';
include 'includes/header.php';

$wishlist_items = getWishlist();
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-primary-800 to-primary-600 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-white">My Wishlist</h1>
        <p class="text-primary-200 mt-2"><?php echo count($wishlist_items); ?> item(s) saved</p>
    </div>
</section>

<section class="py-8">
    <div class="container mx-auto px-4">
        <?php if (count($wishlist_items) > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($wishlist_items as $product): ?>
            <div class="product-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group wishlist-item" data-product-id="<?php echo $product['id']; ?>">
                <div class="relative overflow-hidden">
                    <a href="<?php echo SITE_URL; ?>/product-details.php?id=<?php echo $product['id']; ?>">
                        <div class="h-56 md:h-64 product-img-placeholder">
                            <?php if ($product['image']): ?>
                            <img src="<?php echo getImageUrl($product['image']); ?>" alt="<?php echo h($product['name']); ?>" 
                                 class="product-image w-full h-full object-cover" loading="lazy"
                                 onerror="this.parentElement.innerHTML='<i class=\'fas fa-box text-4xl text-gray-400\'></i>'">
                            <?php else: ?>
                            <i class="fas fa-box text-4xl text-gray-400"></i>
                            <?php endif; ?>
                        </div>
                    </a>
                    <?php if ($product['compare_price'] && $product['compare_price'] > $product['price']): ?>
                    <span class="badge-sale">-<?php echo round((1 - $product['price'] / $product['compare_price']) * 100); ?>%</span>
                    <?php endif; ?>
                    <button class="absolute top-3 right-3 w-10 h-10 bg-white rounded-xl flex items-center justify-center hover:bg-red-50 transition-all shadow-lg wishlist-toggle text-red-500" data-product-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-heart"></i>
                    </button>
                    <div class="product-actions absolute bottom-3 left-3 right-3">
                        <button class="add-to-cart-btn w-full bg-white text-gray-900 py-2.5 rounded-xl font-medium hover:bg-primary-600 hover:text-white transition-all shadow-lg text-sm"
                                data-product-id="<?php echo $product['id']; ?>" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                            <i class="fas fa-shopping-bag mr-1.5"></i><?php echo $product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock'; ?>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-xs text-primary-600 font-medium mb-1"><?php echo h($product['category']); ?></p>
                    <a href="<?php echo SITE_URL; ?>/product-details.php?id=<?php echo $product['id']; ?>">
                        <h3 class="font-semibold text-gray-900 hover:text-primary-600 transition line-clamp-2"><?php echo h($product['name']); ?></h3>
                    </a>
                    <div class="flex items-center gap-1 mt-1 text-yellow-400 text-xs">
                        <?php echo starsHtml($product['rating']); ?>
                        <span class="text-gray-400 ml-1">(<?php echo $product['review_count']; ?>)</span>
                    </div>
                    <div class="flex items-center justify-between mt-3 pt-3 border-t">
                        <div class="flex items-center gap-2">
                            <span class="text-lg font-bold text-gray-900"><?php echo formatPrice($product['price']); ?></span>
                            <?php if ($product['compare_price']): ?>
                            <span class="price-old"><?php echo formatPrice($product['compare_price']); ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="text-xs <?php echo $product['stock'] > 0 ? 'text-green-600' : 'text-red-600'; ?>">
                            <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <!-- Empty Wishlist -->
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border">
            <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="far fa-heart text-4xl text-gray-400"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-600 mb-2">Your wishlist is empty</h2>
            <p class="text-gray-500 mb-8">Start adding items you love to your wishlist!</p>
            <a href="<?php echo SITE_URL; ?>/shop.php" class="inline-flex items-center gap-2 bg-primary-600 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg">
                <i class="fas fa-store"></i> Browse Products
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>