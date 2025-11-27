<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';
include_once 'config/database.php';


// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: store.php');
    exit;
}

$product_id = $_GET['id'];

// Initialize database connection
$db = new Database();
$connect = $db->getConnection();

// Get product information
$product_query = "SELECT m.*, c.name as category_name 
                 FROM merchandise m 
                 LEFT JOIN category_merchandise c ON m.category_id = c.id 
                 WHERE m.id = :id";
$product_stmt = $connect->prepare($product_query);
$product_stmt->bindParam(':id', $product_id);
$product_stmt->execute();
$product = $product_stmt->fetch(PDO::FETCH_ASSOC);

// If product not found, redirect to store
if (!$product) {
    header('Location: store.php');
    exit;
}

// Get reviews from the reviews table - first try a simple query to get structure
try {
    // First, let's try to get all reviews to see the table structure
    $reviews_query = "SELECT * FROM reviews LIMIT 5";
    $reviews_stmt = $connect->prepare($reviews_query);
    $reviews_stmt->execute();
    $reviews = $reviews_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // If there's an error, default to an empty array
    $reviews = [];
}

// Get related products (same category)
$related_query = "SELECT * FROM merchandise 
                 WHERE category_id = :category_id 
                 AND id != :id 
                 AND stock_status = 'in_stock' 
                 ORDER BY created_at DESC LIMIT 3";
$related_stmt = $connect->prepare($related_query);
$related_stmt->bindParam(':category_id', $product['category_id']);
$related_stmt->bindParam(':id', $product_id);
$related_stmt->execute();
$related_products = $related_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get review messages if any
$review_success = isset($_SESSION['review_success']) ? $_SESSION['review_success'] : null;
$review_error = isset($_SESSION['review_error']) ? $_SESSION['review_error'] : null;

// Clear session messages
unset($_SESSION['review_success']);
unset($_SESSION['review_error']);
?>

      <!--BREADCRUMBS BEGIN-->
<section class="image-header">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="info">
                    <div class="wrap">
                        <ul class="breadcrumbs">
                            <li><a href="index.php">Main</a>/</li>
                            <li><a href="store.php">Store</a>/</li>
                            <li><?php echo htmlspecialchars($product['name']); ?></li>
                        </ul>
                        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    </div>
                </div>
            </div>	
        </div>
    </div>
</section>
<!--BREADCRUMBS END-->

<!-- Order Success Notification -->
<div id="orderSuccessMessage" class="order-success-notification" style="display: none;">
    <i class="fa fa-check-circle"></i> <span id="orderSuccessText"></span>
    <button class="close-notification"><i class="fa fa-times"></i></button>
</div>

<div class="product-page">
    <div class="container">
        <div class="row product-detail-wrapper">
            <div class="col-md-6">
                <div class="product-slider-wrap">
                    <div id="product-slider" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            <!-- Main image -->
                            <div class="item active">
                                <?php if ($product['image']): ?>
                                    <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <img src="images/common/store-item-img.jpg" alt="product">
                                <?php endif; ?>
                            </div>
                            
                            <!-- Additional images if available -->
                            <?php if ($product['image2']): ?>
                                <div class="item">
                                    <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($product['image2']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($product['image3']): ?>
                                <div class="item">
                                    <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($product['image3']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($product['image4']): ?>
                                <div class="item">
                                    <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($product['image4']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Navigation arrows -->
                        <?php if ($product['image2'] || $product['image3'] || $product['image4']): ?>
                        <a class="nav-arrow left-arrow" href="#product-slider" role="button" data-slide="prev">
                            <i class="fa fa-angle-left" aria-hidden="true"></i>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="nav-arrow right-arrow" href="#product-slider" role="button" data-slide="next">
                            <i class="fa fa-angle-right" aria-hidden="true"></i>
                            <span class="sr-only">Next</span>
                        </a>
                        <?php endif; ?>
                                </div>

                    <!-- Thumbnails if available -->
                    <?php if ($product['image2'] || $product['image3'] || $product['image4']): ?>
                    <div class="product-thumbnails">
                        <div class="row">
                            <div class="col-xs-3 active">
                                <a href="#product-slider" data-slide-to="0">
                                    <?php if ($product['image']): ?>
                                        <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php else: ?>
                                        <img src="images/common/store-item-img.jpg" alt="product">
                                    <?php endif; ?>
                                </a>
                            </div>
                            <?php if ($product['image2']): ?>
                            <div class="col-xs-3">
                                <a href="#product-slider" data-slide-to="1">
                                    <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($product['image2']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php if ($product['image3']): ?>
                            <div class="col-xs-3">
                                <a href="#product-slider" data-slide-to="2">
                                    <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($product['image3']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php if ($product['image4']): ?>
                            <div class="col-xs-3">
                                <a href="#product-slider" data-slide-to="3">
                                    <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($product['image4']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-price">EGP <?php echo number_format($product['price'], 2); ?></p>
                    <div class="product-review">
                        <?php echo htmlspecialchars($product['review'] ?? 'No review available'); ?>
                    </div>
                    
                    <div class="product-meta">
                        <div class="meta-item">
                            <strong>SKU:</strong> <?php echo htmlspecialchars($product['sku']); ?>
                        </div>
                        <div class="meta-item">
                            <strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?>
                        </div>
                        <?php if ($product['size']): ?>
                        <div class="meta-item">
                            <strong>Size:</strong> <?php echo htmlspecialchars($product['size']); ?>
                        </div>
                        <?php endif; ?>
                        <?php if ($product['color']): ?>
                        <div class="meta-item">
                            <strong>Color:</strong> <?php echo htmlspecialchars($product['color']); ?>
                        </div>
                        <?php endif; ?>
                        <div class="meta-item">
                            <strong>Stock:</strong> 
                            <?php if ($product['stock_status'] == 'in_stock'): ?>
                                <span class="text-success">In Stock</span>
                            <?php else: ?>
                                <span class="text-danger">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="product-actions">
                        <div class="quantity-selector">
                            <span class="quantity-label">Quantity:</span>
                            <div class="quantity-controls">
                                <button class="qty-decrease">-</button>
                                <input type="number" id="product-quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>">
                                <button class="qty-increase">+</button>
                            </div>
                        </div>
                        <button class="btn add-to-cart-btn" 
                                data-id="<?php echo $product['id']; ?>"
                                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                                data-price="<?php echo $product['price']; ?>"
                                data-image="<?php echo htmlspecialchars($product['image'] ? 'admin/app/store/merchandise/uploads/' . $product['image'] : 'images/common/store-item-img.jpg'); ?>">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product tabs -->
        <div class="row product-tabs">
                        <div class="col-md-12">
                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#description" aria-controls="description" role="tab" data-toggle="tab">Description</a>
                    </li>
                    <li role="presentation">
                        <a href="#reviews" aria-controls="reviews" role="tab" data-toggle="tab">Reviews</a>
                    </li>
                            </ul>
                
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="description">
                        <p><?php echo htmlspecialchars($product['description'] ?? 'No description available'); ?></p>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="reviews">
                        <?php if ($review_success): ?>
                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($review_success); ?>
                </div>
                        <?php endif; ?>
                        
                        <?php if ($review_error): ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($review_error); ?>
            </div>
                        <?php endif; ?>
                        
                        <?php if (count($reviews) > 0): ?>
                            <div class="product-reviews">
                                <?php foreach ($reviews as $review): ?>
                                    <div class="review-item">
                                        <div class="review-header">
                                            <h4 class="reviewer-name"><?php echo htmlspecialchars($review['name']); ?></h4>
                                            <div class="review-date"><?php echo date('F j, Y', strtotime($review['created_at'])); ?></div>
                                        </div>
                                        <div class="review-content">
                                            <p><?php echo htmlspecialchars($review['comment']); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p>No reviews available for this product yet. Be the first to review!</p>
                        <?php endif; ?>
                        
                        <!-- Review Form -->
                        <div class="review-form">
                            <h3>Write a Review</h3>
                            <form action="submit_review.php" method="post">
                                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                <div class="form-group">
                                    <label for="name">Your Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Your Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                <div class="form-group">
                                    <label for="comment">Your Review</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn">Submit Review</button>
                                </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related products -->
        <?php if (count($related_products) > 0): ?>
        <div class="row related-products">
                        <div class="col-md-12">
                <h3 class="section-title">Related Products</h3>
            </div>
            <?php foreach ($related_products as $related): ?>
            <div class="col-md-4 col-sm-6">
                        <div class="store-list-item">
                            <div>
                        <a href="product.php?id=<?php echo $related['id']; ?>">
                            <?php if ($related['image']): ?>
                                <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($related['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($related['name']); ?>">
                            <?php else: ?>
                                <img src="images/common/store-item-img.jpg" alt="product">
                            <?php endif; ?>
                                </a>
                                <div class="info">
                            <span class="name"><?php echo htmlspecialchars($related['name']); ?></span>
                            <span class="price">$<?php echo number_format($related['price'], 2); ?></span>
                                    <div class="btn-wrap">
                                <button class="btn small add-to-cart-btn" 
                                        data-id="<?php echo $related['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($related['name']); ?>"
                                        data-price="<?php echo $related['price']; ?>"
                                        data-image="<?php echo htmlspecialchars($related['image'] ? 'admin/app/store/merchandise/uploads/' . $related['image'] : 'images/common/store-item-img.jpg'); ?>">
                                    Add to cart
                                </button>
                                <a href="product.php?id=<?php echo $related['id']; ?>" class="btn small">Details</a>
                            </div>
                        </div>
                                    </div>
                                </div>
                            </div>
            <?php endforeach; ?>
                        </div>
        <?php endif; ?>
                                    </div>
                                </div>

<!-- Floating Cart Button with Hover Animation -->
<div id="viewCartBtn" class="floating-cart-btn">
    <i class="fa fa-shopping-cart"></i>
    <span class="cart-count" id="cartCount">0</span>
</div>

<!-- Cart Modal -->
<div class="cart-modal" id="cartModal">
    <div class="cart-modal-content">
        <div class="cart-modal-header">
            <h5>Shopping Cart</h5>
            <span class="cart-close">&times;</span>
        </div>
        <div class="cart-modal-body">
            <div id="cartItems"></div>
            <div class="cart-total">
                <strong>Total: EGP <span id="cartTotal">0.00</span></strong>
            </div>
        </div>
        <div class="cart-modal-footer">
            <button type="button" class="btn" id="continueShoppingBtn">Continue Shopping</button>
            <a href="checkout.php" class="btn" id="checkoutBtn">Proceed to Checkout</a>
        </div>
    </div>
</div>

<style>
/* Color Scheme Refinements */
:root {
    --primary-color: #374f8b;     /* Darker blue */
    --primary-light: #5c6bc0;     /* Lighter blue */
    --secondary-color: #fbc02d;   /* Gold yellow */
    --secondary-light: #fff176;   /* Light yellow */
    --accent-color: #f44336;      /* Red accent */
    --text-dark: #263238;         /* Dark text */
    --text-medium: #546e7a;       /* Medium text */
    --text-light: #78909c;        /* Light text */
    --bg-light: #f5f7fa;          /* Light background */
    --bg-white: #ffffff;          /* White background */
    --shadow-light: rgba(0,0,0,0.1);  /* Light shadow */
    --shadow-medium: rgba(0,0,0,0.15); /* Medium shadow */
}

/* Floating Cart Button Styles */
.floating-cart-btn {
    position: fixed;
    bottom: 100px;
    right: 30px;
    background-color: var(--secondary-color);
    color: var(--text-dark);
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    z-index: 999;
    overflow: hidden;
}

.floating-cart-btn::before {
    content: "View Cart";
    position: absolute;
    opacity: 0;
    width: 0;
    font-size: 0;
    transition: all 0.3s ease;
    white-space: nowrap;
    font-weight: bold;
}

.floating-cart-btn i {
    font-size: 24px;
    transition: all 0.3s ease;
}

.floating-cart-btn:hover {
    background-color: #f5b100;
    width: 130px;
    border-radius: 30px;
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
}

.floating-cart-btn:hover i {
    transform: translateX(-30px);
}

.floating-cart-btn:hover::before {
    opacity: 1;
    width: auto;
    font-size: 14px;
    transform: translateX(20px);
}

.floating-cart-btn .cart-count {
    position: absolute;
    top: 0;
    right: 0;
    background-color: var(--primary-color);
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 12px;
    min-width: 20px;
    height: 20px;
    line-height: 16px;
    text-align: center;
    font-weight: bold;
    transform: translate(25%, -25%);
    transition: all 0.3s ease;
    z-index: 1000;
}

.floating-cart-btn:hover .cart-count {
    transform: translate(40px, -25%);
}

/* Cart Modal Styles */
.cart-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    animation: fadeInBackground 0.3s ease-out;
}

@keyframes fadeInBackground {
    from {
        background-color: rgba(0,0,0,0);
    }
    to {
        background-color: rgba(0,0,0,0.5);
    }
}

.cart-modal-content {
    background-color: #ffffff;
    margin: 5% auto;
    padding: 20px;
    border: none;
    width: 400px;
    height: 500px;
    max-width: 90%;
    max-height: 80vh;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: slideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    transform-origin: center;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: scale(0.9) translateY(20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.cart-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
    margin-bottom: 15px;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
}

.cart-modal-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
    transition: width 0.5s ease;
}

.cart-modal-header:hover::after {
    width: 100%;
}

.cart-modal-header h5 {
    font-size: 20px;
    margin: 0;
    color: #333;
    font-weight: 600;
    transition: all 0.3s ease;
}

.cart-modal-header:hover h5 {
    transform: translateY(-2px);
    color: var(--primary-color);
}

.cart-close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-close:hover {
    color: #333;
    background-color: #f5f5f5;
    transform: rotate(90deg);
}

.cart-modal-body {
    flex: 1;
    overflow-y: auto;
    padding: 15px 0;
    max-height: calc(100% - 100px);
    scrollbar-width: thin;
    scrollbar-color: var(--primary-light) var(--bg-light);
}

.cart-modal-body::-webkit-scrollbar {
    width: 6px;
}

.cart-modal-body::-webkit-scrollbar-track {
    background: var(--bg-light);
    border-radius: 10px;
}

.cart-modal-body::-webkit-scrollbar-thumb {
    background-color: var(--primary-light);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.cart-modal-body::-webkit-scrollbar-thumb:hover {
    background-color: var(--primary-color);
}

.cart-total {
    text-align: right;
    font-size: 18px;
    margin: 15px 0;
    padding-top: 15px;
    border-top: 1px solid #eee;
    color: #333;
    font-weight: 600;
    position: relative;
    transition: all 0.3s ease;
}

.cart-total::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(to left, var(--secondary-color), var(--primary-color));
    transition: width 0.5s ease;
}

.cart-total:hover::before {
    width: 100%;
}

.cart-total:hover {
    transform: translateY(-2px);
    color: var(--primary-color);
}

.cart-modal-footer {
    display: flex;
    justify-content: space-between;
    padding-top: 10px;
    border-top: 1px solid #eee;
    flex-shrink: 0;
    gap: 10px;
}

.cart-modal-footer .btn {
    padding: 8px 16px;
    font-size: 13px;
    border-radius: 4px;
    transition: all 0.3s ease;
    font-weight: 600;
    position: relative;
    overflow: hidden;
    flex: 1;
    text-align: center;
}

#continueShoppingBtn {
    background-color: #f5f5f5;
    color: #333;
    z-index: 0;
}

#continueShoppingBtn:hover {
    background-color: #eee;
}

#checkoutBtn {
    background-color: var(--secondary-color);
    color: var(--text-dark);
    text-decoration: none;
    position: relative;
    z-index: 0;
}

#checkoutBtn:hover {
    background-color: #f5b100;
}

.empty-cart-message {
    text-align: center;
    padding: 30px;
    color: #666;
    font-size: 16px;
    transition: all 0.3s ease;
    cursor: default;
}

.empty-cart-message:hover {
    color: #333;
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .floating-cart-btn {
        bottom: 80px;
        right: 20px;
        width: 50px;
        height: 50px;
    }

    .cart-modal-content {
        width: 95%;
        height: 80vh;
        margin: 5% auto;
    }

    .cart-modal-footer {
        flex-direction: column;
        gap: 10px;
    }

    .cart-modal-footer .btn {
        width: 100%;
        text-align: center;
    }
}

/* Cart Items Animation */
.cart-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid #eee;
    background-color: #fff;
    transition: all 0.3s ease;
    transform-origin: center;
    animation: fadeIn 0.3s ease-out;
    border-radius: 6px;
    margin-bottom: 10px;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cart-item:hover {
    background-color: #f9f9f9;
    transform: translateX(5px);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.cart-item-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    margin-right: 15px;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.cart-item:hover .cart-item-image {
    transform: scale(1.05);
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

.cart-item-details {
    flex-grow: 1;
}

.cart-item-title {
    font-weight: 600;
    margin-bottom: 5px;
    color: #333;
    transition: color 0.2s ease;
}

.cart-item:hover .cart-item-title {
    color: var(--primary-color);
}

.cart-item-price {
    color: #666;
    font-size: 14px;
    transition: all 0.2s ease;
}

.cart-item:hover .cart-item-price {
    color: #333;
}

.cart-item-quantity {
    display: flex;
    align-items: center;
    margin-top: 10px;
}

.cart-item-quantity button {
    width: 30px;
    height: 30px;
    background: #f5f5f5;
    border: none;
    border-radius: 4px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.cart-item-quantity button::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(55, 79, 139, 0.1);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.3s ease;
}

.cart-item-quantity button:hover {
    background: #eee;
    color: var(--primary-color);
}

.cart-item-quantity button:hover::before {
    width: 120%;
    height: 120%;
}

.cart-item-quantity input {
    width: 40px;
    height: 30px;
    text-align: center;
    margin: 0 5px;
    border: 1px solid #ddd;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.cart-item-quantity input:focus {
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 2px rgba(251, 192, 45, 0.2);
    outline: none;
}

.cart-item-remove {
    color: var(--accent-color);
    background: none;
    border: none;
    cursor: pointer;
    padding: 5px 10px;
    font-size: 14px;
    transition: all 0.3s ease;
    margin-left: 10px;
    position: relative;
    overflow: hidden;
    border-radius: 4px;
}

.cart-item-remove::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(244, 67, 54, 0.1);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.3s ease;
    z-index: -1;
}

.cart-item-remove:hover {
    color: #d32f2f;
    transform: scale(1.1);
}

.cart-item-remove:hover::before {
    width: 200%;
    height: 200%;
}

/* Product page styles */
.product-detail-wrapper {
    margin-top: 30px;
    margin-bottom: 30px;
}

.product-slider-wrap {
    margin-bottom: 30px;
}

.product-thumbnails {
    margin-top: 10px;
}

.product-thumbnails img {
    width: 100%;
    height: auto;
    cursor: pointer;
    border: 2px solid transparent;
}

.product-thumbnails .active img {
    border-color: #fe6f1f;
}

.product-info {
    padding: 20px;
}

.product-title {
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 24px;
}

.product-price {
    font-size: 20px;
    font-weight: bold;
    color: #fe6f1f;
    margin-bottom: 15px;
}

.product-description {
    margin-bottom: 20px;
}

.product-meta {
    margin-bottom: 20px;
    border-top: 1px solid #e5e5e5;
    border-bottom: 1px solid #e5e5e5;
    padding: 15px 0;
}

.meta-item {
    margin-bottom: 10px;
}

.product-actions {
    display: flex;
    align-items: center;
    margin-top: 20px;
}

.quantity-selector {
    display: flex;
    align-items: center;
    margin-right: 15px;
}

.quantity-controls {
    display: flex;
    align-items: center;
    margin-left: 10px;
}

.quantity-controls button {
    width: 30px;
    height: 30px;
    background: #f2f2f2;
    border: none;
    font-weight: bold;
    cursor: pointer;
}

.quantity-controls input {
    width: 50px;
    height: 30px;
    text-align: center;
    margin: 0 5px;
    border: 1px solid #ddd;
}

.product-tabs {
    margin-top: 30px;
    margin-bottom: 30px;
}

.nav-tabs > li > a {
    color: #222;
    font-weight: bold;
}

.tab-content {
    padding: 20px;
    border: 1px solid #ddd;
    border-top: none;
}

.section-title {
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5e5e5;
}

/* Reviews section styles */
.product-reviews {
    margin-bottom: 30px;
}

.review-item {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e5e5e5;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.reviewer-name {
    margin: 0;
    font-size: 16px;
    font-weight: bold;
}

.review-date {
    color: #666;
    font-size: 14px;
}

.review-content p {
    margin: 0;
}

.review-form {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e5e5e5;
}

.review-form h3 {
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-control {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

textarea.form-control {
    resize: vertical;
}

/* Order Success Notification */
.order-success-notification {
    position: fixed;
    top: 80px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9999;
    background-color: #4CAF50;
    color: white;
    padding: 15px 25px;
    border-radius: 5px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    max-width: 90%;
    animation: slideDown 0.5s ease-out;
}

.order-success-notification i.fa-check-circle {
    font-size: 22px;
    margin-right: 10px;
}

.order-success-notification .close-notification {
    background: none;
    border: none;
    color: white;
    margin-left: 15px;
    cursor: pointer;
    padding: 0;
}

@keyframes slideDown {
    from {
        top: -100px;
        opacity: 0;
    }
    to {
        top: 80px;
        opacity: 1;
    }
}

@keyframes slideUp {
    from {
        top: 80px;
        opacity: 1;
    }
    to {
        top: -100px;
        opacity: 0;
    }
}
</style>

<script>
// Cart functionality
let cart = JSON.parse(localStorage.getItem('storeCart')) || [];
const cartModal = document.getElementById('cartModal');
const viewCartBtn = document.getElementById('viewCartBtn');
const cartClose = document.querySelector('.cart-close');
const cartItems = document.getElementById('cartItems');
const cartCount = document.getElementById('cartCount');
const cartTotal = document.getElementById('cartTotal');
const continueShoppingBtn = document.getElementById('continueShoppingBtn');
const checkoutBtn = document.getElementById('checkoutBtn');

// Update cart count
function updateCartCount() {
    const count = cart.reduce((total, item) => total + item.quantity, 0);
    cartCount.textContent = count;
    cartCount.style.display = count > 0 ? 'block' : 'none';
}

// Update cart display
function updateCartDisplay() {
    cartItems.innerHTML = '';
    let total = 0;

    if (cart.length === 0) {
        cartItems.innerHTML = '<div class="empty-cart-message">Your cart is empty</div>';
        cartTotal.textContent = '0.00';
        return;
    }

    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        const cartItem = document.createElement('div');
        cartItem.className = 'cart-item';
        cartItem.innerHTML = `
            <img src="${item.image}" alt="${item.name}" class="cart-item-image">
            <div class="cart-item-details">
                <div class="cart-item-title">${item.name}</div>
                <div class="cart-item-price">EGP ${item.price.toFixed(2)}</div>
                <div class="cart-item-quantity">
                    <button onclick="updateQuantity(${index}, -1)">-</button>
                    <input type="number" value="${item.quantity}" min="1" 
                           onchange="updateQuantity(${index}, this.value - item.quantity)">
                    <button onclick="updateQuantity(${index}, 1)">+</button>
                </div>
            </div>
            <button class="cart-item-remove" onclick="removeFromCart(${index})">
                <i class="fa fa-trash"></i>
            </button>
        `;
        cartItems.appendChild(cartItem);
    });

    cartTotal.textContent = total.toFixed(2);
}

// Add to cart
function addToCart(product) {
    const quantity = parseInt(document.getElementById('product-quantity').value) || 1;
    const existingItem = cart.find(item => item.id === product.id);
    
    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            quantity: quantity
        });
    }
    
    localStorage.setItem('storeCart', JSON.stringify(cart));
    updateCartCount();
    updateCartDisplay();
    
    // Show cart modal
    cartModal.style.display = 'block';
}

// Update quantity
function updateQuantity(index, change) {
    const item = cart[index];
    const newQuantity = item.quantity + change;
    
    if (newQuantity > 0) {
        item.quantity = newQuantity;
        localStorage.setItem('storeCart', JSON.stringify(cart));
        updateCartCount();
        updateCartDisplay();
    }
}

// Remove from cart
function removeFromCart(index) {
    cart.splice(index, 1);
    localStorage.setItem('storeCart', JSON.stringify(cart));
    updateCartCount();
    updateCartDisplay();
}

// Event listeners
viewCartBtn.addEventListener('click', () => {
    cartModal.style.display = 'block';
});

cartClose.addEventListener('click', () => {
    cartModal.style.display = 'none';
});

continueShoppingBtn.addEventListener('click', () => {
    cartModal.style.display = 'none';
});

window.addEventListener('click', (e) => {
    if (e.target === cartModal) {
        cartModal.style.display = 'none';
    }
});

// Initialize cart
updateCartCount();
updateCartDisplay();

// Add to cart button click handler
document.querySelector('.add-to-cart-btn').addEventListener('click', function() {
    const product = {
        id: <?php echo $product['id']; ?>,
        name: '<?php echo addslashes($product['name']); ?>',
        price: <?php echo $product['price']; ?>,
        image: '<?php echo $product['image'] ? 'admin/app/store/merchandise/uploads/' . $product['image'] : 'images/common/store-item-img.jpg'; ?>'
    };
    addToCart(product);
});

// Handle related products add to cart
document.querySelectorAll('.store-list-item .add-to-cart-btn').forEach(button => {
    button.addEventListener('click', function() {
        const product = {
            id: this.dataset.id,
            name: this.dataset.name,
            price: parseFloat(this.dataset.price),
            image: this.dataset.image
        };
        addToCart(product);
    });
});
</script>

    <?php
    include_once 'shared/footer.php';
    include_once 'shared/script.php';
    ?>