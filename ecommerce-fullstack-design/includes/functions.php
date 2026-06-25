<?php
// ============================================
// Professional Helper Functions
// ============================================

// Get PDO connection
function db() {
    return Database::getInstance()->getConnection();
}

// ============================================
// IMAGE UPLOAD FUNCTIONS (FIXED)
// ============================================

function uploadImage($file, $folder = 'products') {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        setError('File size exceeds maximum limit of 5MB.');
        return null;
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, ALLOWED_IMAGE_TYPES)) {
        setError('Invalid file type. Allowed: JPG, PNG, GIF, WebP');
        return null;
    }
    
    // Create unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $upload_path = UPLOAD_DIR . $folder . '/';
    
    // Ensure directory exists
    if (!file_exists($upload_path)) {
        mkdir($upload_path, 0755, true);
    }
    
    $destination = $upload_path . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Return the URL path for database storage
        return UPLOAD_URL . $folder . '/' . $filename;
    } else {
        setError('Failed to upload image. Please try again.');
        return null;
    }
}

function getImageUrl($image_path, $default = null) {
    if (empty($image_path)) {
        return $default ?: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop';
    }
    // If it's already a full URL, return it
    if (filter_var($image_path, FILTER_VALIDATE_URL)) {
        return $image_path;
    }
    // If it's a relative path from uploads
    if (strpos($image_path, 'uploads/') === 0) {
        return SITE_URL . '/' . $image_path;
    }
    // If it's just a filename in products folder
    return UPLOAD_URL . 'products/' . $image_path;
}

function deleteImage($filename, $folder = 'products') {
    if ($filename && file_exists(UPLOAD_DIR . $folder . '/' . $filename)) {
        unlink(UPLOAD_DIR . $folder . '/' . $filename);
    }
}

// ============================================
// PRODUCT FUNCTIONS
// ============================================

function getProduct($id) {
    try {
        $stmt = db()->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (Exception $e) {
        return null;
    }
}

function getProductBySlug($slug) {
    $stmt = db()->prepare("SELECT * FROM products WHERE slug = ? AND status = 'active'");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getProducts($category = '', $search = '', $page = 1, $perPage = PRODUCTS_PER_PAGE, $min_price = 0, $max_price = 0) {
    $sql = "SELECT * FROM products WHERE status = 'active'";
    $params = [];
    
    if (!empty($category)) {
        // Check if category is a name or ID
        $sql .= " AND (category = ? OR category_id IN (SELECT id FROM categories WHERE name = ?))";
        $params[] = $category;
        $params[] = $category;
    }
    
    if (!empty($search)) {
        $sql .= " AND (name LIKE ? OR description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    if ($min_price > 0) {
        $sql .= " AND price >= ?";
        $params[] = $min_price;
    }
    
    if ($max_price > 0) {
        $sql .= " AND price <= ?";
        $params[] = $max_price;
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    // Pagination
    $offset = ($page - 1) * $perPage;
    $sql .= " LIMIT $perPage OFFSET $offset";
    
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProductsCount($category = '', $search = '', $min_price = 0, $max_price = 0) {
    $sql = "SELECT COUNT(*) as count FROM products WHERE status = 'active'";
    $params = [];
    
    if (!empty($category)) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    if (!empty($search)) {
        $sql .= " AND (name LIKE ? OR description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    if ($min_price > 0) {
        $sql .= " AND price >= ?";
        $params[] = $min_price;
    }
    
    if ($max_price > 0) {
        $sql .= " AND price <= ?";
        $params[] = $max_price;
    }
    
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch()['count'];
}

function getCategories() {
    $stmt = db()->query("SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY category");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getAllCategories() {
    try {
        $stmt = db()->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

function getCategoryById($id) {
    try {
        $stmt = db()->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (Exception $e) {
        return null;
    }
}

function searchProducts($query) {
    $stmt = db()->prepare("SELECT * FROM products WHERE status = 'active' AND (name LIKE ? OR description LIKE ? OR category LIKE ?) ORDER BY 
        CASE WHEN name LIKE ? THEN 0 ELSE 1 END, created_at DESC LIMIT 20");
    $like = "%$query%";
    $stmt->execute([$like, $like, $like, $like]);
    return $stmt->fetchAll();
}

// ============================================
// CART FUNCTIONS
// ============================================

function getCartIdentifier() {
    return isLoggedIn() ? 'user_' . $_SESSION['user_id'] : 'session_' . $_SESSION['session_id'];
}

function addToCart($product_id, $quantity = 1) {
    $product_id = (int)$product_id;
    $quantity = max(1, (int)$quantity);
    
    // Check stock
    $product = getProduct($product_id);
    if (!$product || $product['stock'] < $quantity) return false;
    
    if (isLoggedIn()) {
        $stmt = db()->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['user_id'], $product_id]);
    } else {
        $stmt = db()->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['session_id'], $product_id]);
    }
    
    $existing = $stmt->fetch();
    
    if ($existing) {
        $newQty = min($existing['quantity'] + $quantity, $product['stock']);
        $stmt = db()->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->execute([$newQty, $existing['id']]);
    } else {
        if (isLoggedIn()) {
            $stmt = db()->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $product_id, $quantity]);
        } else {
            $stmt = db()->prepare("INSERT INTO cart (session_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['session_id'], $product_id, $quantity]);
        }
    }
    return true;
}

function getCartItems() {
    if (isLoggedIn()) {
        $stmt = db()->prepare("
            SELECT c.id as cart_id, c.quantity, p.id, p.name, p.price, p.compare_price, p.image, p.stock, p.slug
            FROM cart c JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = ? AND p.status = 'active'
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
    } else {
        $stmt = db()->prepare("
            SELECT c.id as cart_id, c.quantity, p.id, p.name, p.price, p.compare_price, p.image, p.stock, p.slug
            FROM cart c JOIN products p ON c.product_id = p.id 
            WHERE c.session_id = ? AND p.status = 'active'
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$_SESSION['session_id']]);
    }
    return $stmt->fetchAll();
}

function getCartTotal() {
    $items = getCartItems();
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function updateCartQuantity($cart_id, $quantity) {
    $quantity = max(1, (int)$quantity);
    
    // Get product stock
    if (isLoggedIn()) {
        $stmt = db()->prepare("SELECT p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.user_id = ?");
        $stmt->execute([$cart_id, $_SESSION['user_id']]);
    } else {
        $stmt = db()->prepare("SELECT p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.session_id = ?");
        $stmt->execute([$cart_id, $_SESSION['session_id']]);
    }
    $result = $stmt->fetch();
    if (!$result) return false;
    
    $quantity = min($quantity, $result['stock']);
    
    if (isLoggedIn()) {
        $stmt = db()->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$quantity, $cart_id, $_SESSION['user_id']]);
    } else {
        $stmt = db()->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND session_id = ?");
        $stmt->execute([$quantity, $cart_id, $_SESSION['session_id']]);
    }
    return true;
}

function removeFromCart($cart_id) {
    if (isLoggedIn()) {
        $stmt = db()->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cart_id, $_SESSION['user_id']]);
    } else {
        $stmt = db()->prepare("DELETE FROM cart WHERE id = ? AND session_id = ?");
        $stmt->execute([$cart_id, $_SESSION['session_id']]);
    }
}

function clearCart() {
    if (isLoggedIn()) {
        db()->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$_SESSION['user_id']]);
    } else {
        db()->prepare("DELETE FROM cart WHERE session_id = ?")->execute([$_SESSION['session_id']]);
    }
}

function getCartCount() {
    if (isLoggedIn()) {
        try {
            $stmt = db()->prepare("SELECT COALESCE(SUM(quantity), 0) as count FROM cart WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            return (int)$stmt->fetch()['count'];
        } catch (Exception $e) {
            return 0;
        }
    }
    return 0;
}

function mergeGuestCart() {
    if (isLoggedIn() && isset($_SESSION['session_id'])) {
        try {
            $stmt = db()->prepare("SELECT * FROM cart WHERE session_id = ?");
            $stmt->execute([$_SESSION['session_id']]);
            $guestItems = $stmt->fetchAll();
            
            foreach ($guestItems as $item) {
                $stmt = db()->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
                $stmt->execute([$_SESSION['user_id'], $item['product_id']]);
                $existing = $stmt->fetch();
                
                if ($existing) {
                    $product = getProduct($item['product_id']);
                    $newQty = min($existing['quantity'] + $item['quantity'], $product['stock'] ?? 100);
                    db()->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
                } else {
                    db()->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)")
                        ->execute([$_SESSION['user_id'], $item['product_id'], $item['quantity']]);
                }
            }
            db()->prepare("DELETE FROM cart WHERE session_id = ?")->execute([$_SESSION['session_id']]);
        } catch (Exception $e) {
            // Ignore errors
        }
    }
}

// ============================================
// WISHLIST FUNCTIONS
// ============================================

function getWishlist() {
    if (!isLoggedIn()) return [];
    $stmt = db()->prepare("SELECT p.*, w.id as wishlist_id FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ? AND p.status = 'active' ORDER BY w.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetchAll();
}

function getWishlistIds() {
    if (!isLoggedIn()) return [];
    $stmt = db()->prepare("SELECT product_id FROM wishlist WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return array_column($stmt->fetchAll(), 'product_id');
}

function isInWishlist($product_id) {
    if (!isLoggedIn()) return false;
    $stmt = db()->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $product_id]);
    return $stmt->fetch() ? true : false;
}

function toggleWishlist($product_id) {
    if (!isLoggedIn()) return false;
    if (isInWishlist($product_id)) {
        db()->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$_SESSION['user_id'], $product_id]);
        return 'removed';
    } else {
        db()->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$_SESSION['user_id'], $product_id]);
        return 'added';
    }
}

function getWishlistCount() {
    if (!isLoggedIn()) return 0;
    try {
        $stmt = db()->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return (int)$stmt->fetch()['count'];
    } catch (Exception $e) {
        return 0;
    }
}

// ============================================
// REVIEW FUNCTIONS
// ============================================

function getProductReviews($product_id) {
    $stmt = db()->prepare("
        SELECT r.*, u.full_name, u.avatar 
        FROM reviews r JOIN users u ON r.user_id = u.id 
        WHERE r.product_id = ? AND r.status = 'approved' 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}

function getProductRating($product_id) {
    $stmt = db()->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE product_id = ? AND status = 'approved'");
    $stmt->execute([$product_id]);
    return $stmt->fetch();
}

// ============================================
// ORDER FUNCTIONS
// ============================================

function createOrderNumber() {
    return 'ORD-' . strtoupper(bin2hex(random_bytes(4))) . '-' . date('Ymd');
}

function getUserOrders() {
    if (!isLoggedIn()) return [];
    $stmt = db()->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetchAll();
}

function getOrderDetails($order_id) {
    $stmt = db()->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
    if (!$order) return null;
    
    $stmt = db()->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $order['items'] = $stmt->fetchAll();
    
    return $order;
}

// ============================================
// NOTIFICATION FUNCTIONS
// ============================================

function createNotification($user_id, $type, $title, $message, $link = null, $admin_id = null) {
    $stmt = db()->prepare("INSERT INTO notifications (user_id, admin_id, type, title, message, link) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$user_id, $admin_id, $type, $title, $message, $link]);
}

function getUserNotifications($limit = 10) {
    if (!isLoggedIn()) return [];
    $stmt = db()->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
    $stmt->bindValue(1, $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function markNotificationRead($notification_id) {
    if (!isLoggedIn()) return false;
    $stmt = db()->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
    return $stmt->execute([$notification_id, $_SESSION['user_id']]);
}

function markAllNotificationsRead() {
    if (!isLoggedIn()) return false;
    $stmt = db()->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    return $stmt->execute([$_SESSION['user_id']]);
}

function getUnreadNotificationCount() {
    if (!isLoggedIn()) return 0;
    try {
        $stmt = db()->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$_SESSION['user_id']]);
        return (int)$stmt->fetch()['count'];
    } catch (Exception $e) {
        return 0;
    }
}

// ============================================
// CONTACT FUNCTIONS
// ============================================

function getContacts($status = '') {
    $sql = "SELECT c.*, u.full_name as user_name FROM contacts c LEFT JOIN users u ON c.user_id = u.id";
    $params = [];
    if (!empty($status)) {
        $sql .= " WHERE c.status = ?";
        $params[] = $status;
    }
    $sql .= " ORDER BY c.created_at DESC";
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getContactReplies($contact_id) {
    try {
        $stmt = db()->prepare("SELECT cr.*, u.full_name as admin_name FROM contact_replies cr JOIN users u ON cr.admin_id = u.id WHERE cr.contact_id = ? ORDER BY cr.created_at ASC");
        $stmt->execute([$contact_id]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

// ============================================
// ADMIN FUNCTIONS
// ============================================

function getAllOrders() {
    $stmt = db()->prepare("
        SELECT o.*, u.full_name as user_name, u.email as user_email 
        FROM orders o JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getPendingOrderCount() {
    try {
        $stmt = db()->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'");
        $stmt->execute();
        return (int)$stmt->fetch()['count'];
    } catch (Exception $e) {
        return 0;
    }
}

function getPendingContactCount() {
    try {
        $stmt = db()->prepare("SELECT COUNT(*) as count FROM contacts WHERE status = 'pending'");
        $stmt->execute();
        return (int)$stmt->fetch()['count'];
    } catch (Exception $e) {
        return 0;
    }
}

// ============================================
// SESSION MANAGEMENT
// ============================================

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = basename($_SERVER['PHP_SELF']) . (isset($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
        header('Location: ' . SITE_URL . '/login.php');
        exit();
    }
}

function requireAdmin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = basename($_SERVER['PHP_SELF']) . (isset($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
        header('Location: ' . SITE_URL . '/login.php');
        exit();
    }
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/index.php');
        exit();
    }
}

// ============================================
// SESSION MESSAGE FUNCTIONS
// ============================================

function setError($message) {
    $_SESSION['error'] = $message;
}

function setSuccess($message) {
    $_SESSION['success'] = $message;
}

function hasError() {
    return isset($_SESSION['error']) && !empty($_SESSION['error']);
}

function hasSuccess() {
    return isset($_SESSION['success']) && !empty($_SESSION['success']);
}

function displayError() {
    if (hasError()) {
        $msg = h($_SESSION['error']);
        unset($_SESSION['error']);
        return '<div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert" role="alert">
                    <i class="fas fa-exclamation-circle"></i> ' . $msg . '
                </div>';
    }
    return '';
}

function displaySuccess() {
    if (hasSuccess()) {
        $msg = h($_SESSION['success']);
        unset($_SESSION['success']);
        return '<div class="bg-green-50 text-green-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert" role="alert">
                    <i class="fas fa-check-circle"></i> ' . $msg . '
                </div>';
    }
    return '';
}

// ============================================
// FORMATTING FUNCTIONS
// ============================================

function formatPrice($price) {
    return CURRENCY_SYMBOL . number_format((float)$price, 2);
}

function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}

function truncate($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    $intervals = [
        31536000 => 'year', 2592000 => 'month', 604800 => 'week',
        86400 => 'day', 3600 => 'hour', 60 => 'minute', 1 => 'second'
    ];
    foreach ($intervals as $seconds => $label) {
        $count = floor($diff / $seconds);
        if ($count >= 1) {
            return $count . ' ' . $label . ($count > 1 ? 's' : '') . ' ago';
        }
    }
    return 'just now';
}

function starsHtml($rating) {
    $html = '<div class="flex text-yellow-400 text-sm">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) {
            $html .= '<i class="fas fa-star"></i>';
        } elseif ($i - $rating < 1) {
            $html .= '<i class="fas fa-star-half-alt"></i>';
        } else {
            $html .= '<i class="far fa-star"></i>';
        }
    }
    $html .= '</div>';
    return $html;
}

// ============================================
// GET FUNCTIONS (for products)
// ============================================

function getFeaturedProducts($limit = 8) {
    try {
        $stmt = db()->prepare("SELECT * FROM products WHERE featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

function getNewProducts($limit = 4) {
    try {
        $stmt = db()->prepare("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

function getRelatedProducts($category, $excludeId, $limit = 4) {
    try {
        $stmt = db()->prepare("SELECT * FROM products WHERE category = ? AND id != ? AND status = 'active' ORDER BY RAND() LIMIT ?");
        $stmt->execute([$category, (int)$excludeId, (int)$limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

function getCategoriesWithCount() {
    try {
        // Get categories from the categories table first
        $stmt = db()->query("
            SELECT c.name as category, COUNT(p.id) as count 
            FROM categories c 
            LEFT JOIN products p ON p.category_id = c.id AND p.status = 'active' 
            WHERE c.is_active = 1 
            GROUP BY c.id 
            ORDER BY c.name
        ");
        $result = $stmt->fetchAll();
        
        // If no categories in categories table, fallback to products table
        if (count($result) === 0) {
            $stmt = db()->query("SELECT category, COUNT(*) as count FROM products WHERE status = 'active' GROUP BY category ORDER BY category");
            $result = $stmt->fetchAll();
        }
        
        return $result;
    } catch (Exception $e) {
        // Fallback to products table
        try {
            $stmt = db()->query("SELECT category, COUNT(*) as count FROM products WHERE status = 'active' GROUP BY category ORDER BY category");
            return $stmt->fetchAll();
        } catch (Exception $e2) {
            return [];
        }
    }
}

// ============================================
// SITE DATA
// ============================================

function getSiteStats() {
    $stats = [];
    try {
        $stats['products'] = db()->query("SELECT COUNT(*) as count FROM products WHERE status = 'active'")->fetch()['count'] ?? 0;
        $stats['users'] = db()->query("SELECT COUNT(*) as count FROM users")->fetch()['count'] ?? 0;
        $stats['orders'] = db()->query("SELECT COUNT(*) as count FROM orders")->fetch()['count'] ?? 0;
        $stats['revenue'] = db()->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status != 'cancelled'")->fetch()['total'] ?? 0;
        $stats['low_stock'] = db()->query("SELECT COUNT(*) as count FROM products WHERE stock < 10 AND status = 'active'")->fetch()['count'] ?? 0;
        $stats['pending_orders'] = getPendingOrderCount();
        $stats['pending_contacts'] = getPendingContactCount();
    } catch (Exception $e) {
        $stats = ['products' => 0, 'users' => 0, 'orders' => 0, 'revenue' => 0, 'low_stock' => 0, 'pending_orders' => 0, 'pending_contacts' => 0];
    }
    return $stats;
}
?>