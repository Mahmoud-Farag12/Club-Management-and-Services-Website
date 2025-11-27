<?php
include_once 'shared/head.php';
include_once 'shared/header.php';
include_once 'vendor/env.php';
include_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'cart.php';
    header('Location: login.php');
    exit;
}

// Handle checkout process
if (isset($_POST['checkout'])) {
    try {
        // Initialize database connection
        $db = new Database();
        $conn = $db->getConnection();
        
        // Start transaction
        $conn->beginTransaction();
        
        // Check if cart exists
        if (empty($_SESSION['cart']['items'])) {
            throw new Exception('Your cart is empty.');
        }
        
        $user_id = $_SESSION['user_id'];
        $restaurant_id = $_SESSION['cart']['restaurant_id'];
        $total_price = 0;
        
        // Calculate total price
        foreach ($_SESSION['cart']['items'] as $item) {
            $total_price += $item['price'] * $item['quantity'];
        }
        
        // Add service fee to the total price before saving to database
        $serviceFee = 10; // Define the service fee
        $total_price += $serviceFee; // Add service fee to the total
        
        // Insert into food_orders table
        $order_query = "INSERT INTO food_orders (user_id, restaurant_id, order_date, status, total_price) 
                        VALUES (:user_id, :restaurant_id, NOW(), 'pending', :total_price)";
        $order_stmt = $conn->prepare($order_query);
        $order_stmt->bindParam(':user_id', $user_id);
        $order_stmt->bindParam(':restaurant_id', $restaurant_id);
        $order_stmt->bindParam(':total_price', $total_price);
        $order_stmt->execute();
        
        $order_id = $conn->lastInsertId();
        
        // Insert order items if the table exists
        if ($order_id) {
            // Check if order_items table exists
            $check_table = $conn->query("SHOW TABLES LIKE 'order_items'");
            if ($check_table->rowCount() > 0) {
                // Insert each item into order_items
                $items_query = "INSERT INTO order_items (order_id, food_item_id, quantity, price) 
                                VALUES (:order_id, :food_item_id, :quantity, :price)";
                $items_stmt = $conn->prepare($items_query);
                
                foreach ($_SESSION['cart']['items'] as $item) {
                    $items_stmt->bindParam(':order_id', $order_id);
                    $items_stmt->bindParam(':food_item_id', $item['item_id']);
                    $items_stmt->bindParam(':quantity', $item['quantity']);
                    $items_stmt->bindParam(':price', $item['price']);
                    $items_stmt->execute();
                }
            }
        }
        
        // Commit the transaction
        $conn->commit();
        
        // Clear the cart
        unset($_SESSION['cart']);
        
        // Set success message
        $_SESSION['success_message'] = "Your order has been placed successfully!";
        
    } catch (Exception $e) {
        // Rollback on error
        if (isset($conn)) {
            $conn->rollBack();
        }
        
        // Set error message
        $_SESSION['error_message'] = "Error placing order: " . $e->getMessage();
    }
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        // Update quantities
        foreach ($_POST['quantity'] as $item_key => $quantity) {
            if (isset($_SESSION['cart']['items'][$item_key])) {
                $_SESSION['cart']['items'][$item_key]['quantity'] = max(1, (int)$quantity);
            }
        }
    } elseif (isset($_POST['remove_item'])) {
        // Remove item
        $item_key = $_POST['item_key'];
        if (isset($_SESSION['cart']['items'][$item_key])) {
            unset($_SESSION['cart']['items'][$item_key]);
        }
    } elseif (isset($_POST['clear_cart'])) {
        // Clear entire cart
        unset($_SESSION['cart']);
    }
}

// Calculate totals
$subtotal = 0;
$total = 0;

if (!empty($_SESSION['cart']['items'])) {
    foreach ($_SESSION['cart']['items'] as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $total = $subtotal;
}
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
                            <li>Shopping Cart</li>
                        </ul>
                        <h1>Shopping Cart</h1>
                    </div>
                </div>
            </div>	
        </div>
    </div>
</section>
<!--BREADCRUMBS END-->

<!--CART WRAP BEGIN-->
<section class="cart-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Your Shopping Cart</h4>
                
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success">
                        <?= $_SESSION['success_message'] ?>
                        <a href="food-court.php" class="btn btn-sm btn-success float-right">Continue Shopping</a>
                    </div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php elseif (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger">
                        <?= $_SESSION['error_message'] ?>
                        <a href="food-court.php">Continue shopping</a>
                    </div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php elseif (empty($_SESSION['cart']['items'])): ?>
                    <div class="alert alert-info">Your cart is empty. <a href="food-court.php">Continue shopping</a></div>
                <?php else: ?>
            </div>
            
            <div class="col-md-12 overflow-scroll">
                <form method="post">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th></th>
                                <th class="product">Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th class="total">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart']['items'] as $item_key => $item): ?>
                            <tr class="cart_item">
                                <td class="delete">
                                    <button type="submit" name="remove_item" class="btn btn-link">
                                        <i class="fa fa-close" aria-hidden="true"></i>
                                        <input type="hidden" name="item_key" value="<?= htmlspecialchars($item_key) ?>">
                                    </button>
                                </td>
                                <td class="name">
                                    <?php if (!empty($item['image'])): ?>
                                        <img class="product-image" src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                    <?php else: ?>
                                        <img class="product-image" src="<?= base_url('images/default-item.jpg') ?>" alt="Product">
                                    <?php endif; ?>
                                    <?= htmlspecialchars($item['name']) ?>
                                    <?php if (!empty($item['size_name'])): ?>
                                        <br><small>Size: <?= htmlspecialchars($item['size_name']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="cost"><?= number_format($item['price'], 2) ?> EGP</td>
                                <td class="quantity">
                                    <input type="number" name="quantity[<?= htmlspecialchars($item_key) ?>]" 
                                           value="<?= $item['quantity'] ?>" min="1" 
                                           class="quantity-input" 
                                           data-price="<?= $item['price'] ?>"
                                           onchange="updateSubtotal(this)">
                                </td>
                                <td class="total"><?= number_format($item['price'] * $item['quantity'], 2) ?> EGP</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div class="row">
                        <div class="col-md-8 col-md-offset-4 col-sm-6 col-sm-offset-6">
                            <div class="update-wrap">
                                <button type="submit" name="clear_cart" class="btn btn-danger" onclick="return confirm('Are you sure you want to clear your cart?')">Clear cart</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="col-md-4 col-sm-12">
                <div class="cart-total">
                    <h5>Cart Totals</h5>
                    <div class="delivery-list">
                        <div class="cart-total-info">
                            <div class="title">Subtotal</div>
                            <div class="price" id="subtotal"><?= number_format($subtotal, 2) ?> EGP</div>
                        </div>
                        <div class="cart-total-info">
                            <div class="title">Service Fee</div>
                            <div class="price">10.00 EGP</div>
                        </div>
                        <div class="cart-total-info">
                            <div class="title">Total</div>
                            <div class="price" id="total"><?= number_format($subtotal + 10, 2) ?> EGP</div>
                        </div>
                        <form method="post">
                            <button type="submit" name="checkout" class="proceed">
                                Proceed to checkout <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!--CART WRAP END-->

<script>
function updateSubtotal(input) {
    const quantity = parseInt(input.value) || 1;
    const price = parseFloat(input.dataset.price);
    const total = quantity * price;
    
    // Update the total cell in the same row
    const totalCell = input.closest('tr').querySelector('.total');
    totalCell.textContent = total.toFixed(2) + ' EGP';
    
    // Update cart totals
    updateCartTotals();
}

function updateCartTotals() {
    let subtotal = 0;
    const serviceFee = 10; // Fixed service fee
    
    // Calculate new subtotal
    document.querySelectorAll('.quantity-input').forEach(input => {
        const quantity = parseInt(input.value) || 1;
        const price = parseFloat(input.dataset.price);
        subtotal += quantity * price;
    });
    
    // Update subtotal and total displays
    document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' EGP';
    document.getElementById('total').textContent = (subtotal + serviceFee).toFixed(2) + ' EGP';
}

// Initialize cart totals on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartTotals();
});
</script>

<?php include_once 'shared/footer.php'; ?>
<?php include_once 'shared/script.php'; ?>

<style>
    .cart-table .cart_item {
        border-bottom: 15px solid transparent; /* Add a transparent border to create space */
        padding-bottom: 15px; /* Add padding below each item */
    }
    
    .cart-table tbody tr:last-child .delete, /* Target the last item's delete button */
    .cart-table tbody tr:last-child .name, /* Target the last item's name */
    .cart-table tbody tr:last-child .cost, /* Target the last item's cost */
    .cart-table tbody tr:last-child .quantity, /* Target the last item's quantity */
    .cart-table tbody tr:last-child .total { /* Target the last item's total */
        padding-bottom: 0; /* Remove padding from the last item to avoid extra space at the bottom */
    }
</style>

</body>
</html>