<?php
include_once 'shared/head.php';
include_once 'shared/header.php';
include_once 'vendor/env.php';
require_member();

// Validate and get restaurant ID
$restaurant_id = isset($_GET['restaurant_id']) ? intval($_GET['restaurant_id']) : 0;
if ($restaurant_id <= 0) {
    header("Location: food-court.php");
    exit();
}

// Fetch restaurant details with prepared statement
$restaurant_query = "SELECT id, name, image, location FROM restaurants WHERE id = ?";
$stmt = mysqli_prepare($connect, $restaurant_query);
mysqli_stmt_bind_param($stmt, "i", $restaurant_id);
mysqli_stmt_execute($stmt);
$restaurant_result = mysqli_stmt_get_result($stmt);
$restaurant = mysqli_fetch_assoc($restaurant_result);

if (!$restaurant) {
    header("Location: food-court.php");
    exit();
}

// Fetch food items with sizes using prepared statement
$food_query = "
    SELECT fi.id, fi.name, fi.description, fi.image, 
           fis.id as size_id, fis.size, fis.price 
    FROM food_items fi
    LEFT JOIN food_item_sizes fis ON fi.id = fis.food_item_id
    WHERE fi.restaurant_id = ? AND fi.status = 'available'
    ORDER BY fi.id, fis.size
";
$stmt = mysqli_prepare($connect, $food_query);
mysqli_stmt_bind_param($stmt, "i", $restaurant_id);
mysqli_stmt_execute($stmt);
$food_result = mysqli_stmt_get_result($stmt);

// Group food items by item ID with their sizes
$menu_items = [];
while ($row = mysqli_fetch_assoc($food_result)) {
    if (!isset($menu_items[$row['id']])) {
        $menu_items[$row['id']] = [
            'name' => $row['name'],
            'description' => $row['description'],
            'image' => $row['image'],
            'sizes' => []
        ];
    }
    
    if ($row['size_id']) { // Only add size if it exists
        $menu_items[$row['id']]['sizes'][] = [
            'size_id' => $row['size_id'],
            'size' => $row['size'],
            'price' => $row['price']
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($restaurant['name']) ?> - Menu</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
        }
        
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                        url('<?= base_url('admin/app/restaurant/restaurants/uploads/' . htmlspecialchars($restaurant['image'])) ?>') center/cover no-repeat;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .menu-header {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .menu-header h1 {
            font-size: 36px;
            margin-bottom: 10px;
            color: #222;
        }
        
        .menu-header p {
            color: #666;
            font-size: 18px;
        }
        
        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .menu-item {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .menu-item-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .menu-item-content {
            padding: 20px;
        }
        
        .menu-item-title {
            font-size: 22px;
            margin-bottom: 10px;
            color: #222;
        }
        
        .menu-item-description {
            color: #666;
            margin-bottom: 15px;
            font-size: 15px;
            line-height: 1.5;
        }
        
        .size-options {
            margin-bottom: 15px;
        }
        
        .size-option {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .size-option:last-child {
            border-bottom: none;
        }
        
        .size-option label {
            display: flex;
            align-items: center;
            cursor: pointer;
            width: 100%;
        }
        
        .size-option input[type="radio"] {
            margin-right: 10px;
        }
        
        .size-name {
            font-weight: bold;
        }
        
        .size-price {
            color: #e67e22;
            font-weight: bold;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            margin-top: 15px;
        }
        
        .quantity-btn {
            background-color: #f0f0f0;
            border: none;
            width: 30px;
            height: 30px;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }
        
        .quantity-input {
            width: 50px;
            height: 30px;
            text-align: center;
            margin: 0 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .add-to-cart-btn {
            background-color: #e67e22;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        
        .add-to-cart-btn:hover {
            background-color: #d35400;
        }
        
        .cart-summary {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color:rgb(253, 202, 0,0.1);
            color: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            z-index: 1000;
        }
        
        .cart-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .clear-cart-btn, .view-cart-btn {
            background: none;
            border: none;
            color: white;
            padding: 5px 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: opacity 0.2s;
        }
        
        .clear-cart-btn {
            background-color: #e74c3c;
            border-radius: 5px;
        }
        
        .clear-cart-btn:hover, .view-cart-btn:hover {
            opacity: 0.8;
        }
        
        .cart-icon {
            margin-right: 10px;
            font-size: 20px;
        }
        
        .cart-count {
            background-color: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            margin-left: 10px;
        }
        
        .empty-menu {
            text-align: center;
            padding: 50px;
            color: #666;
            font-size: 18px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<div class="hero">
    <h1><?= htmlspecialchars($restaurant['name']) ?></h1>
</div>

<div class="container">
    <div class="menu-header">
        <h1>Our Menu</h1>
        <p><?= htmlspecialchars($restaurant['location']) ?></p>
    </div>

    <?php if (!empty($menu_items)): ?>
        <div class="menu-items">
            <?php foreach ($menu_items as $item_id => $item): ?>
                <div class="menu-item" data-item-id="<?= $item_id ?>">
                    <img src="<?= base_url('admin/app/restaurant/menu/uploads/' . htmlspecialchars($item['image'])) ?>" 
                         alt="<?= htmlspecialchars($item['name']) ?>" 
                         class="menu-item-image"
                         onerror="this.src='<?= base_url('images/default-food.jpg') ?>'">
                    
                    <div class="menu-item-content">
                        <h3 class="menu-item-title"><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="menu-item-description"><?= htmlspecialchars($item['description']) ?></p>
                        
                        <?php if (!empty($item['sizes'])): ?>
                            <div class="size-options">
                                <?php foreach ($item['sizes'] as $index => $size): ?>
                                    <div class="size-option">
                                        <label>
                                            <input type="radio" 
                                                   name="item_<?= $item_id ?>_size" 
                                                   value="<?= $size['size_id'] ?>" 
                                                   data-price="<?= $size['price'] ?>"
                                                   <?= $index === 0 ? 'checked' : '' ?>
                                                   required>
                                            <span class="size-name"><?= htmlspecialchars($size['size']) ?></span>
                                            <span class="size-price"><?= number_format($size['price'], 2) ?> EGP</span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="quantity-controls">
                            <button type="button" class="quantity-btn minus">-</button>
                            <input type="number" class="quantity-input" value="1" min="1">
                            <button type="button" class="quantity-btn plus">+</button>
                        </div>
                        
                        <button type="button" class="add-to-cart-btn">
                            Add to Cart
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-menu">
            <p>No menu items available at this time.</p>
            <a href="food-court.php" class="btn">Back to Restaurants</a>
        </div>
    <?php endif; ?>
</div>

<div class="cart-summary">
    <div class="cart-actions">
        <button onclick="window.location.href='cart.php'" class="view-cart-btn">
            <i class="fas fa-shopping-cart cart-icon"></i>
            <span class="cart-count" id="cart-count">0</span>
        </button>
    </div>
</div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Quantity controls
        document.querySelectorAll('.quantity-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const container = this.closest('.quantity-controls');
                const input = container.querySelector('.quantity-input');
                let value = parseInt(input.value) || 1;

                if (this.classList.contains('minus')) {
                    input.value = value > 1 ? value - 1 : 1;
                } else {
                    input.value = value + 1;
                }
            });
        });

        // Add to cart functionality
        document.querySelectorAll('.add-to-cart-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const menuItem = this.closest('.menu-item');
                const itemId = menuItem.dataset.itemId;
                const sizeInput = menuItem.querySelector('input[type="radio"]:checked');
                const quantityInput = menuItem.querySelector('.quantity-input');
                const itemName = menuItem.querySelector('.menu-item-title').textContent;
                const itemImage = menuItem.querySelector('.menu-item-image').src;
                
                // Get size details
                let sizeName = '';
                let price = 0;
                if (sizeInput) {
                    const sizeOption = sizeInput.closest('.size-option');
                    sizeName = sizeOption.querySelector('.size-name').textContent;
                    const priceText = sizeOption.querySelector('.size-price').textContent;
                    price = parseFloat(priceText.replace(/[^0-9.]/g, ''));
                }

                if (!sizeInput) {
                    alert('Please select a size');
                    return false;
                }

                const formData = new FormData();
                formData.append('restaurant_id', <?php echo json_encode($restaurant_id); ?>);
                formData.append('item_id', itemId);
                formData.append('size_id', sizeInput.value);
                formData.append('size_name', sizeName);
                formData.append('quantity', quantityInput.value);
                formData.append('item_name', itemName);
                formData.append('item_image', itemImage);
                formData.append('price', price);

                // AJAX request to add to cart
                fetch('add_to_cart.php', {
                    method: 'POST',
                    body: formData
                })
                .then(function(response) {
                    if (!response.ok) {
                        throw new Error('HTTP error! status: ' + response.status);
                    }
                    return response.json();
                })
                .then(function(data) {
                    if (data.success) {
                        updateCartCount(data.cartCount);
                        alert('Item added to cart!');
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(function(error) {
                    console.error('Error:', error);
                    alert('Error adding to cart: ' + error.message);
                });
            });
        });

        // Initialize cart count
        updateCartCount();
    });

    function clearCart() {
        if (!confirm('Are you sure you want to clear your cart?')) {
            return;
        }
        
        fetch('clear_cart.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartCount(0);
                    alert('Cart cleared successfully');
                }
            })
            .catch(error => {
                console.error('Error clearing cart:', error);
                alert('Error clearing cart');
            });
    }

    function updateCartCount(count) {
        var cartCountElement = document.getElementById('cart-count');
        if (typeof count === 'undefined') {
            // Fetch current cart count from server
            fetch('get_cart_count.php')
                .then(function(response) {
                    return response.json();
                })
                .then(function(data) {
                    cartCountElement.textContent = data.count || 0;
                })
                .catch(function(error) {
                    console.error('Error fetching cart count:', error);
                    cartCountElement.textContent = 0;
                });
        } else {
            cartCountElement.textContent = count;
        }
    }
</script>

<?php include_once 'shared/footer.php'; ?>
<?php include_once 'shared/script.php'; ?>
</body>
</html>