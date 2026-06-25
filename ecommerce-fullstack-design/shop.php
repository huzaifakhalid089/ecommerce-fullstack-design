<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
$page_title = 'Shop';
include 'includes/header.php';

$category = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 0;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$products = getProducts($category, $search, $page, PRODUCTS_PER_PAGE, $min_price, $max_price);
$total_products = getProductsCount($category, $search, $min_price, $max_price);
$total_pages = ceil($total_products / PRODUCTS_PER_PAGE);
$categories = getCategoriesWithCount();
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-primary-800 to-primary-600 py-12 md:py-16">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-white">Our Products</h1>
                <p class="text-primary-200 mt-2">
                    <?php if ($search): ?>
                        Showing results for "<strong><?php echo h($search); ?></strong>"
                    <?php elseif ($category): ?>
                        Browse our <strong><?php echo h($category); ?></strong> collection
                    <?php else: ?>
                        Discover our complete collection
                    <?php endif; ?>
                </p>
            </div>
            <div class="flex items-center gap-2 text-sm text-primary-200">
                <a href="<?php echo SITE_URL; ?>/index.php" class="hover:text-white transition">Home</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-white">Shop</span>
            </div>
        </div>
    </div>
</section>

<!-- Filters & Products -->
<section class="py-8">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <div class="lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-sm border p-6 sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-filter text-primary-600"></i> Filters
                    </h3>
                    
                    <!-- Categories -->
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-700 mb-3 text-sm">Categories</h4>
                        <ul class="space-y-1">
                            <li>
                                <a href="<?php echo SITE_URL; ?>/shop.php<?php echo $search ? '?search=' . urlencode($search) : ''; ?>" 
                                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm <?php echo empty($category) ? 'bg-primary-50 text-primary-600 font-medium' : 'text-gray-600 hover:bg-gray-50'; ?>">
                                    <span>All Products</span>
                                    <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full"><?php echo $total_products; ?></span>
                                </a>
                            </li>
                            <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo urlencode($cat['category']); ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm <?php echo $category === $cat['category'] ? 'bg-primary-50 text-primary-600 font-medium' : 'text-gray-600 hover:bg-gray-50'; ?>">
                                    <span><?php echo h($cat['category']); ?></span>
                                    <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full"><?php echo $cat['count']; ?></span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <!-- Price Range -->
                    <div class="pt-6 border-t">
                        <h4 class="font-semibold text-gray-700 mb-3 text-sm">Price Range</h4>
                        <form action="<?php echo SITE_URL; ?>/shop.php" method="GET" class="space-y-3">
                            <?php if ($category): ?>
                            <input type="hidden" name="category" value="<?php echo h($category); ?>">
                            <?php endif; ?>
                            <?php if ($search): ?>
                            <input type="hidden" name="search" value="<?php echo h($search); ?>">
                            <?php endif; ?>
                            <div>
                                <label class="text-xs text-gray-500">Min Price</label>
                                <input type="number" name="min_price" min="0" step="1" value="<?php echo $min_price > 0 ? $min_price : ''; ?>" placeholder="$0"
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Max Price</label>
                                <input type="number" name="max_price" min="0" step="1" value="<?php echo $max_price > 0 ? $max_price : ''; ?>" placeholder="$500"
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm outline-none focus:ring-2 focus:ring-primary-500">
                            </div>
                            <button type="submit" class="w-full bg-primary-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition">
                                <i class="fas fa-search-dollar mr-1"></i> Apply Price
                            </button>
                        </form>
                        <div class="flex justify-between text-xs text-gray-500 mt-2">
                            <span>$0</span>
                            <span>$500+</span>
                        </div>
                    </div>

                    <!-- Clear Filters -->
                    <?php if ($category || $search || $min_price > 0 || $max_price > 0): ?>
                    <a href="<?php echo SITE_URL; ?>/shop.php" class="mt-6 w-full bg-gray-100 text-gray-700 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-200 transition inline-flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Products Area -->
            <div class="flex-1 min-w-0">
                <!-- Toolbar -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6 bg-white rounded-2xl shadow-sm border p-4">
                    <p class="text-gray-600 text-sm">
                        Showing <span class="font-semibold text-gray-900"><?php echo count($products); ?></span> of 
                        <span class="font-semibold text-gray-900"><?php echo $total_products; ?></span> products
                    </p>
                    <div class="flex items-center gap-3">
                        <select id="categoryFilter" class="px-4 py-2 border border-gray-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo h($cat['category']); ?>" <?php echo $category === $cat['category'] ? 'selected' : ''; ?>><?php echo h($cat['category']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <?php if (count($products) > 0): ?>
                <!-- Products Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    <?php foreach ($products as $product): ?>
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
                            <?php if ($product['compare_price'] && $product['compare_price'] > $product['price']): ?>
                            <span class="badge-sale">-<?php echo round((1 - $product['price'] / $product['compare_price']) * 100); ?>%</span>
                            <?php endif; ?>
                            <div class="product-actions absolute bottom-3 left-3 right-3 flex gap-2">
                                <button class="add-to-cart-btn flex-1 bg-white text-gray-900 py-2.5 rounded-xl font-medium hover:bg-primary-600 hover:text-white transition-all shadow-lg text-sm"
                                        data-product-id="<?php echo $product['id']; ?>" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                                    <i class="fas fa-shopping-bag mr-1.5"></i><?php echo $product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock'; ?>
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
                            <p class="text-sm text-gray-500 mt-1 line-clamp-2"><?php echo h(truncate($product['description'], 80)); ?></p>
                            <div class="flex items-center gap-1 mt-2 text-yellow-400 text-xs">
                                <?php echo starsHtml($product['rating']); ?>
                                <span class="text-gray-400 ml-1">(<?php echo $product['review_count']; ?>)</span>
                            </div>
                            <div class="flex items-center justify-between mt-3 pt-3 border-t">
                                <div class="flex items-center gap-2">
                                    <span class="text-xl font-bold text-gray-900"><?php echo formatPrice($product['price']); ?></span>
                                    <?php if ($product['compare_price']): ?>
                                    <span class="price-old"><?php echo formatPrice($product['compare_price']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-xs <?php echo $product['stock'] > 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?php echo $product['stock'] > 0 ? 'In Stock' : 'Sold Out'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="flex justify-center mt-10">
                    <div class="flex items-center gap-2">
                        <?php if ($page > 1): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" 
                           class="w-10 h-10 flex items-center justify-center border rounded-xl hover:bg-gray-50 transition">
                            <i class="fas fa-chevron-left text-sm"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                           class="w-10 h-10 flex items-center justify-center rounded-xl text-sm font-medium transition
                                  <?php echo $i === $page ? 'bg-primary-600 text-white' : 'border hover:bg-gray-50 text-gray-700'; ?>">
                            <?php echo $i; ?>
                        </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" 
                           class="w-10 h-10 flex items-center justify-center border rounded-xl hover:bg-gray-50 transition">
                            <i class="fas fa-chevron-right text-sm"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-16 bg-white rounded-2xl shadow-sm border">
                    <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-search text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-600 mb-2">No products found</h3>
                    <p class="text-gray-500 mb-6">Try adjusting your search or filter criteria.</p>
                    <a href="<?php echo SITE_URL; ?>/shop.php" class="inline-flex items-center gap-2 bg-primary-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-primary-700 transition">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>