<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

switch ($action) {
    case 'list':
        $category = isset($_GET['category']) ? $_GET['category'] : '';
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $products = getProducts($category, $search);
        echo json_encode(['success' => true, 'products' => $products]);
        break;
        
    case 'featured':
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 8;
        $products = getFeaturedProducts($limit);
        echo json_encode(['success' => true, 'products' => $products]);
        break;
        
    case 'single':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $product = getProduct($id);
        if ($product) {
            echo json_encode(['success' => true, 'product' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
        break;
        
    case 'categories':
        $categories = getCategories();
        echo json_encode(['success' => true, 'categories' => $categories]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>