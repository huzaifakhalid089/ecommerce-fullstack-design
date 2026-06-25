<?php
// admin/products.php - Fixed category handling
session_start();
ob_start(); // Start output buffering
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check admin access
if (!isLoggedIn()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit();
}
if (!isAdmin()) {
    header('Location: ' . SITE_URL . '/index.php');
    exit();
}

$page_title = 'Manage Products';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// Handle Add/Edit form submission BEFORE including header
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_product'])) {
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $category_id = isset($_POST['category_id']) && !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $category_text = trim($_POST['category_text'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $featured = isset($_POST['featured']) ? 1 : 0;
    $slug = slugify($name);
    $image_url = trim($_POST['image_url'] ?? '');
    
    // Determine category name
    $category_name = '';
    if ($category_id) {
        try {
            $stmt = db()->prepare("SELECT name FROM categories WHERE id = ?");
            $stmt->execute([$category_id]);
            $cat = $stmt->fetch();
            if ($cat) {
                $category_name = $cat['name'];
            }
        } catch (Exception $e) {
            // Ignore
        }
    } elseif (!empty($category_text)) {
        $category_name = $category_text;
    }
    
    // Handle image upload
    $image = null;
    
    if (!empty($image_url) && filter_var($image_url, FILTER_VALIDATE_URL)) {
        $image = $image_url;
    } 
    elseif (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploaded_image = uploadImage($_FILES['image'], 'products');
        if ($uploaded_image) {
            $image = $uploaded_image;
        } else {
            $image = $_POST['existing_image'] ?? null;
        }
    } 
    elseif (isset($_POST['existing_image']) && !empty($_POST['existing_image'])) {
        $image = $_POST['existing_image'];
    }
    
    if (!$image) {
        $image = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop';
    }
    
    try {
        if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
            $id = (int)$_POST['product_id'];
            
            $stmt = db()->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            
            if (!$existing) {
                setError('Product not found.');
            } else {
                $stmt = db()->prepare("UPDATE products SET name=?, slug=?, price=?, image=?, description=?, category_id=?, category=?, stock=?, featured=? WHERE id=?");
                $result = $stmt->execute([$name, $slug, $price, $image, $description, $category_id, $category_name, $stock, $featured, $id]);
                
                if ($result) {
                    setSuccess('Product updated successfully!');
                } else {
                    setError('Failed to update product.');
                }
            }
            
            header('Location: ' . SITE_URL . '/admin/products.php?action=edit&id=' . $id);
            exit();
            
        } else {
            $stmt = db()->prepare("INSERT INTO products (name, slug, price, image, description, category_id, category, stock, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $result = $stmt->execute([$name, $slug, $price, $image, $description, $category_id, $category_name, $stock, $featured]);
            
            if ($result) {
                setSuccess('Product added successfully!');
                header('Location: ' . SITE_URL . '/admin/products.php');
                exit();
            } else {
                setError('Failed to add product.');
            }
        }
    } catch (Exception $e) {
        setError('Error: ' . $e->getMessage());
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = db()->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$id])) {
            setSuccess('Product deleted successfully!');
        } else {
            setError('Failed to delete product.');
        }
    } catch (Exception $e) {
        setError('Error: ' . $e->getMessage());
    }
    header('Location: ' . SITE_URL . '/admin/products.php');
    exit();
}

// Get edit product
$edit_product = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        $stmt = db()->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $edit_product = $stmt->fetch();
        if (!$edit_product) {
            setError('Product not found.');
            header('Location: ' . SITE_URL . '/admin/products.php');
            exit();
        }
    } catch (Exception $e) {
        setError('Error loading product.');
        header('Location: ' . SITE_URL . '/admin/products.php');
        exit();
    }
}

// Get all products
$all_products = [];
try {
    $all_products = db()->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
} catch (Exception $e) {
    setError('Error loading products.');
}
$total_products = count($all_products);

// Get all categories for dropdown
$all_categories = [];
try {
    $all_categories = db()->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY name")->fetchAll();
} catch (Exception $e) {
    // Ignore
}

// Include header AFTER processing
include '../includes/header.php';
ob_end_flush();
?>

<div class="bg-gradient-to-r from-primary-800 to-primary-600 py-8">
    <div class="container mx-auto px-4 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white"><?php echo $action === 'add' || $action === 'edit' ? 'Product Form' : 'Manage Products'; ?></h1>
        </div>
        <a href="index.php" class="bg-white text-primary-900 px-4 py-2 rounded-lg hover:bg-gray-100 transition font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Dashboard
        </a>
    </div>
</div>

<section class="py-8">
    <div class="container mx-auto px-4">
        <?php echo displaySuccess(); ?>
        <?php echo displayError(); ?>

        <?php if ($action === 'add' || $action === 'edit'): ?>
        <div class="bg-white rounded-2xl shadow-sm border p-6 max-w-2xl">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($edit_product): ?>
                <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
                <input type="hidden" name="existing_image" value="<?php echo h($edit_product['image']); ?>">
                <?php endif; ?>
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                        <input type="text" name="name" required value="<?php echo $edit_product ? h($edit_product['name']) : ''; ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price ($) *</label>
                        <input type="number" step="0.01" name="price" required value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock *</label>
                        <input type="number" name="stock" required value="<?php echo $edit_product ? $edit_product['stock'] : '0'; ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                            <option value="">-- Select Category --</option>
                            <?php foreach ($all_categories as $c): ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo ($edit_product && $edit_product['category_id'] == $c['id']) ? 'selected' : ''; ?>>
                                <?php echo h($c['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-gray-400 mt-1">Select from existing categories or type a new one below</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Or Enter New Category</label>
                        <input type="text" name="category_text" value="<?php echo $edit_product ? h($edit_product['category']) : ''; ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none"
                               placeholder="e.g., Clothing, Shoes, etc.">
                        <p class="text-xs text-gray-400 mt-1">If you select a category above, this will be ignored</p>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="featured" value="1" <?php echo ($edit_product && $edit_product['featured']) ? 'checked' : ''; ?>
                                   class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <span class="text-sm text-gray-700">Featured Product</span>
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Image</label>
                        <?php if ($edit_product && $edit_product['image']): ?>
                        <div class="mb-3">
                            <img src="<?php echo getImageUrl($edit_product['image']); ?>" alt="<?php echo h($edit_product['name']); ?>" 
                                 class="w-32 h-32 object-cover rounded-xl border" 
                                 onerror="this.src='https://via.placeholder.com/128?text=No+Image'">
                            <p class="text-xs text-gray-500 mt-1">Current image</p>
                        </div>
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/*" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                        <p class="text-xs text-gray-500 mt-1">Upload image (max 5MB). Supported: JPG, PNG, GIF, WebP</p>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Or Enter Image URL</label>
                        <input type="url" name="image_url" value="" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none"
                               placeholder="https://example.com/image.jpg">
                        <p class="text-xs text-gray-500 mt-1">Use this if you want to use an external image URL instead of uploading</p>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none"><?php echo $edit_product ? h($edit_product['description']) : ''; ?></textarea>
                    </div>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="submit" name="save_product" class="bg-primary-600 text-white px-6 py-3 rounded-xl hover:bg-primary-700 transition font-medium">
                        <i class="fas fa-save mr-2"></i><?php echo $edit_product ? 'Update Product' : 'Add Product'; ?>
                    </button>
                    <a href="products.php" class="border border-gray-300 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-50 transition">Cancel</a>
                </div>
            </form>
        </div>
        <?php else: ?>
        <div class="flex justify-between items-center mb-6">
            <p class="text-gray-600">Total: <?php echo $total_products; ?> products</p>
            <a href="products.php?action=add" class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 transition font-medium inline-flex items-center gap-2">
                <i class="fas fa-plus"></i>Add New Product
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">ID</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Image</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Name</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Category</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Price</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Stock</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Featured</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if (count($all_products) > 0): ?>
                        <?php foreach ($all_products as $p): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 text-sm">#<?php echo $p['id']; ?></td>
                            <td class="p-4">
                                <div class="w-12 h-12 bg-gray-200 rounded-xl overflow-hidden flex items-center justify-center">
                                    <?php if ($p['image']): ?>
                                    <img src="<?php echo getImageUrl($p['image']); ?>" alt="" class="w-full h-full object-cover"
                                         onerror="this.parentElement.innerHTML='<i class=\'fas fa-box text-gray-400 text-2xl\'></i>'">
                                    <?php else: ?>
                                    <i class="fas fa-box text-gray-400 text-2xl"></i>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="p-4 text-sm font-medium"><?php echo h($p['name']); ?></td>
                            <td class="p-4 text-sm">
                                <?php if ($p['category_id']): ?>
                                <span class="bg-primary-50 text-primary-700 px-2 py-1 rounded-full text-xs"><?php echo h($p['category']); ?></span>
                                <?php else: ?>
                                <span class="text-gray-400 text-xs"><?php echo h($p['category'] ?: 'Uncategorized'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-sm"><?php echo formatPrice($p['price']); ?></td>
                            <td class="p-4 text-sm">
                                <span class="<?php echo $p['stock'] < 10 ? 'text-red-600 font-medium' : 'text-green-600'; ?>"><?php echo $p['stock']; ?></span>
                            </td>
                            <td class="p-4 text-sm"><?php echo $p['featured'] ? '<i class="fas fa-star text-yellow-400"></i>' : '-'; ?></td>
                            <td class="p-4 text-sm">
                                <a href="products.php?action=edit&id=<?php echo $p['id']; ?>" class="text-primary-600 hover:underline mr-3">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="products.php?delete=<?php echo $p['id']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete <?php echo h($p['name']); ?>?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="8" class="p-8 text-center text-gray-500">No products found. <a href="products.php?action=add" class="text-primary-600 hover:underline">Add your first product</a></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
</parameter>
</write_to_file>