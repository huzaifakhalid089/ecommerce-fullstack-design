<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    redirect('shop.php');
}

$product_id = (int)$_GET['id'];

// Get product details
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
                      LEFT JOIN categories c ON p.category_id = c.id 
                      WHERE p.id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('shop.php');
}

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    addToCart($product_id, $quantity);
    $_SESSION['message'] = 'Product added to cart successfully!';
    $_SESSION['message_type'] = 'success';
    redirect('product.php?id=' . $product_id);
}

// Get related products
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
                      LEFT JOIN categories c ON p.category_id = c.id 
                      WHERE p.category_id = ? AND p.id != ? 
                      LIMIT 4");
$stmt->execute([$product['category_id'], $product_id]);
$related_products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitize($product['name']); ?> - DHC E-Commerce</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="product-detail-section">
        <div class="container">
            <?php displayMessage(); ?>
            
            <div class="product-detail">
                <div class="product-detail-image">
                    <i class="fas fa-<?php 
                        echo $product['category_id'] == 1 ? 'laptop' : 
                             ($product['category_id'] == 2 ? 'tshirt' : 
                             ($product['category_id'] == 3 ? 'book' : 'box')); 
                    ?>"></i>
                </div>
                <div class="product-detail-info">
                    <div class="product-category"><?php echo sanitize($product['category_name']); ?></div>
                    <h1><?php echo sanitize($product['name']); ?></h1>
                    <div class="product-detail-price">
                        <?php echo formatPrice($product['price']); ?>
                        <?php if($product['sale_price']): ?>
                            <span class="old-price"><?php echo formatPrice($product['sale_price']); ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="product-description"><?php echo sanitize($product['description']); ?></p>
                    
                    <div class="product-meta">
                        <p><strong>Availability:</strong> 
                            <?php echo $product['stock'] > 0 ? '<span style="color: #27ae60;">In Stock (' . $product['stock'] . ')</span>' : '<span style="color: #e74c3c;">Out of Stock</span>'; ?>
                        </p>
                    </div>

                    <?php if($product['stock'] > 0): ?>
                    <form method="POST" action="" class="add-to-cart-form">
                        <div class="quantity-selector">
                            <label>Quantity:</label>
                            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                        </div>
                        <button type="submit" name="add_to_cart" class="btn-add-cart-large">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            <?php if(!empty($related_products)): ?>
            <div class="related-products">
                <h2 class="section-title">Related Products</h2>
                <div class="products-grid">
                    <?php foreach($related_products as $related): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <i class="fas fa-<?php 
                                echo $related['category_id'] == 1 ? 'laptop' : 
                                     ($related['category_id'] == 2 ? 'tshirt' : 
                                     ($related['category_id'] == 3 ? 'book' : 'box')); 
                            ?>"></i>
                        </div>
                        <div class="product-info">
                            <div class="product-category"><?php echo sanitize($related['category_name']); ?></div>
                            <h3 class="product-title"><?php echo sanitize($related['name']); ?></h3>
                            <div class="product-price">
                                <?php echo formatPrice($related['price']); ?>
                            </div>
                            <a href="product.php?id=<?php echo $related['id']; ?>" class="btn-add-cart">View Details</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>