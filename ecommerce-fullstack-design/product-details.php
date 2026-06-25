<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($product_id);

if (!$product) {
    header('Location: ' . SITE_URL . '/shop.php');
    exit();
}

$page_title = $product['name'];
include 'includes/header.php';

$related = getRelatedProducts($product['category'], $product['id'], 4);
$reviews = getProductReviews($product['id']);
$rating_info = getProductRating($product['id']);
$discount = $product['compare_price'] ? round((1 - $product['price'] / $product['compare_price']) * 100) : 0;
?>

<!-- Breadcrumb -->
<div class="bg-white border-b">
    <div class="container mx-auto px-4 py-3">
        <div class="flex items-center gap-2 text-sm text-gray-500 flex-wrap">
            <a href="<?php echo SITE_URL; ?>/index.php" class="hover:text-primary-600 transition">Home</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="<?php echo SITE_URL; ?>/shop.php" class="hover:text-primary-600 transition">Shop</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo urlencode($product['category']); ?>" class="hover:text-primary-600 transition"><?php echo h($product['category']); ?></a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-gray-900 font-medium truncate"><?php echo h($product['name']); ?></span>
        </div>
    </div>
</div>

<!-- Product Details -->
<section class="py-8 md:py-12">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-8 lg:gap-12">
            <!-- Product Images -->
            <div data-aos="fade-right">
                <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
                    <div class="h-80 md:h-96 lg:h-[500px] product-img-placeholder relative">
                        <?php if ($product['image']): ?>
                        <img src="<?php echo getImageUrl($product['image']); ?>" alt="<?php echo h($product['name']); ?>" 
                             class="w-full h-full object-cover" id="mainImage"
                             onerror="this.parentElement.innerHTML='<div class=\'w-full h-full bg-gray-100 flex items-center justify-center\'><i class=\'fas fa-box text-gray-400 text-5xl\'></i></div>'">
                        <?php else: ?>
                        <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                            <i class="fas fa-box text-gray-400 text-5xl"></i>
                        </div>
                        <?php endif; ?>
                        <?php if ($discount > 0): ?>
                        <span class="badge-sale">-<?php echo $discount; ?>%</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div data-aos="fade-left">
                <div class="flex items-center gap-2 mb-3">
                    <span class="bg-primary-50 text-primary-600 text-xs px-3 py-1 rounded-full font-medium"><?php echo h($product['category']); ?></span>
                    <?php if ($product['stock'] > 0): ?>
                    <span class="bg-green-50 text-green-600 text-xs px-3 py-1 rounded-full font-medium flex items-center gap-1">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> In Stock
                    </span>
                    <?php else: ?>
                    <span class="bg-red-50 text-red-600 text-xs px-3 py-1 rounded-full font-medium">Out of Stock</span>
                    <?php endif; ?>
                </div>
                
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-900 mb-4"><?php echo h($product['name']); ?></h1>
                
                <!-- Rating -->
                <div class="flex items-center gap-2 mb-4">
                    <div class="flex text-yellow-400 text-sm">
                        <?php echo starsHtml($product['rating']); ?>
                    </div>
                    <span class="text-sm text-gray-500">(<?php echo $rating_info['count'] ?? $product['review_count']; ?> reviews)</span>
                </div>

                <!-- Price -->
                <div class="mb-6">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl md:text-4xl font-bold text-gray-900"><?php echo formatPrice($product['price']); ?></span>
                        <?php if ($product['compare_price']): ?>
                        <span class="text-xl text-gray-400 line-through"><?php echo formatPrice($product['compare_price']); ?></span>
                        <span class="bg-red-100 text-red-600 text-sm px-3 py-1 rounded-full font-bold">Save <?php echo formatPrice($product['compare_price'] - $product['price']); ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">+ Free shipping on orders over $50</p>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Description</h3>
                    <p class="text-gray-600 leading-relaxed"><?php echo nl2br(h($product['description'])); ?></p>
                </div>

                <?php if ($product['stock'] > 0): ?>
                <!-- Quantity & Add to Cart -->
                <div class="flex flex-wrap items-center gap-4 mb-6">
                    <div class="flex items-center border border-gray-200 rounded-xl">
                        <button class="qty-decrease px-4 py-3 text-gray-600 hover:bg-gray-50 transition rounded-l-xl" data-target="productQty">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" id="productQty" value="1" min="1" max="<?php echo $product['stock']; ?>" 
                               class="w-16 text-center border-x py-3 outline-none text-sm font-medium" readonly>
                        <button class="qty-increase px-4 py-3 text-gray-600 hover:bg-gray-50 transition rounded-r-xl" data-target="productQty">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <button class="add-to-cart-btn flex-1 bg-primary-600 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg shadow-primary-600/20 inline-flex items-center justify-center gap-2"
                            data-product-id="<?php echo $product['id']; ?>" data-quantity="1">
                        <i class="fas fa-shopping-bag"></i> Add to Cart
                    </button>
                    <button class="w-14 h-14 border border-gray-200 rounded-xl flex items-center justify-center hover:bg-red-50 hover:border-red-200 transition-all wishlist-toggle" data-product-id="<?php echo $product['id']; ?>">
                        <i class="far fa-heart text-lg text-gray-600"></i>
                    </button>
                </div>
                <?php endif; ?>

                <!-- Product Meta -->
                <div class="border-t pt-6 space-y-3 text-sm">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-tag text-primary-600 w-5"></i>
                        <span>Category: <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo urlencode($product['category']); ?>" class="text-primary-600 hover:underline font-medium"><?php echo h($product['category']); ?></a></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-box text-primary-600 w-5"></i>
                        <span>SKU: <strong><?php echo h($product['sku'] ?? 'N/A'); ?></strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-shield-alt text-primary-600 w-5"></i>
                        <span>Secure transaction - 100% safe checkout</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-truck text-primary-600 w-5"></i>
                        <span>Estimated delivery: 3-5 business days</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews -->
<section class="py-12 bg-white" data-aos="fade-up">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Customer Reviews (<?php echo $rating_info['count'] ?? 0; ?>)</h2>
            
            <?php if (count($reviews) > 0): ?>
            <div class="space-y-6 mb-10">
                <?php foreach ($reviews as $review): ?>
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                                <span class="font-bold text-primary-600"><?php echo strtoupper(substr($review['full_name'], 0, 1)); ?></span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900"><?php echo h($review['full_name']); ?></p>
                                <p class="text-xs text-gray-500"><?php echo timeAgo($review['created_at']); ?></p>
                            </div>
                        </div>
                        <div class="flex text-yellow-400 text-xs"><?php echo starsHtml($review['rating']); ?></div>
                    </div>
                    <p class="text-gray-600"><?php echo h($review['comment']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-8 bg-gray-50 rounded-2xl mb-10">
                <i class="far fa-comment-dots text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">No reviews yet. Be the first to review this product!</p>
            </div>
            <?php endif; ?>

            <!-- Review Form -->
            <?php if (isLoggedIn()): ?>
            <?php
            // Check if user already reviewed
            $stmt = db()->prepare("SELECT id FROM reviews WHERE product_id = ? AND user_id = ?");
            $stmt->execute([$product['id'], $_SESSION['user_id']]);
            $already_reviewed = $stmt->fetch();
            ?>
            <?php if (!$already_reviewed): ?>
            <div class="bg-white rounded-2xl border p-6">
                <h3 class="font-bold text-gray-900 mb-4">Write a Review</h3>
                <div id="reviewResult"></div>
                <form id="reviewForm">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Rating *</label>
                        <div class="star-rating flex gap-1 text-2xl" data-rating="0">
                            <span class="star cursor-pointer text-gray-300 hover:text-yellow-400 transition" data-value="1">★</span>
                            <span class="star cursor-pointer text-gray-300 hover:text-yellow-400 transition" data-value="2">★</span>
                            <span class="star cursor-pointer text-gray-300 hover:text-yellow-400 transition" data-value="3">★</span>
                            <span class="star cursor-pointer text-gray-300 hover:text-yellow-400 transition" data-value="4">★</span>
                            <span class="star cursor-pointer text-gray-300 hover:text-yellow-400 transition" data-value="5">★</span>
                            <input type="hidden" name="rating" id="reviewRating" value="0">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Review *</label>
                        <textarea name="comment" id="reviewComment" rows="3" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none"
                                  placeholder="Share your thoughts about this product..."></textarea>
                    </div>
                    <button type="submit" id="submitReviewBtn" class="bg-primary-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-primary-700 transition">
                        <i class="fas fa-paper-plane mr-2"></i> Submit Review
                    </button>
                </form>
            </div>
            <?php else: ?>
            <div class="bg-green-50 text-green-700 px-4 py-3 rounded-xl text-sm">
                <i class="fas fa-check-circle mr-1"></i> You have already reviewed this product. Thank you!
            </div>
            <?php endif; ?>
            <?php else: ?>
            <div class="bg-gray-50 rounded-2xl p-6 text-center">
                <p class="text-gray-500 mb-3">Please <a href="<?php echo SITE_URL; ?>/login.php" class="text-primary-600 hover:underline font-semibold">log in</a> to write a review.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Star rating interaction
    $('.star-rating .star').hover(function() {
        var val = $(this).data('value');
        $(this).closest('.star-rating').find('.star').each(function() {
            if ($(this).data('value') <= val) {
                $(this).addClass('text-yellow-400').removeClass('text-gray-300');
            } else {
                $(this).removeClass('text-yellow-400').addClass('text-gray-300');
            }
        });
    }, function() {
        var rating = parseInt($('#reviewRating').val());
        $(this).closest('.star-rating').find('.star').each(function() {
            if ($(this).data('value') <= rating) {
                $(this).addClass('text-yellow-400').removeClass('text-gray-300');
            } else {
                $(this).removeClass('text-yellow-400').addClass('text-gray-300');
            }
        });
    });
    
    $('.star-rating .star').click(function() {
        var val = $(this).data('value');
        $('#reviewRating').val(val);
        $(this).closest('.star-rating').find('.star').each(function() {
            if ($(this).data('value') <= val) {
                $(this).addClass('text-yellow-400').removeClass('text-gray-300');
            } else {
                $(this).removeClass('text-yellow-400').addClass('text-gray-300');
            }
        });
    });
    
    // Submit review
    $('#reviewForm').submit(function(e) {
        e.preventDefault();
        
        var rating = $('#reviewRating').val();
        var comment = $('#reviewComment').val();
        
        if (rating == 0) {
            showToast('error', 'Please select a rating.');
            return;
        }
        if (!comment.trim()) {
            showToast('error', 'Please write a review.');
            return;
        }
        
        var btn = $('#submitReviewBtn');
        btn.prop('disabled', true).html('<span class="spinner inline-block"></span> Submitting...');
        
        $.ajax({
            url: SITE_URL + '/api/submit_review.php',
            type: 'POST',
            data: {
                product_id: <?php echo $product['id']; ?>,
                rating: rating,
                comment: comment
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    $('#reviewResult').html(
                        '<div class="bg-green-50 text-green-600 px-4 py-3 rounded-xl mb-4 text-sm flex items-center gap-2">' +
                            '<i class="fas fa-check-circle"></i> ' + res.message +
                        '</div>'
                    );
                    $('#reviewForm')[0].reset();
                    $('.star-rating .star').removeClass('text-yellow-400').addClass('text-gray-300');
                    $('#reviewRating').val(0);
                } else {
                    if (res.redirect) {
                        window.location.href = res.redirect;
                    } else {
                        showToast('error', res.message);
                    }
                }
                btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-2"></i> Submit Review');
            },
            error: function() {
                showToast('error', 'Something went wrong.');
                btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-2"></i> Submit Review');
            }
        });
    });
});
</script>

<!-- Related Products -->
<section class="py-12" data-aos="fade-up">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Related Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($related as $rel): ?>
            <div class="product-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group">
                <div class="relative overflow-hidden">
                    <a href="<?php echo SITE_URL; ?>/product-details.php?id=<?php echo $rel['id']; ?>">
                        <div class="h-48 md:h-56 product-img-placeholder">
                            <?php if ($rel['image']): ?>
                            <img src="<?php echo getImageUrl($rel['image']); ?>" alt="<?php echo h($rel['name']); ?>" 
                                 class="product-image w-full h-full object-cover" loading="lazy"
                                 onerror="this.parentElement.innerHTML='<i class=\'fas fa-box text-4xl text-gray-400\'></i>'">
                            <?php else: ?>
                            <i class="fas fa-box text-4xl text-gray-400"></i>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 hover:text-primary-600 transition">
                        <a href="<?php echo SITE_URL; ?>/product-details.php?id=<?php echo $rel['id']; ?>"><?php echo h($rel['name']); ?></a>
                    </h3>
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-lg font-bold text-gray-900"><?php echo formatPrice($rel['price']); ?></span>
                        <button class="add-to-cart-btn bg-primary-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-primary-700 transition"
                                data-product-id="<?php echo $rel['id']; ?>">
                            <i class="fas fa-shopping-bag"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>