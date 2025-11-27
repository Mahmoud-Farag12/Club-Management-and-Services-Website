<?php
// Prevent any output before JSON response
error_reporting(0);
ini_set('display_errors', 0);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set JSON header
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

// Clear the cart
$_SESSION['cart'] = null;
unset($_SESSION['cart']);

// Send success response
echo json_encode([
    'success' => true,
    'message' => 'Cart cleared successfully',
    'cartCount' => 0
]);
exit;
?>
