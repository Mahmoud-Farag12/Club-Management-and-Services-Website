<?php
include_once 'config/database.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to place an order']);
    exit;
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data received']);
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Start transaction
    $conn->beginTransaction();
    
    // Calculate total amount
    $total_amount = 0;
    foreach ($data as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }
    
    // Generate order number
    $order_number = 'ORD-' . uniqid();
    
    // Create order
    $order_query = "INSERT INTO orders (order_number, user_id, total_price, status, payment_status, payment_method, order_date) 
                    VALUES (:order_number, :user_id, :total_price, 'pending', 'pending', 'credit_card', NOW())";
    $order_stmt = $conn->prepare($order_query);
    $order_stmt->bindParam(':order_number', $order_number);
    $order_stmt->bindParam(':user_id', $_SESSION['user_id']);
    $order_stmt->bindParam(':total_price', $total_amount);
    $order_stmt->execute();
    
    $order_id = $conn->lastInsertId();
    
    // Create order details
    $details_query = "INSERT INTO order_details (order_id, merchandise_id, quantity, price_at_purchase) 
                      VALUES (:order_id, :merchandise_id, :quantity, :price)";
    $details_stmt = $conn->prepare($details_query);
    
    foreach ($data as $item) {
        $details_stmt->bindParam(':order_id', $order_id);
        $details_stmt->bindParam(':merchandise_id', $item['id']);
        $details_stmt->bindParam(':quantity', $item['quantity']);
        $details_stmt->bindParam(':price', $item['price']);
        $details_stmt->execute();
    }
    
    // Create merchandise payment record
    $payment_query = "INSERT INTO merchandise_payments (order_id, merchandise_id, user_id, amount, method, status, created_at) 
                      VALUES (:order_id, :merchandise_id, :user_id, :amount, 'credit_card', 'pending', NOW())";
    $payment_stmt = $conn->prepare($payment_query);
    
    foreach ($data as $item) {
        $item_total = $item['price'] * $item['quantity'];
        $payment_stmt->bindParam(':order_id', $order_id);
        $payment_stmt->bindParam(':merchandise_id', $item['id']);
        $payment_stmt->bindParam(':user_id', $_SESSION['user_id']);
        $payment_stmt->bindParam(':amount', $item_total);
        $payment_stmt->execute();
    }
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => 'Order placed successfully', 'order_id' => $order_id]);
    
} catch (Exception $e) {
    // Rollback transaction on error
    if (isset($conn)) {
        $conn->rollBack();
    }
    echo json_encode(['success' => false, 'message' => 'Error processing order: ' . $e->getMessage()]);
}
?> 