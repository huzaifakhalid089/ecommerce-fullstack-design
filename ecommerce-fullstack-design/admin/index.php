<?php
// admin/index.php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check admin access
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

if (!isAdmin()) {
    header('Location: ' . SITE_URL . '/index.php');
    exit();
}

$page_title = 'Admin Dashboard';
include '../includes/header.php';

$stats = getSiteStats();
?>

<!-- Admin Header -->
<div class="bg-gradient-to-r from-primary-800 to-primary-600 py-8">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-white">Admin Dashboard</h1>
                <p class="text-primary-200 mt-1">Welcome back, <?php echo h($_SESSION['user_name']); ?></p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="contacts.php" class="bg-white/10 text-white px-4 py-2 rounded-lg hover:bg-white/20 transition font-medium text-sm inline-flex items-center gap-2">
                    <i class="fas fa-envelope"></i> Contacts
                    <?php if (isset($stats['pending_contacts']) && $stats['pending_contacts'] > 0): ?>
                    <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full"><?php echo $stats['pending_contacts']; ?></span>
                    <?php endif; ?>
                </a>
                <a href="orders.php" class="bg-white/10 text-white px-4 py-2 rounded-lg hover:bg-white/20 transition font-medium text-sm inline-flex items-center gap-2">
                    <i class="fas fa-shopping-cart"></i> Orders
                    <?php if (isset($stats['pending_orders']) && $stats['pending_orders'] > 0): ?>
                    <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full"><?php echo $stats['pending_orders']; ?></span>
                    <?php endif; ?>
                </a>
                <a href="../index.php" class="bg-white text-primary-900 px-4 py-2 rounded-lg hover:bg-gray-100 transition font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Store
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<section class="py-6">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap gap-3 mb-8">
            <a href="products.php" class="bg-primary-600 text-white px-5 py-2.5 rounded-xl hover:bg-primary-700 transition font-medium">
                <i class="fas fa-box mr-2"></i>Manage Products
            </a>
            <a href="products.php?action=add" class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Product
            </a>
            <a href="categories.php" class="bg-yellow-600 text-white px-5 py-2.5 rounded-xl hover:bg-yellow-700 transition font-medium">
                <i class="fas fa-folder mr-2"></i>Categories
            </a>
            <a href="orders.php" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl hover:bg-indigo-700 transition font-medium">
                <i class="fas fa-shopping-cart mr-2"></i>Orders
            </a>
            <a href="contacts.php" class="bg-purple-600 text-white px-5 py-2.5 rounded-xl hover:bg-purple-700 transition font-medium">
                <i class="fas fa-envelope mr-2"></i>Contacts
            </a>
            <a href="reviews.php" class="bg-orange-600 text-white px-5 py-2.5 rounded-xl hover:bg-orange-700 transition font-medium">
                <i class="fas fa-star mr-2"></i>Reviews
            </a>
            <a href="../index.php" class="bg-white text-gray-700 border px-5 py-2.5 rounded-xl hover:bg-gray-50 transition font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Store
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex items-center gap-3">
                    <div class="bg-primary-100 p-3 rounded-lg">
                        <i class="fas fa-box text-primary-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Products</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['products'] ?? 0; ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['users'] ?? 0; ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex items-center gap-3">
                    <div class="bg-green-100 p-3 rounded-lg">
                        <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Orders</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['orders'] ?? 0; ?></p>
                        <?php if (isset($stats['pending_orders']) && $stats['pending_orders'] > 0): ?>
                        <p class="text-xs text-orange-500"><?php echo $stats['pending_orders']; ?> pending</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex items-center gap-3">
                    <div class="bg-yellow-100 p-3 rounded-lg">
                        <i class="fas fa-dollar-sign text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Revenue</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo isset($stats['revenue']) ? formatPrice($stats['revenue']) : '$0.00'; ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex items-center gap-3">
                    <div class="bg-red-100 p-3 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Low Stock</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['low_stock'] ?? 0; ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="flex items-center gap-3">
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <i class="fas fa-envelope text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Contact Messages</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $stats['pending_contacts'] ?? 0; ?></p>
                        <?php if (isset($stats['pending_contacts']) && $stats['pending_contacts'] > 0): ?>
                        <p class="text-xs text-orange-500">pending replies</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Products -->
        <div class="bg-white rounded-xl shadow-sm border">
            <div class="p-6 border-b flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-900">Recent Products</h2>
                <a href="products.php" class="text-primary-600 hover:underline text-sm">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">ID</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Name</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Category</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Price</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Stock</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php 
                        try {
                            $recent_products = db()->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5");
                            while ($product = $recent_products->fetch()): 
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 text-sm">#<?php echo $product['id']; ?></td>
                            <td class="p-4 text-sm font-medium"><?php echo h($product['name']); ?></td>
                            <td class="p-4 text-sm"><?php echo h($product['category']); ?></td>
                            <td class="p-4 text-sm"><?php echo formatPrice($product['price']); ?></td>
                            <td class="p-4 text-sm">
                                <span class="<?php echo $product['stock'] < 10 ? 'text-red-600 font-medium' : 'text-green-600'; ?>">
                                    <?php echo $product['stock']; ?>
                                </span>
                            </td>
                            <td class="p-4 text-sm">
                                <a href="products.php?action=edit&id=<?php echo $product['id']; ?>" class="text-primary-600 hover:underline mr-3">Edit</a>
                                <a href="products.php?delete=<?php echo $product['id']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete this product?')">Delete</a>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        } catch (Exception $e) {
                            echo '<tr><td colspan="6" class="p-4 text-center text-gray-500">No products found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script src="../assets/js/admin.js"></script>
<?php include '../includes/footer.php'; ?>