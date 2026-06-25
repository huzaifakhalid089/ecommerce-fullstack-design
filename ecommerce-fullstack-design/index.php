<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
$page_title = 'Home';
$page_scripts = [];
include 'includes/header.php';

$featured_products = getFeaturedProducts(8);
$categories = getCategoriesWithCount();
$new_products = getNewProducts(4);
?>

<!-- ====== HERO SECTION ====== -->
<section class="hero-gradient text-white relative overflow-hidden">
    <div class="container mx-auto px-4 py-16 md:py-24 lg:py-32 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-right">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full text-sm mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    New Collection 2026
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold mb-6 leading-tight">
                    Elevate Your<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-orange-400">Style Game</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-lg leading-relaxed">
                    Discover premium fashion, accessories, and electronics. Quality products curated just for you.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="<?php echo SITE_URL; ?>/shop.php" class="bg-white text-gray-900 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition-all shadow-2xl hover:shadow-white/20 inline-flex items-center gap-2 group">
                        Shop Now
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                    </a>
                    <a href="#featured" class="border-2 border-white/30 px-8 py-4 rounded-xl font-semibold hover:bg-white/10 transition-all inline-flex items-center gap-2">
                        <i class="fas fa-play-circle"></i>
                        Explore More
                    </a>
                </div>
                <!-- Trusted by -->
                <div class="flex items-center gap-4 mt-10 pt-8 border-t border-white/10">
                    <div class="flex -space-x-2">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-400 to-pink-400 border-2 border-white/20"></div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-cyan-400 border-2 border-white/20"></div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-green-400 to-teal-400 border-2 border-white/20"></div>
                    </div>
                    <span class="text-sm text-gray-400"><strong class="text-white">10K+</strong> Happy Customers</span>
                </div>
            </div>
            <div class="hidden lg:block" data-aos="fade-left" data-aos-delay="200">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600&h=700&fit=crop" 
                         alt="Hero" class="rounded-2xl shadow-2xl object-cover w-full h-[500px]">
                    <div class="absolute -bottom-6 -left-6 bg-white text-gray-900 rounded-2xl shadow-2xl p-5">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-check text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-lg">Free Shipping</p>
                                <p class="text-sm text-gray-500">On orders over $50</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ====== FEATURES BAR ====== -->
<section class="bg-white border-b" data-aos="fade-up">
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center p-4">
                <div class="w-14 h-14 bg-primary-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-truck-fast text-2xl text-primary-600"></i>
                </div>
                <h4 class="font-semibold text-gray-900">Free Shipping</h4>
                <p class="text-sm text-gray-500">On orders over $50</p>
            </div>
            <div class="text-center p-4">
                <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-rotate-left text-2xl text-green-600"></i>
                </div>
                <h4 class="font-semibold text-gray-900">Easy Returns</h4>
                <p class="text-sm text-gray-500">30-day return policy</p>
            </div>
            <div class="text-center p-4">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-lock text-2xl text-blue-600"></i>
                </div>
                <h4 class="font-semibold text-gray-900">Secure Payment</h4>
                <p class="text-sm text-gray-500">100% secure checkout</p>
            </div>
            <div class="text-center p-4">
                <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-headset text-2xl text-purple-600"></i>
                </div>
                <h4 class="font-semibold text-gray-900">24/7 Support</h4>
                <p class="text-sm text-gray-500">Dedicated customer care</p>
            </div>
        </div>
    </div>
</section>

<!-- ====== CATEGORIES ====== -->
<section class="py-16 bg-gray-50" data-aos="fade-up">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Categories</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Shop by Category</h2>
            <p class="text-gray-500 mt-2">Find exactly what you're looking for</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <?php foreach ($categories as $cat): ?>
            <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo urlencode($cat['category']); ?>" 
               class="category-card relative bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:border-primary-200 group">
                <div class="h-40 md:h-48 product-img-placeholder">
                    <?php
                    $icons = [
                        'Clothing' => 'fa-tshirt', 'Shoes' => 'fa-shoe-prints', 
                        'Accessories' => 'fa-clock', 'Electronics' => 'fa-laptop'
                    ];
                    ?>
                    <i class="fas <?php echo $icons[$cat['category']] ?? 'fa-tag'; ?> text-5xl text-gray-300 group-hover:text-primary-400 group-hover:scale-110 transition-all duration-300"></i>
                </div>
                <div class="p-4 md:p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-gray-900 group-hover:text-primary-600 transition text-lg"><?php echo h($cat['category']); ?></h3>
                        <span class="bg-primary-50 text-primary-600 text-sm px-3 py-1 rounded-full font-medium"><?php echo $cat['count']; ?> items</span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== FEATURED PRODUCTS ====== -->
<section id="featured" class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10" data-aos="fade-up">
            <div>
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Featured</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Featured Products</h2>
            </div>
            <a href="<?php echo SITE_URL; ?>/shop.php" class="mt-4 md:mt-0 bg-primary-50 text-primary-600 px-6 py-3 rounded-xl font-semibold hover:bg-primary-100 transition-all inline-flex items-center gap-2 group">
                View All
                <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($featured_products as $product): ?>
            <div class="product-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group" data-aos="fade-up">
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
                    <?php if ($product['featured']): ?>
                    <span class="badge-featured">Featured</span>
                    <?php endif; ?>
                    <div class="product-actions absolute bottom-3 left-3 right-3 flex gap-2">
                        <button class="add-to-cart-btn flex-1 bg-white text-gray-900 py-2.5 rounded-xl font-medium hover:bg-primary-600 hover:text-white transition-all shadow-lg text-sm"
                                data-product-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-shopping-bag mr-1.5"></i>Add to Cart
                        </button>
                        <button class="w-11 h-11 bg-white rounded-xl flex items-center justify-center hover:bg-red-50 transition-all shadow-lg wishlist-toggle" data-product-id="<?php echo $product['id']; ?>">
                            <i class="far fa-heart text-gray-600"></i>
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
                    <div class="flex items-center justify-between mt-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xl font-bold text-gray-900"><?php echo formatPrice($product['price']); ?></span>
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
    </div>
</section>

<!-- ====== BANNER ====== -->
<section class="py-16" data-aos="fade-up">
    <div class="container mx-auto px-4">
        <div class="bg-gradient-to-r from-primary-700 via-primary-600 to-primary-500 rounded-3xl p-8 md:p-12 lg:p-16 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-white rounded-full translate-y-1/2 -translate-x-1/2"></div>
            </div>
            <div class="relative z-10 grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Summer Sale!</h2>
                    <p class="text-primary-100 text-lg mb-6">Get up to <strong class="text-yellow-300">40% off</strong> on selected items. Limited time offer!</p>
                    <a href="<?php echo SITE_URL; ?>/shop.php" class="inline-flex items-center gap-2 bg-white text-primary-700 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition-all shadow-xl">
                        Shop Sale <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="hidden md:block text-right">
                    <span class="text-8xl font-black text-white/20">40%</span>
                    <p class="text-white/60 text-lg -mt-4">OFF</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ====== NEW ARRIVALS ====== -->
<section class="py-16 bg-white" data-aos="fade-up">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">New</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">New Arrivals</h2>
            <p class="text-gray-500 mt-2">Check out our latest products</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($new_products as $product): ?>
            <div class="product-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group">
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
                    <span class="badge-new">New</span>
                    <div class="product-actions absolute bottom-3 left-3 right-3">
                        <button class="add-to-cart-btn w-full bg-white text-gray-900 py-2.5 rounded-xl font-medium hover:bg-primary-600 hover:text-white transition-all shadow-lg text-sm"
                                data-product-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-shopping-bag mr-1.5"></i>Add to Cart
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-xs text-primary-600 font-medium mb-1"><?php echo h($product['category']); ?></p>
                    <a href="<?php echo SITE_URL; ?>/product-details.php?id=<?php echo $product['id']; ?>">
                        <h3 class="font-semibold text-gray-900 hover:text-primary-600 transition"><?php echo h($product['name']); ?></h3>
                    </a>
                    <div class="flex items-center justify-between mt-3">
                        <span class="text-xl font-bold text-gray-900"><?php echo formatPrice($product['price']); ?></span>
                        <span class="text-xs text-green-600">In Stock</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== STATS ====== -->
<section class="py-16 bg-gray-50" data-aos="fade-up">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <p class="text-4xl font-bold text-primary-600">18+</p>
                <p class="text-gray-500 mt-1">Products</p>
            </div>
            <div>
                <p class="text-4xl font-bold text-primary-600">10K+</p>
                <p class="text-gray-500 mt-1">Happy Customers</p>
            </div>
            <div>
                <p class="text-4xl font-bold text-primary-600">500+</p>
                <p class="text-gray-500 mt-1">Orders Delivered</p>
            </div>
            <div>
                <p class="text-4xl font-bold text-primary-600">4.8</p>
                <p class="text-gray-500 mt-1">Average Rating</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>