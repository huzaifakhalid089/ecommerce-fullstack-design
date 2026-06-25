<?php
// ============================================
// Database & Site Configuration
// Professional eCommerce Configuration
// ============================================

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecommerce_db');

// Site Configuration - MAKE SURE THIS IS CORRECT FOR YOUR SETUP
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'];
$uri = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

// Auto-detect base path
$base_path = '';
if (strpos($uri, '/DHC/') !== false) {
    $base_path = '/DHC/ecommerce-fullstack-design';
} elseif (strpos($uri, '/ecommerce') !== false) {
    $base_path = '/ecommerce-fullstack-design';
} else {
    $base_path = '';
}

define('SITE_URL', $protocol . $host . $base_path);
define('SITE_NAME', 'StyleShop');
define('SITE_TAGLINE', 'Premium Fashion & Lifestyle');
define('SITE_EMAIL', 'support@styleshop.com');
define('SITE_PHONE', '+1 (555) 123-4567');
define('SITE_ADDRESS', '123 Commerce Street, New York, NY 10001');

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('FEATURED_LIMIT', 8);

// Currency
define('CURRENCY_SYMBOL', '$');
define('CURRENCY_CODE', 'USD');

// Shipping
define('FREE_SHIPPING_MIN', 50);
define('SHIPPING_COST', 9.99);
define('TAX_RATE', 0.08);

// Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Guest session ID for cart
if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = bin2hex(random_bytes(16));
}

// ============================================
// Database Connection Class (PDO)
// ============================================
class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            die("Connection failed. Please try again later.");
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}

// Global DB connection (PDO only - mysqli removed)
try {
    $pdo = Database::getInstance()->getConnection();
} catch (Exception $e) {
    $pdo = null;
    error_log("Database initialization failed: " . $e->getMessage());
}

// Create upload directory if it doesn't exist
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
if (!file_exists(UPLOAD_DIR . 'products/')) {
    mkdir(UPLOAD_DIR . 'products/', 0755, true);
}
if (!file_exists(UPLOAD_DIR . 'avatars/')) {
    mkdir(UPLOAD_DIR . 'avatars/', 0755, true);
}
if (!file_exists(UPLOAD_DIR . 'categories/')) {
    mkdir(UPLOAD_DIR . 'categories/', 0755, true);
}
?>