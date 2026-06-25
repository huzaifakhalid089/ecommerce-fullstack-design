<?php
// admin/categories.php - Manage Categories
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

$page_title = 'Manage Categories';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';
$message_type = '';

// Handle Add/Edit form submission BEFORE including header
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_category'])) {
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = uploadImage($_FILES['image'], 'categories');
    }
    
    try {
        if (isset($_POST['category_id']) && !empty($_POST['category_id'])) {
            $id = (int)$_POST['category_id'];
            
            $stmt = db()->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            
            if (!$existing) {
                setError('Category not found.');
            } else {
                $sql = "UPDATE categories SET name=?, slug=?, description=?, is_active=?";
                $params = [$name, $slug, $description, $is_active];
                
                if ($image) {
                    $sql .= ", image=?";
                    $params[] = $image;
                    if ($existing['image'] && file_exists(UPLOAD_DIR . 'categories/' . $existing['image'])) {
                        unlink(UPLOAD_DIR . 'categories/' . $existing['image']);
                    }
                }
                
                $sql .= " WHERE id=?";
                $params[] = $id;
                
                $stmt = db()->prepare($sql);
                $result = $stmt->execute($params);
                
                if ($result) {
                    setSuccess('Category updated successfully!');
                } else {
                    setError('Failed to update category.');
                }
            }
        } else {
            $stmt = db()->prepare("INSERT INTO categories (name, slug, description, image, is_active) VALUES (?, ?, ?, ?, ?)");
            $result = $stmt->execute([$name, $slug, $description, $image, $is_active]);
            
            if ($result) {
                setSuccess('Category added successfully!');
            } else {
                setError('Failed to add category.');
            }
        }
    } catch (Exception $e) {
        setError('Error: ' . $e->getMessage());
    }
    
    header('Location: ' . SITE_URL . '/admin/categories.php');
    exit();
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = db()->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
        $stmt->execute([$id]);
        $product_count = $stmt->fetch()['count'];
        
        if ($product_count > 0) {
            setError('Cannot delete category. It has ' . $product_count . ' products assigned to it.');
        } else {
            $stmt = db()->prepare("SELECT image FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            $category = $stmt->fetch();
            
            $stmt = db()->prepare("DELETE FROM categories WHERE id = ?");
            if ($stmt->execute([$id])) {
                if ($category['image'] && file_exists(UPLOAD_DIR . 'categories/' . $category['image'])) {
                    unlink(UPLOAD_DIR . 'categories/' . $category['image']);
                }
                setSuccess('Category deleted successfully!');
            } else {
                setError('Failed to delete category.');
            }
        }
    } catch (Exception $e) {
        setError('Error: ' . $e->getMessage());
    }
    header('Location: ' . SITE_URL . '/admin/categories.php');
    exit();
}

// Get edit category
$edit_category = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        $stmt = db()->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $edit_category = $stmt->fetch();
        if (!$edit_category) {
            setError('Category not found.');
            header('Location: ' . SITE_URL . '/admin/categories.php');
            exit();
        }
    } catch (Exception $e) {
        setError('Error loading category.');
        header('Location: ' . SITE_URL . '/admin/categories.php');
        exit();
    }
}

// Get all categories
$all_categories = [];
try {
    $all_categories = db()->query("SELECT * FROM categories ORDER BY created_at DESC")->fetchAll();
} catch (Exception $e) {
    setError('Error loading categories.');
}

// Include header AFTER processing
include '../includes/header.php';
ob_end_flush();
?>

<div class="bg-gradient-to-r from-primary-800 to-primary-600 py-8">
    <div class="container mx-auto px-4 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white"><?php echo $action === 'add' || $action === 'edit' ? 'Category Form' : 'Manage Categories'; ?></h1>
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
                <?php if ($edit_category): ?>
                <input type="hidden" name="category_id" value="<?php echo $edit_category['id']; ?>">
                <?php endif; ?>
                
                <div class="grid gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category Name *</label>
                        <input type="text" name="name" required value="<?php echo $edit_category ? h($edit_category['name']) : ''; ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none"
                               oninput="generateSlug(this.value)">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug (URL-friendly name)</label>
                        <input type="text" name="slug" id="slug" value="<?php echo $edit_category ? h($edit_category['slug']) : ''; ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none"><?php echo $edit_category ? h($edit_category['description']) : ''; ?></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category Image</label>
                        <?php if ($edit_category && $edit_category['image']): ?>
                        <div class="mb-3">
                            <img src="<?php echo UPLOAD_URL . 'categories/' . h($edit_category['image']); ?>" 
                                 alt="<?php echo h($edit_category['name']); ?>" 
                                 class="w-32 h-32 object-cover rounded-xl border">
                            <p class="text-xs text-gray-500 mt-1">Current image</p>
                        </div>
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/*" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                        <p class="text-xs text-gray-500 mt-1">Max size: 5MB. Allowed: JPG, PNG, GIF, WebP</p>
                    </div>
                    
                    <div class="flex items-center">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" <?php echo ($edit_category && $edit_category['is_active']) ? 'checked' : 'checked'; ?>
                                   class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <span class="text-sm text-gray-700">Active</span>
                        </label>
                    </div>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="submit" name="save_category" class="bg-primary-600 text-white px-6 py-3 rounded-xl hover:bg-primary-700 transition font-medium">
                        <i class="fas fa-save mr-2"></i><?php echo $edit_category ? 'Update Category' : 'Add Category'; ?>
                    </button>
                    <a href="categories.php" class="border border-gray-300 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-50 transition">Cancel</a>
                </div>
            </form>
        </div>
        <?php else: ?>
        <div class="flex justify-between items-center mb-6">
            <p class="text-gray-600">Total: <?php echo count($all_categories); ?> categories</p>
            <a href="categories.php?action=add" class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 transition font-medium inline-flex items-center gap-2">
                <i class="fas fa-plus"></i>Add New Category
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Image</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Name</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Slug</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Status</th>
                            <th class="text-left p-4 text-sm font-medium text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if (count($all_categories) > 0): ?>
                        <?php foreach ($all_categories as $cat): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4">
                                <?php if ($cat['image']): ?>
                                <div class="w-12 h-12 bg-gray-200 rounded-xl overflow-hidden">
                                    <img src="<?php echo UPLOAD_URL . 'categories/' . h($cat['image']); ?>" alt="" class="w-full h-full object-cover">
                                </div>
                                <?php else: ?>
                                <div class="w-12 h-12 bg-gray-200 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-folder text-gray-400"></i>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-sm font-medium"><?php echo h($cat['name']); ?></td>
                            <td class="p-4 text-sm text-gray-500"><?php echo h($cat['slug']); ?></td>
                            <td class="p-4 text-sm">
                                <?php if ($cat['is_active']): ?>
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Active</span>
                                <?php else: ?>
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-sm">
                                <a href="categories.php?action=edit&id=<?php echo $cat['id']; ?>" class="text-primary-600 hover:underline mr-3">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete <?php echo h($cat['name']); ?>?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">No categories found. <a href="categories.php?action=add" class="text-primary-600 hover:underline">Add your first category</a></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
function generateSlug(name) {
    const slug = name.toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    document.getElementById('slug').value = slug;
}
</script>

<?php include '../includes/footer.php'; ?>
</parameter>
</write_to_file>