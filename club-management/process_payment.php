<?php
header('Content-Type: application/json');
session_start();

// Enable error logging
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
error_log("Starting payment processing");

include_once 'vendor/env.php';

// Initialize response array
$response = [
    'success' => false,
    'message' => '',
    'order_number' => ''
];

try {
    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    error_log("Processing POST request");
    
    // Log received data for debugging
    error_log("POST data: " . json_encode($_POST, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    // Validate required fields
    $required_fields = ['customer_name', 'customer_email', 'customer_phone', 'address_line1', 'city', 'zip', 'country', 'cart', 'total_amount'];
    
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            error_log("Missing required field: {$field}, value: " . (isset($_POST[$field]) ? "'" . $_POST[$field] . "'" : "not set"));
            throw new Exception("Missing required field: {$field}");
        }
    }

    // Validate payment method
    if (!isset($_POST['payment_method']) || $_POST['payment_method'] !== 'cash') {
        error_log("Invalid payment method: " . ($_POST['payment_method'] ?? 'not set'));
        throw new Exception("Invalid payment method. Only cash payment is supported.");
    }

    // Initialize database connection
    $db = new Database();
    $connect = $db->getConnection();
    error_log("Database connection established");
    
    // Start transaction
    $connect->beginTransaction();
    error_log("Transaction started");

    // Further validate cart data
    $cart_raw = $_POST['cart'];
    error_log("Raw cart data: " . $cart_raw);

    // Decode cart data
    $cart = json_decode($cart_raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON error: " . json_last_error_msg() . " in data: " . substr($cart_raw, 0, 200));
        throw new Exception('Invalid cart data: ' . json_last_error_msg());
    }
    error_log("Cart data decoded: " . count($cart) . " items");

    // Validate cart has items
    if (empty($cart) || !is_array($cart)) {
        error_log("Cart is empty or not an array");
        throw new Exception('Your cart is empty. Please add items before checking out.');
    }

    // Get and validate user ID
    $userId = $_SESSION['user_id'] ?? ($_POST['user_id'] ?? 0);
    if (!$userId) {
        error_log("Missing user ID");
        throw new Exception('User ID is required. Please log in to proceed.');
    }
    error_log("Processing order for user ID: " . $userId);

    // Generate order number
    $orderNumber = 'ORD-' . date('Ymd') . '-' . substr(uniqid(), -5);
    error_log("Order number generated: " . $orderNumber);

    // Prepare billing address
    $addressParts = [
        trim($_POST['address_line1']),
        !empty($_POST['address_line2']) ? trim($_POST['address_line2']) : null,
        trim($_POST['city']),
        !empty($_POST['state']) ? trim($_POST['state']) : null,
        trim($_POST['zip']),
        trim($_POST['country'])
    ];

    // Filter out empty parts and join with newlines
    $billingAddress = implode("\n", array_filter($addressParts));
    error_log("Billing address prepared: " . $billingAddress);
    
    // Update user profile with latest address if user is logged in
    if ($userId > 0) {
        // Update user profile with latest address information
        $userUpdateQuery = "UPDATE users SET 
            address = :address
            WHERE id = :user_id";
        
        $userUpdateStmt = $connect->prepare($userUpdateQuery);
        $userUpdateStmt->execute([
            ':address' => $billingAddress,
            ':user_id' => $userId
        ]);
        error_log("User profile updated with billing address");
    }

    // Insert order into database
    $orderQuery = "INSERT INTO orders (
        order_number,
        user_id,
        order_date,
        status,
        total_price,
        payment_status,
        payment_method
    ) VALUES (
        :order_number,
        :user_id,
        NOW(),
        :status,
        :total_price,
        :payment_status,
        :payment_method
    )";

    $stmt = $connect->prepare($orderQuery);
    $stmt->execute([
        ':order_number' => $orderNumber,
        ':user_id' => $userId,
        ':status' => 'pending',
        ':total_price' => $_POST['total_amount'],
        ':payment_status' => 'pending',
        ':payment_method' => 'cash' // Only cash is supported based on the database schema
    ]);
    $orderId = $connect->lastInsertId();
    error_log("Order created with ID: " . $orderId);

    // Check if order_details table has a generated subtotal column
    $tableInfoQuery = "SHOW COLUMNS FROM order_details WHERE Field = 'subtotal'";
    $tableInfoStmt = $connect->prepare($tableInfoQuery);
    $tableInfoStmt->execute();
    $subtotalColumn = $tableInfoStmt->fetch(PDO::FETCH_ASSOC);
    
    $hasGeneratedSubtotal = false;
    if ($subtotalColumn && strpos($subtotalColumn['Extra'], 'GENERATED') !== false) {
        error_log("Subtotal column is GENERATED ALWAYS AS");
        $hasGeneratedSubtotal = true;
    }

    // Insert order items
    if ($hasGeneratedSubtotal) {
        $itemQuery = "INSERT INTO order_details (
            order_id,
            merchandise_id,
            quantity,
            price_at_purchase
        ) VALUES (
            :order_id,
            :merchandise_id,
            :quantity,
            :price_at_purchase
        )";
    } else {
        $itemQuery = "INSERT INTO order_details (
            order_id,
            merchandise_id,
            quantity,
            price_at_purchase,
            subtotal
        ) VALUES (
            :order_id,
            :merchandise_id,
            :quantity,
            :price_at_purchase,
            :subtotal
        )";
    }

    $itemStmt = $connect->prepare($itemQuery);

    // Prepare payments query
    $paymentQuery = "INSERT INTO merchandise_payments (
        order_id,
        merchandise_id,
        user_id,
        amount,
        method,
        status
    ) VALUES (
        :order_id,
        :merchandise_id,
        :user_id,
        :amount,
        :method,
        :status
    )";
    
    $paymentStmt = $connect->prepare($paymentQuery);

    foreach ($cart as $item) {
        // Calculate subtotal
        $subtotal = $item['price'] * $item['quantity'];
        
        // Insert order details
        if ($hasGeneratedSubtotal) {
            $itemStmt->execute([
                ':order_id' => $orderId,
                ':merchandise_id' => $item['id'],
                ':quantity' => $item['quantity'],
                ':price_at_purchase' => $item['price']
            ]);
        } else {
            $itemStmt->execute([
                ':order_id' => $orderId,
                ':merchandise_id' => $item['id'],
                ':quantity' => $item['quantity'],
                ':price_at_purchase' => $item['price'],
                ':subtotal' => $subtotal
            ]);
        }
        error_log("Order detail added for merchandise ID: " . $item['id']);
        
        // Create payment record for this merchandise item
        $paymentStmt->execute([
            ':order_id' => $orderId,
            ':merchandise_id' => $item['id'],
            ':user_id' => $userId,
            ':amount' => $subtotal,
            ':method' => 'cash',
            ':status' => 'pending'
        ]);
        error_log("Payment record created for merchandise ID: " . $item['id']);
    }

    // Process payment based on method
    switch ($_POST['payment_method']) {
        case 'cash':
            // For cash payment, status remains pending until delivery and payment
            $paymentStatus = 'pending';
            break;

        default:
            // Log attempt with unsupported payment method
            error_log("Unsupported payment method: " . $_POST['payment_method']);
            throw new Exception('Only cash payment is currently supported');
    }

    // Update payment status
    $updateQuery = "UPDATE orders SET payment_status = :payment_status WHERE id = :order_id";
    $updateStmt = $connect->prepare($updateQuery);
    $updateStmt->execute([
        ':payment_status' => $paymentStatus,
        ':order_id' => $orderId
    ]);
    error_log("Order payment status updated to: " . $paymentStatus);

    // Commit transaction
    $connect->commit();
    error_log("Transaction committed successfully");

    // Set success response
    $response['success'] = true;
    $response['message'] = 'Order placed successfully';
    $response['order_number'] = $orderNumber;
    error_log("Success response prepared");

} catch (Exception $e) {
    // Rollback transaction if started
    if (isset($connect) && $connect->inTransaction()) {
        $connect->rollBack();
        error_log("Transaction rolled back due to error");
    }

    error_log("Error in payment processing: " . $e->getMessage());
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

// Send response
error_log("Sending response: " . json_encode($response));
echo json_encode($response); 