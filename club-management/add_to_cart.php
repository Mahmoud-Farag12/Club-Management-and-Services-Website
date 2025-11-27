<?php
// Prevent any output before JSON response
error_reporting(0);
ini_set('display_errors', 0);

// Buffer output to catch any errors
ob_start();

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set JSON header first
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

// Initialize response
$response = ['success' => false, 'message' => 'An error occurred', 'cartCount' => 0];

try {
    // Clear any existing output
    ob_clean();
    
    require_once 'vendor/env.php';
    
    if (!$connect) {
        throw new Exception(mysqli_connect_error());
    }
    
    // Verify database connection
    if (!isset($connect) || !$connect) {
        throw new Exception('Database connection failed');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Validate required fields
    $required = ['restaurant_id', 'item_id', 'size_id', 'size_name', 'quantity', 'item_name', 'price'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    $restaurant_id = (int)$_POST['restaurant_id'];
    $item_id = (int)$_POST['item_id'];
    $size_id = (int)$_POST['size_id'];
    $size_name = trim($_POST['size_name']);
    $quantity = (int)$_POST['quantity'];
    $item_name = trim($_POST['item_name']);
    $item_image = !empty($_POST['item_image']) ? trim($_POST['item_image']) : '';
    $price = (float)$_POST['price'];

    // Validate values
    if ($restaurant_id <= 0 || $item_id <= 0 || $size_id <= 0) {
        throw new Exception('Invalid ID values');
    }
    if ($quantity <= 0) {
        throw new Exception('Quantity must be at least 1');
    }
    if ($price <= 0) {
        throw new Exception('Invalid price');
    }

    // Initialize or validate cart
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [
            'restaurant_id' => $restaurant_id,
            'items' => []
        ];
    } elseif ($_SESSION['cart']['restaurant_id'] !== $restaurant_id) {
        throw new Exception('You can only order from one restaurant at a time. Clear your cart to order from this restaurant.');
    }

    // Create unique item key
    $item_key = "{$item_id}_{$size_id}";

    // Add or update item
    if (isset($_SESSION['cart']['items'][$item_key])) {
        $_SESSION['cart']['items'][$item_key]['quantity'] += $quantity;
    } else {
        $_SESSION['cart']['items'][$item_key] = [
            'item_id' => $item_id,
            'size_id' => $size_id,
            'size_name' => $size_name,
            'quantity' => $quantity,
            'name' => $item_name,
            'image' => $item_image,
            'price' => $price
        ];
    }

    // Calculate total items
    $totalItems = array_sum(array_column($_SESSION['cart']['items'], 'quantity'));

    $response = [
        'success' => true,
        'message' => 'Item added to cart',
        'cartCount' => $totalItems
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    error_log('Cart Error: ' . $e->getMessage());
}

// Clear any buffered output
while (ob_get_level()) {
    ob_end_clean();
}

// Send JSON response
echo json_encode($response);
exit;
?>