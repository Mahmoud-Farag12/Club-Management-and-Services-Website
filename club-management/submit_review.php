<?php
include_once 'vendor/env.php';
include_once 'config/database.php';
session_start();

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: store.php');
    exit;
}

// Get form data
$merchandise_id = isset($_POST['product_id']) ? $_POST['product_id'] : null;
$name = isset($_POST['name']) ? trim($_POST['name']) : null;
$email = isset($_POST['email']) ? trim($_POST['email']) : null;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : null;

// Validate required fields
if (!$merchandise_id || !$name || !$email || !$comment) {
    $_SESSION['review_error'] = 'All fields are required';
    header("Location: product.php?id=$merchandise_id");
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['review_error'] = 'Please enter a valid email address';
    header("Location: product.php?id=$merchandise_id");
    exit;
}

try {
    // Connect to database
    $db = new Database();
    $conn = $db->getConnection();
    
    // Check if product exists
    $check_query = "SELECT id FROM merchandise WHERE id = :id";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bindParam(':id', $merchandise_id);
    $check_stmt->execute();
    
    if (!$check_stmt->fetch()) {
        $_SESSION['review_error'] = 'Product not found';
        header('Location: store.php');
        exit;
    }
    
    // Insert review
    $insert_query = "INSERT INTO reviews (merchandise_id, name, email, comment, created_at) 
                    VALUES (:merchandise_id, :name, :email, :comment, NOW())";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bindParam(':merchandise_id', $merchandise_id);
    $insert_stmt->bindParam(':name', $name);
    $insert_stmt->bindParam(':email', $email);
    $insert_stmt->bindParam(':comment', $comment);
    $insert_stmt->execute();
    
    $_SESSION['review_success'] = 'Your review has been submitted successfully';
    
} catch (Exception $e) {
    $_SESSION['review_error'] = 'Error submitting review: ' . $e->getMessage();
}

// Redirect back to product page
header("Location: product.php?id=$merchandise_id");
exit;
?> 