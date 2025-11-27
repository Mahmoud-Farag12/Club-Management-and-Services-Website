<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';
include_once 'config/database.php';

// Initialize database connection
$db = new Database();
$connect = $db->getConnection();

// Get all categories
$category_query = "SELECT * FROM category_merchandise ORDER BY name";
$category_stmt = $connect->prepare($category_query);
$category_stmt->execute();
$categories = $category_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get selected category if any
$selected_category = isset($_GET['category']) ? $_GET['category'] : null;

// Get available colors and price range
$filters_query = "SELECT 
                    MIN(price) as min_price,
                    MAX(price) as max_price,
                    GROUP_CONCAT(DISTINCT LOWER(color)) as available_colors
                 FROM merchandise 
                 WHERE stock_status = 'in_stock'";
if ($selected_category) {
    $filters_query .= " AND category_id = :category_id";
}
$filters_stmt = $connect->prepare($filters_query);
if ($selected_category) {
    $filters_stmt->bindParam(':category_id', $selected_category);
}
$filters_stmt->execute();
$filters_data = $filters_stmt->fetch(PDO::FETCH_ASSOC);

$available_colors = $filters_data['available_colors'] ? explode(',', $filters_data['available_colors']) : [];
$min_price = floatval($filters_data['min_price'] ?? 0);
$max_price = floatval($filters_data['max_price'] ?? 1000);

// Pagination settings
$items_per_page = 9;
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($current_page - 1) * $items_per_page;

// Get total items count for pagination
$count_query = "SELECT COUNT(*) as total FROM merchandise m WHERE m.stock_status = 'in_stock'";
if ($selected_category) {
    $count_query .= " AND m.category_id = :category_id";
}
$count_stmt = $connect->prepare($count_query);
if ($selected_category) {
    $count_stmt->bindParam(':category_id', $selected_category);
}
$count_stmt->execute();
$total_items = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_items / $items_per_page);

// Build the merchandise query with pagination
$merchandise_query = "SELECT m.*, c.name as category_name 
                     FROM merchandise m 
                     LEFT JOIN category_merchandise c ON m.category_id = c.id 
                     WHERE m.stock_status = 'in_stock'";

if ($selected_category) {
    $merchandise_query .= " AND m.category_id = :category_id";
}

$merchandise_query .= " ORDER BY m.created_at DESC LIMIT :limit OFFSET :offset";
$merchandise_stmt = $connect->prepare($merchandise_query);

if ($selected_category) {
    $merchandise_stmt->bindParam(':category_id', $selected_category);
}
$merchandise_stmt->bindParam(':limit', $items_per_page, PDO::PARAM_INT);
$merchandise_stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

$merchandise_stmt->execute();
$merchandise_items = $merchandise_stmt->fetchAll(PDO::FETCH_ASSOC);

// Define the standard color options
$all_colors = ['black', 'white', 'blue', 'red', 'beige', 'grey'];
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
                            <li>Store</li>
                        </ul>
                        <h1>Club Store</h1>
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

    <!--STORE WRAP BEGIN-->

    <div class="store-wrap">
        <div class="container">
            <div class="row row-offcanvas row-offcanvas-left">
                <div class="sidebar col-xs-6 col-sm-6 col-md-3 sidebar-offcanvas" id="sidebar">
                    <div class="filter-wrap">
                        <div class="filter-header">
                            <h6>FILTERS</h6>
                            <button id="clearFilters" class="clear-filters">
                                <i class="fa fa-refresh"></i> Clear
                            </button>
                        </div>

                        <div class="filter-section">
                            <div class="filter-title">CATEGORIES</div>
                            <div class="category-filter">
                                <label class="category-option">
                                    <input type="radio" name="category" value="" <?php echo !$selected_category ? 'checked' : ''; ?>>
                                    <span class="category-name">ALL ITEMS</span>
                                </label>
                                <?php foreach ($categories as $category): ?>
                                    <label class="category-option">
                                        <input type="radio" name="category" 
                                               value="<?php echo $category['id']; ?>" 
                                               <?php echo $selected_category == $category['id'] ? 'checked' : ''; ?>>
                                        <span class="category-name"><?php echo strtoupper(htmlspecialchars($category['name'])); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="filter-section">
                            <div class="filter-title">PRICE RANGE</div>
                            <div class="price-inputs">
                                <div class="price-input">
                                    <span>EGP</span>
                                    <input type="number" id="minPrice" placeholder="Min">
                                </div>
                                <div class="price-separator">-</div>
                                <div class="price-input">
                                    <span>EGP</span>
                                    <input type="number" id="maxPrice" placeholder="Max">
                                </div>
                            </div>
                            <div id="price-range" class="ui-slider"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-9">
                    <p class="hidden-md hidden-lg">
                        <button type="button" class="btn sidebar-btn" data-toggle="offcanvas" title="Toggle sidebar">sidebar</button>
                    </p>
                    <h6>PRODUCTS</h6>
                    <div class="row products-grid">
                        <?php foreach ($merchandise_items as $item): ?>
                            <div class="col-md-4 col-sm-6">
                                <div class="product-card" 
                                     data-color="<?php echo htmlspecialchars($item['color'] ?? ''); ?>"
                                     data-price="<?php echo $item['price']; ?>">
                                    <div class="product-image">
                                        <a href="product.php?id=<?php echo $item['id']; ?>">
                                            <?php if ($item['image']): ?>
                                                <img src="admin/app/store/merchandise/uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($item['name']); ?>">
                                            <?php else: ?>
                                                <img src="images/common/store-item-img.jpg" alt="product">
                                            <?php endif; ?>
                                        </a>
                                        <div class="quick-view">
                                            <button class="quick-view-btn" data-id="<?php echo $item['id']; ?>">
                                                <i class="fa fa-eye"></i> Quick View
                                            </button>
                                        </div>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><?php echo htmlspecialchars($item['name']); ?></h3>
                                        <div class="product-price">EGP <?php echo number_format($item['price'], 2); ?></div>
                                        <div class="product-actions">
                                            <button class="btn add-to-cart-btn" 
                                                    data-id="<?php echo $item['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($item['name']); ?>"
                                                    data-price="<?php echo $item['price']; ?>"
                                                    data-image="<?php echo htmlspecialchars($item['image'] ? 'admin/app/store/merchandise/uploads/' . $item['image'] : 'images/common/store-item-img.jpg'); ?>">
                                                ADD TO CART
                                            </button>
                                            <a href="product.php?id=<?php echo $item['id']; ?>" class="btn details-btn">DETAILS</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="pagination-container">
                        <ul class="pagination">
                            <?php if ($current_page > 1): ?>
                                <li><a href="?page=<?php echo $current_page - 1; ?><?php echo $selected_category ? '&category=' . $selected_category : ''; ?>">&laquo;</a></li>
                            <?php endif; ?>
                            
                            <?php
                            $start_page = max(1, $current_page - 2);
                            $end_page = min($total_pages, $current_page + 2);
                            
                            if ($start_page > 1) {
                                echo '<li><a href="?page=1' . ($selected_category ? '&category=' . $selected_category : '') . '">1</a></li>';
                                if ($start_page > 2) {
                                    echo '<li class="disabled"><span>...</span></li>';
                                }
                            }
                            
                            for ($i = $start_page; $i <= $end_page; $i++) {
                                echo '<li class="' . ($i == $current_page ? 'active' : '') . '">';
                                echo '<a href="?page=' . $i . ($selected_category ? '&category=' . $selected_category : '') . '">' . $i . '</a>';
                                echo '</li>';
                            }
                            
                            if ($end_page < $total_pages) {
                                if ($end_page < $total_pages - 1) {
                                    echo '<li class="disabled"><span>...</span></li>';
                                }
                                echo '<li><a href="?page=' . $total_pages . ($selected_category ? '&category=' . $selected_category : '') . '">' . $total_pages . '</a></li>';
                            }
                            ?>
                            
                            <?php if ($current_page < $total_pages): ?>
                                <li><a href="?page=<?php echo $current_page + 1; ?><?php echo $selected_category ? '&category=' . $selected_category : ''; ?>">&raquo;</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        



    </div>

    <!--STORE WRAP END-->
    <?php
    include_once 'shared/footer.php';
    include_once 'shared/script.php';
    ?>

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

/* Main Background */
.store-wrap {
    padding: 50px 0;
    background: var(--bg-light);
}

/* Sidebar Filters */
.filter-wrap {
    background: var(--bg-white);
    padding: 25px;
    border-radius: 4px;
    box-shadow: 0 1px 3px var(--shadow-light);
}

.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.filter-header h6 {
    font-size: 18px;
    color: #333;
    font-weight: 600;
    margin: 0;
}

.clear-filters {
    background: none;
    border: none;
    color: var(--primary-color);
    font-size: 14px;
    cursor: pointer;
    padding: 5px 10px;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.clear-filters:hover {
    background: rgba(55, 79, 139, 0.1);
}

.clear-filters i {
    margin-right: 5px;
}

.filter-section {
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.filter-section:last-child {
    border-bottom: none;
    padding-bottom: 0;
    margin-bottom: 0;
}

.filter-title {
    font-size: 16px;
    color: #555;
    margin-bottom: 15px;
    font-weight: 500;
}

/* Category Filter Styles */
.category-filter {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.category-option {
    display: flex;
    align-items: center;
    cursor: pointer;
    padding: 8px 0;
    transition: all 0.2s ease;
}

.category-option:hover .category-name {
    color: var(--primary-color);
}

.category-option input {
    display: none;
}

.category-name {
    color: #666;
    font-size: 14px;
    transition: color 0.2s ease;
}

.category-option input:checked + .category-name {
    color: var(--primary-color);
    font-weight: 500;
}

/* Price Range Styles */
.price-inputs {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    gap: 10px;
}

.price-input {
    flex: 1;
    position: relative;
}

.price-input span {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
    font-size: 13px;
}

.price-input input {
    width: 100%;
    padding: 8px 8px 8px 45px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    transition: all 0.2s ease;
}

.price-input input:focus {
    border-color: var(--primary-color);
    outline: none;
    box-shadow: 0 0 0 2px rgba(55, 79, 139, 0.1);
}

.price-separator {
    color: #666;
    font-weight: 500;
}

#price-range {
    margin: 10px 0;
    background: #eee;
    border: none;
    height: 4px;
    border-radius: 2px;
}

#price-range .ui-slider-range {
    background: var(--primary-color);
}

#price-range .ui-slider-handle {
    width: 16px;
    height: 16px;
    border: none;
    background: var(--primary-color);
    border-radius: 50%;
    cursor: pointer;
    top: -6px;
    box-shadow: 0 2px 4px rgba(55, 79, 139, 0.3);
}

/* Color Filter Styles */
.color-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.color-check {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    cursor: pointer;
    position: relative;
    transition: transform 0.2s ease;
}

.color-check .check {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
}

.color-check:hover .check {
    transform: scale(1.1);
}

.color-check input {
    display: none;
}

.color-check .check i {
    display: none;
    color: #fff;
    text-shadow: 0 0 2px rgba(0,0,0,0.5);
}

.color-check input:checked + .check i {
    display: flex;
}

.color-check .color-name {
    font-size: 12px;
    color: #666;
    text-align: center;
}

/* Colors */
.color-check.black .check { background-color: #000000; }
.color-check.white .check { 
    background-color: #ffffff; 
    border: 1px solid #ddd;
}
.color-check.blue .check { background-color: #2196F3; }
.color-check.red .check { background-color: #f44336; }
.color-check.beige .check { background-color: #F5F5DC; }
.color-check.grey .check { background-color: #9E9E9E; }

/* Product Grid Styles with Enhanced Hover Effects */
.products-grid {
    margin-top: 20px;
}

.product-card {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    z-index: 1;
}

.product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(55, 79, 139, 0.1) 0%, rgba(92, 107, 192, 0.15) 100%);
    opacity: 0;
    transition: all 0.4s ease;
    z-index: -1;
    border-radius: 8px;
}

.product-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 25px rgba(55, 79, 139, 0.15);
}

.product-card:hover::before {
    opacity: 1;
}

.product-image {
    position: relative;
    overflow: hidden;
    height: 250px;
}

.product-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.2) 100%);
    opacity: 0;
    transition: all 0.4s ease;
}

.product-card:hover .product-image::after {
    opacity: 1;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.1) rotate(1deg);
}

.product-info {
    padding: 20px;
    position: relative;
    transition: all 0.3s ease;
}

.product-card:hover .product-info {
    transform: translateY(-5px);
}

.product-info::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: linear-gradient(to right, var(--primary-light), var(--primary-color));
    transition: all 0.4s ease;
    transform: translateX(-50%);
}

.product-card:hover .product-info::after {
    width: 80%;
}

.product-name {
    font-size: 16px;
    color: #333;
    margin: 0 0 10px;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    transition: all 0.3s ease;
}

.product-card:hover .product-name {
    color: var(--primary-color);
    transform: translateY(-2px);
}

.product-price {
    font-size: 18px;
    color: var(--primary-color);
    font-weight: 600;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.product-card:hover .product-price {
    transform: scale(1.1);
}

.product-actions {
    display: flex;
    gap: 10px;
    transition: all 0.3s ease;
    opacity: 0.9;
    transform: translateY(5px);
}

.product-card:hover .product-actions {
    opacity: 1;
    transform: translateY(0);
}

.product-actions .btn {
    flex: 1;
    padding: 10px;
    text-align: center;
    font-size: 12px;
    font-weight: 600;
    border-radius: 4px;
    transition: all 0.3s ease;
    display: block;
    text-decoration: none;
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.product-actions .btn::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.5s ease;
    z-index: -1;
}

.product-actions .btn:hover::after {
    width: 200%;
    height: 200%;
}

.add-to-cart-btn {
    background: var(--secondary-color);
    color: var(--text-dark);
    border: none;
    overflow: hidden;
}

.add-to-cart-btn:hover {
    background: #f5b100;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(251, 192, 45, 0.4);
}

.details-btn {
    background: #f5f5f5;
    color: #333;
    border: none;
    overflow: hidden;
}

.details-btn:hover {
    background: #eee;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

/* Quick View Overlay */
.product-image {
    position: relative;
}

.quick-view {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
    z-index: 2;
}

.product-card:hover .quick-view {
    opacity: 1;
}

.quick-view-btn {
    padding: 10px 20px;
    background: white;
    color: #333;
    border: none;
    border-radius: 30px;
    font-weight: 600;
    transform: translateY(20px);
    opacity: 0;
    transition: all 0.3s ease 0.1s;
    cursor: pointer;
}

.product-card:hover .quick-view-btn {
    transform: translateY(0);
    opacity: 1;
}

.quick-view-btn:hover {
    background: var(--secondary-color);
    transform: scale(1.05);
}

/* Disabled state for filters */
.color-check.disabled, .size-check.disabled {
    opacity: 0.4;
    cursor: not-allowed;
    pointer-events: none;
}

/* No results message */
.no-results {
    text-align: center;
    padding: 40px 20px;
    color: #666;
    font-size: 16px;
    background: #f9f9f9;
    border-radius: 4px;
    margin: 20px 0;
}

.no-results i {
    font-size: 24px;
    color: #999;
    margin-bottom: 10px;
    display: block;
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
    border-radius: 4px;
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

/* Floating Cart Button with Hover Animation */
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

/* Cart Items Animation */
.cart-item {
    display: flex;
    align-items: center;
    padding: 10px;
    border-bottom: 1px solid #eee;
    background-color: #fff;
    transition: all 0.3s ease;
    transform-origin: center;
    animation: fadeIn 0.3s ease-out;
    border-radius: 6px;
    margin-bottom: 8px;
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
    width: 60px;
    height: 60px;
    object-fit: cover;
    margin-right: 10px;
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
    
    .product-actions {
        flex-direction: column;
    }
}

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

/* Add pagination styles */
.pagination-container {
    margin-top: 30px;
    text-align: center;
}

.pagination {
    display: inline-flex;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 8px;
}

.pagination li {
    display: inline-block;
}

.pagination li a,
.pagination li span {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    text-decoration: none;
    color: var(--primary-color);
    background: white;
    border: 2px solid var(--primary-color);
    border-radius: 50%;
    transition: all 0.3s ease;
    font-weight: 500;
}

.pagination li a:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(55, 79, 139, 0.2);
}

.pagination li.active a {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(55, 79, 139, 0.2);
}

.pagination li.disabled span {
    color: #999;
    cursor: not-allowed;
    border-color: #ddd;
    background: #f5f5f5;
}

/* Special styling for prev/next buttons */
.pagination li:first-child a,
.pagination li:last-child a {
    font-size: 18px;
    font-weight: bold;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .pagination li a,
    .pagination li span {
        width: 35px;
        height: 35px;
        font-size: 14px;
    }
    
    .pagination {
        gap: 5px;
    }
}

/* Update price filter styles */
.price-input input {
    width: 100%;
    padding: 8px 8px 8px 45px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    transition: all 0.2s ease;
}

.price-input input:focus {
    border-color: var(--primary-color);
    outline: none;
    box-shadow: 0 0 0 2px rgba(55, 79, 139, 0.1);
}

#price-range {
    margin: 10px 0;
    background: #eee;
    border: none;
    height: 4px;
    border-radius: 2px;
}

#price-range .ui-slider-range {
    background: var(--primary-color);
}

#price-range .ui-slider-handle {
    width: 16px;
    height: 16px;
    border: none;
    background: var(--primary-color);
    border-radius: 50%;
    cursor: pointer;
    top: -6px;
    box-shadow: 0 2px 4px rgba(55, 79, 139, 0.3);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let cart = JSON.parse(localStorage.getItem('storeCart')) || [];
    const cartModal = document.getElementById('cartModal');
    const closeBtn = document.querySelector('.cart-close');
    const continueShoppingBtn = document.getElementById('continueShoppingBtn');
    const viewCartBtn = document.getElementById('viewCartBtn');
    
    // Initial update
    updateCartCount();
    
    // Quick View Button Functionality
    document.querySelectorAll('.quick-view-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.id;
            
            // Show loading animation
            const quickView = this.closest('.quick-view');
            this.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Loading...';
            
            // Redirect to product page
            setTimeout(() => {
                window.location.href = 'product.php?id=' + productId;
            }, 500);
        });
    });
    
    // Add hover effect to product cards
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.zIndex = '5';
        });
        
        card.addEventListener('mouseleave', function() {
            setTimeout(() => {
                this.style.zIndex = '1';
            }, 300);
        });
    });
    
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', function() {
            const item = {
                id: this.dataset.id,
                name: this.dataset.name,
                price: parseFloat(this.dataset.price),
                image: this.dataset.image,
                quantity: 1
            };
            
            const existingItem = cart.find(cartItem => cartItem.id === item.id);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push(item);
            }
            
            saveCart();
            updateCartDisplay();
            updateCartCount();
            
            // Show cart with animation
            cartModal.style.display = 'block';
            document.querySelector('.cart-modal-content').style.animation = 'slideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
            
            // Add animation to newly added item
            setTimeout(() => {
                const items = document.querySelectorAll('.cart-item');
                if (items.length > 0) {
                    const lastItem = items[items.length - 1];
                    lastItem.style.animation = 'fadeIn 0.3s ease-out';
                }
            }, 100);
        });
    });
    
    // View cart button click
    viewCartBtn.addEventListener('click', function() {
        cartModal.style.display = 'block';
        document.querySelector('.cart-modal-content').style.animation = 'slideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
    });
    
    // Close modal when clicking on X
    closeBtn.addEventListener('click', function() {
        closeCartModal();
    });
    
    // Close modal when clicking continue shopping
    continueShoppingBtn.addEventListener('click', function() {
        closeCartModal();
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === cartModal) {
            closeCartModal();
        }
    });
    
    // Close cart modal with animation
    function closeCartModal() {
        const modalContent = document.querySelector('.cart-modal-content');
        modalContent.style.animation = 'slideIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) reverse';
        
        setTimeout(() => {
            cartModal.style.display = 'none';
            modalContent.style.animation = '';
        }, 280);
    }
    
    // Update cart display
    function updateCartDisplay() {
        const cartItems = document.getElementById('cartItems');
        const cartTotal = document.getElementById('cartTotal');
        let total = 0;
        
        if (cart.length === 0) {
            cartItems.innerHTML = '<div class="empty-cart-message">Your cart is empty</div>';
            cartTotal.textContent = '0.00';
            return;
        }
        
        cartItems.innerHTML = '';
        
        cart.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            
            const cartItem = document.createElement('div');
            cartItem.className = 'cart-item';
            cartItem.style.animationDelay = (index * 0.05) + 's';
            cartItem.innerHTML = `
                <img src="${item.image}" class="cart-item-image" alt="${item.name}">
                <div class="cart-item-details">
                    <div class="cart-item-title">${item.name}</div>
                    <div class="cart-item-price">EGP ${item.price.toFixed(2)} x ${item.quantity}</div>
                    <div class="cart-item-quantity">
                        <button class="decrease-qty" data-id="${item.id}">-</button>
                        <input type="number" value="${item.quantity}" min="1" data-id="${item.id}" class="qty-input">
                        <button class="increase-qty" data-id="${item.id}">+</button>
                        <button class="cart-item-remove" data-id="${item.id}" title="Remove item">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            
            cartItems.appendChild(cartItem);
        });
        
        cartTotal.textContent = total.toFixed(2);
        
        // Add quantity change functionality
        document.querySelectorAll('.decrease-qty').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.dataset.id;
                const item = cart.find(item => item.id === itemId);
                if (item && item.quantity > 1) {
                    item.quantity--;
                    saveCart();
                    updateCartDisplay();
                    updateCartCount();
                }
            });
        });
        
        document.querySelectorAll('.increase-qty').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.dataset.id;
                const item = cart.find(item => item.id === itemId);
                if (item) {
                    item.quantity++;
                    saveCart();
                    updateCartDisplay();
                    updateCartCount();
                }
            });
        });
        
        document.querySelectorAll('.qty-input').forEach(input => {
            input.addEventListener('change', function() {
                const itemId = this.dataset.id;
                const qty = parseInt(this.value);
                if (qty > 0) {
                    const item = cart.find(item => item.id === itemId);
                    if (item) {
                        item.quantity = qty;
                        saveCart();
                        updateCartDisplay();
                        updateCartCount();
                    }
                }
            });
        });
        
        // Add remove functionality with animation
        document.querySelectorAll('.cart-item-remove').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.dataset.id;
                const itemElement = this.closest('.cart-item');
                
                // Animate removal
                itemElement.style.animation = 'fadeIn 0.3s ease-out reverse';
                setTimeout(() => {
                    cart = cart.filter(item => item.id !== itemId);
                    saveCart();
                    updateCartDisplay();
                    updateCartCount();
                }, 280);
            });
        });
    }
    
    // Update cart count
    function updateCartCount() {
        const count = cart.reduce((total, item) => total + item.quantity, 0);
        const cartCount = document.getElementById('cartCount');
        cartCount.textContent = count;
        
        if (count > 0) {
            cartCount.style.display = 'block';
            viewCartBtn.style.display = 'flex';
            
            // Add bounce animation if count increases
            cartCount.classList.add('bounce');
            setTimeout(() => {
                cartCount.classList.remove('bounce');
            }, 500);
        } else {
            cartCount.style.display = 'none';
            viewCartBtn.style.display = 'none';
        }
    }
    
    // Save cart to localStorage
    function saveCart() {
        localStorage.setItem('storeCart', JSON.stringify(cart));
    }
    
    // Add keyframe animation for bounce
    const style = document.createElement('style');
    style.textContent = `
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translate(25%, -25%);}
            40% {transform: translate(25%, -45%);}
            60% {transform: translate(25%, -35%);}
        }
        .bounce {
            animation: bounce 0.5s ease;
        }
    `;
    document.head.appendChild(style);
    
    const minPriceInput = document.getElementById('minPrice');
    const maxPriceInput = document.getElementById('maxPrice');
    const clearFiltersBtn = document.getElementById('clearFilters');
    
    // Initialize price range slider with dynamic values
    const minPrice = <?php echo $min_price; ?>;
    const maxPrice = <?php echo $max_price; ?>;
    
    // Set initial values for inputs
    minPriceInput.value = minPrice;
    maxPriceInput.value = maxPrice;
    
    $("#price-range").slider({
        range: true,
        min: minPrice,
        max: maxPrice,
        values: [minPrice, maxPrice],
        slide: function(event, ui) {
            minPriceInput.value = ui.values[0];
            maxPriceInput.value = ui.values[1];
            filterItems();
        }
    });

    // Add event listeners for price inputs
    minPriceInput.addEventListener('change', updatePriceFilter);
    maxPriceInput.addEventListener('change', updatePriceFilter);

    // Add event listeners for category radio buttons
    document.querySelectorAll('.category-option input').forEach(radio => {
        radio.addEventListener('change', function() {
            const categoryId = this.value;
            // Store current filter state in session storage
            const currentFilters = {
                minPrice: minPriceInput.value,
                maxPrice: maxPriceInput.value,
                colors: getSelectedValues('#colorFilters input:checked'),
                sizes: getSelectedValues('#sizeFilters input:checked')
            };
            sessionStorage.setItem('storeFilters', JSON.stringify(currentFilters));
            
            // Navigate to new category
            window.location.href = categoryId ? `store.php?category=${categoryId}` : 'store.php';
        });
    });

    // Add event listeners for filters
    document.querySelectorAll('#colorFilters input:not([disabled]), #sizeFilters input:not([disabled])').forEach(input => {
        input.addEventListener('change', filterItems);
    });

    // Clear filters function
    clearFiltersBtn.addEventListener('click', function() {
        // Reset price range
        minPriceInput.value = minPrice;
        maxPriceInput.value = maxPrice;
        $("#price-range").slider("values", [minPrice, maxPrice]);

        // Uncheck all color and size filters
        document.querySelectorAll('#colorFilters input:not([disabled]), #sizeFilters input:not([disabled])').forEach(input => {
            input.checked = false;
        });

        // Clear session storage
        sessionStorage.removeItem('storeFilters');

        // Reset category if not on the main page
        if (window.location.search.includes('category')) {
            window.location.href = 'store.php';
            return;
        }

        // Apply the filter reset
        filterItems();
    });

    function updatePriceFilter() {
        const min = parseFloat(minPriceInput.value) || minPrice;
        const max = parseFloat(maxPriceInput.value) || maxPrice;
        
        $("#price-range").slider("values", [min, max]);
        filterItems();
    }

    function getSelectedValues(selector) {
        return Array.from(document.querySelectorAll(selector)).map(input => input.value);
    }

    function filterItems() {
        const minPrice = parseFloat(minPriceInput.value) || 0;
        const maxPrice = parseFloat(maxPriceInput.value) || Infinity;
        const selectedColors = Array.from(document.querySelectorAll('#colorFilters input:checked')).map(input => input.value);

        let visibleItems = 0;
        document.querySelectorAll('.product-card').forEach(item => {
            const price = parseFloat(item.dataset.price);
            const itemColor = item.dataset.color ? item.dataset.color.toLowerCase() : '';
            
            const inPriceRange = price >= minPrice && price <= maxPrice;
            const colorMatch = selectedColors.length === 0 || selectedColors.includes(itemColor);

            if (inPriceRange && colorMatch) {
                item.closest('.col-md-4').style.display = '';
                visibleItems++;
            } else {
                item.closest('.col-md-4').style.display = 'none';
            }
        });

        // Show/hide no results message
        let noResultsMsg = document.querySelector('.no-results');
        if (visibleItems === 0) {
            if (!noResultsMsg) {
                noResultsMsg = document.createElement('div');
                noResultsMsg.className = 'no-results';
                noResultsMsg.innerHTML = `
                    <i class="fa fa-search"></i>
                    <p>No items match your filters</p>
                    <button class="clear-filters" onclick="document.getElementById('clearFilters').click()">
                        Clear Filters
                    </button>
                `;
                const storeContainer = document.querySelector('.products-grid');
                storeContainer.insertBefore(noResultsMsg, storeContainer.firstChild);
            }
        } else if (noResultsMsg) {
            noResultsMsg.remove();
        }

        // Save current filter state
        const currentFilters = {
            minPrice: minPriceInput.value,
            maxPrice: maxPriceInput.value,
            colors: selectedColors
        };
        sessionStorage.setItem('storeFilters', JSON.stringify(currentFilters));
    }

    // Initialize filters if there are saved filters
    const savedFilters = JSON.parse(sessionStorage.getItem('storeFilters'));
    if (savedFilters) {
        // Restore price range
        minPriceInput.value = savedFilters.minPrice;
        maxPriceInput.value = savedFilters.maxPrice;
        $("#price-range").slider("values", [savedFilters.minPrice, savedFilters.maxPrice]);

        // Restore color selections
        savedFilters.colors.forEach(color => {
            const input = document.querySelector(`#colorFilters input[value="${color}"]:not([disabled])`);
            if (input) input.checked = true;
        });

        filterItems();
    }
    
    // Check for order success message
    const orderSuccessMessage = sessionStorage.getItem('orderSuccess');
    if (orderSuccessMessage) {
        const successMsg = document.getElementById('orderSuccessMessage');
        const successText = document.getElementById('orderSuccessText');
        
        successText.textContent = orderSuccessMessage;
        successMsg.style.display = 'flex';
        
        // Remove message from session storage to prevent showing it again on refresh
        sessionStorage.removeItem('orderSuccess');
        
        // Add event listener to close button
        document.querySelector('.close-notification').addEventListener('click', function() {
            successMsg.style.display = 'none';
        });
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            successMsg.style.animation = 'slideUp 0.5s ease-out forwards';
            setTimeout(() => {
                successMsg.style.display = 'none';
            }, 500);
        }, 5000);
    }
});
</script>