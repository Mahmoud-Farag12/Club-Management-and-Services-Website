<?php
include_once 'shared/head.php';
include_once 'shared/header.php';
include_once 'vendor/env.php';
include_once 'config/database.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize database connection
$db = new Database();
$connect = $db->getConnection();

// Function to generate unique order number
function generateOrderNumber() {
    return 'ORD-' . date('YmdHis') . '-' . substr(md5(uniqid()), 0, 6);
}

// Process the order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Verify user is logged in
        if (!isset($_SESSION['user_id'])) {
            throw new Exception("You must be logged in to complete your order.");
        }

        $connect->beginTransaction();

        // Get all form data with validation
        $user_id = $_SESSION['user_id'];
        $customer_name = $_POST['customer_name'];
        $customer_email = $_POST['customer_email'];
        $customer_phone = $_POST['customer_phone'];
        $address_line1 = $_POST['address_line1'];
        $address_line2 = $_POST['address_line2'] ?? '';
        $city = $_POST['city'];
        $state = $_POST['state'] ?? '';
        $zip = $_POST['zip'];
        $country = $_POST['country'];
        $totalAmount = filter_var($_POST['total_amount'], FILTER_VALIDATE_FLOAT);
        $cart = isset($_POST['cart']) ? json_decode($_POST['cart'], true) : [];

        // Validate inputs
        if ($totalAmount === false || $totalAmount <= 0) {
            throw new Exception("Invalid total amount");
        }

        if (empty($cart)) {
            throw new Exception("Your cart is empty");
        }

        // Create order
        $orderNumber = generateOrderNumber();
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
            'pending', 
            :total_price, 
            'pending', 
            'cash'
        )";
        
        $orderStmt = $connect->prepare($orderQuery);
        $orderStmt->execute([
            ':order_number' => $orderNumber,
            ':user_id' => $user_id,
            ':total_price' => $totalAmount
        ]);
        
        if ($orderStmt->rowCount() === 0) {
            throw new Exception("Failed to create order");
        }

        $orderId = $connect->lastInsertId();

        // Save billing details to the new table
        $billingQuery = "INSERT INTO order_billing_details (
            order_id,
            user_id,
            customer_name,
            customer_email,
            customer_phone,
            address_line1,
            address_line2,
            city,
            state,
            zip,
            country
        ) VALUES (
            :order_id,
            :user_id,
            :customer_name,
            :customer_email,
            :customer_phone,
            :address_line1,
            :address_line2,
            :city,
            :state,
            :zip,
            :country
        )";
        
        $billingStmt = $connect->prepare($billingQuery);
        $billingStmt->execute([
            ':order_id' => $orderId,
            ':user_id' => $user_id,
            ':customer_name' => $customer_name,
            ':customer_email' => $customer_email,
            ':customer_phone' => $customer_phone,
            ':address_line1' => $address_line1,
            ':address_line2' => $address_line2,
            ':city' => $city,
            ':state' => $state,
            ':zip' => $zip,
            ':country' => $country
        ]);

        // Insert order details and process each item
        foreach ($cart as $item) {
            // Validate cart item
            if (!isset($item['id'], $item['quantity'], $item['price'])) {
                throw new Exception("Invalid cart item format");
            }

            $merchandise_id = (int)$item['id'];
            $quantity = (int)$item['quantity'];
            $price = (float)$item['price'];

            // Check stock availability
            $stockCheck = $connect->prepare("SELECT quantity FROM merchandise WHERE id = :id FOR UPDATE");
            $stockCheck->execute([':id' => $merchandise_id]);
            $currentStock = $stockCheck->fetchColumn();

            if ($currentStock === false) {
                throw new Exception("Product not found");
            }

            if ($currentStock < $quantity) {
                throw new Exception("Insufficient stock for product ID: $merchandise_id");
            }

            // Insert order detail
            $detailQuery = "INSERT INTO order_details (order_id, merchandise_id, quantity, price_at_purchase, subtotal)
                          VALUES (:order_id, :merchandise_id, :quantity, :price, :subtotal)";
            $subtotal = $price * $quantity;
            
            $detailStmt = $connect->prepare($detailQuery);
            $detailStmt->execute([
                ':order_id' => $orderId,
                ':merchandise_id' => $merchandise_id,
                ':quantity' => $quantity,
                ':price' => $price,
                ':subtotal' => $subtotal
            ]);

            // Create payment record
            $paymentQuery = "INSERT INTO merchandise_payments (order_id, merchandise_id, user_id, amount, method, status, created_at)
                            VALUES (:order_id, :merchandise_id, :user_id, :amount, 'cash', 'pending', NOW())";
            $paymentStmt = $connect->prepare($paymentQuery);
            $paymentStmt->execute([
                ':order_id' => $orderId,
                ':merchandise_id' => $merchandise_id,
                ':user_id' => $user_id,
                ':amount' => $subtotal
            ]);

            // Update merchandise stock
            $updateStockQuery = "UPDATE merchandise SET quantity = quantity - :quantity WHERE id = :id";
            $updateStockStmt = $connect->prepare($updateStockQuery);
            $updateStockStmt->execute([
                ':quantity' => $quantity,
                ':id' => $merchandise_id
            ]);
        }

        $connect->commit();
        
        // Clear cart and set success message
        unset($_SESSION['cart']);
        
        // Store detailed order success info in session
        $_SESSION['order_success'] = true;
        $_SESSION['order_number'] = $orderNumber;
        $_SESSION['checkout_success'] = "Your order #$orderNumber has been placed successfully!";
        
        // Clear cart in localStorage through JavaScript and redirect with better notification
        echo '<script>
            localStorage.removeItem("storeCart");
            sessionStorage.setItem("orderSuccess", "Order #'.$orderNumber.' placed successfully! Thank you for your purchase.");
            window.location.href = "checkout.php";
        </script>';
        exit;

    } catch (Exception $e) {
        if ($connect->inTransaction()) {
            $connect->rollBack();
        }
        $error = $e->getMessage();
        error_log("Checkout Error: " . $e->getMessage());
    }
}

// Check for success message in URL parameter (alternative approach)
$success_message = '';
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success_message = "Your order has been placed successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Club Management</title>
    <?php include_once 'shared/head.php'; ?>
    <style>
        .alert-success {
            animation: fadeIn 0.5s, fadeOut 0.5s 4.5s forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        /* Order Summary Styles */
        .order-summary {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 30px;
            position: sticky;
            top: 20px;
            transition: all 0.3s ease;
        }

        .order-summary:hover {
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
        }

        .order-summary h3 {
            color: #1a1a1a;
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            letter-spacing: -0.5px;
        }

        .order-item {
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            background: #f8f8f8;
            position: relative;
        }

        .order-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .order-item-image:hover img {
            transform: scale(1.05);
        }

        .order-item-details {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .order-item-title {
            font-weight: 600;
            color: #1a1a1a;
            font-size: 1.1rem;
            line-height: 1.4;
        }

        .order-item-meta {
            display: flex;
            flex-direction: column;
            gap: 0;
            color: #666;
            font-size: 0.95rem;
        }

        .order-item-quantity {
            display: flex;
            align-items: center;
        }

        .order-item-price {
            font-weight: 600;
            color: #2c3e50;
            min-width: 80px;
            text-align: right;
        }

        .order-item-total {
            font-weight: 600;
            color: #2c3e50;
            text-align: right;
            margin-top: 5px;
            font-size: 1.1rem;
        }

        /* Delete Button Styles */
        .delete-item-btn {
            position: static;
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            padding: 2px 0;
            opacity: 0.6;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            margin-top: 2px;
            width: fit-content;
        }

        .delete-item-btn:hover {
            opacity: 1;
            color: #dc3545;
        }

        .delete-item-btn i {
            font-size: 1.1rem;
        }

        .delete-item-btn:hover + .order-item {
            background-color: #fff5f5;
        }

        /* Delete Confirmation Modal */
        .delete-confirmation-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .delete-confirmation-modal.active {
            display: flex;
        }

        .delete-confirmation-content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .delete-confirmation-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .delete-confirmation-buttons button {
            padding: 8px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .confirm-delete-btn {
            background: #dc3545;
            color: white;
        }

        .confirm-delete-btn:hover {
            background: #c82333;
        }

        .cancel-delete-btn {
            background: #f8f9fa;
            color: #333;
        }

        .cancel-delete-btn:hover {
            background: #e2e6ea;
        }

        .subtotal, .delivery-fee, .order-total {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 1.05rem;
        }

        .order-total {
            border-bottom: none;
            font-size: 1.3rem;
            color: #1a1a1a;
            margin-top: 15px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .delivery-fee {
            color: #666;
            font-size: 1rem;
        }

        #orderItems {
            max-height: 400px;
            overflow-y: auto;
            margin-bottom: 25px;
            padding-right: 10px;
        }

        /* Scrollbar styling */
        #orderItems::-webkit-scrollbar {
            width: 6px;
        }

        #orderItems::-webkit-scrollbar-track {
            background: #f8f8f8;
            border-radius: 3px;
        }

        #orderItems::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 3px;
            transition: background 0.3s ease;
        }

        #orderItems::-webkit-scrollbar-thumb:hover {
            background: #ccc;
        }

        /* Empty cart state */
        #orderItems:empty::before {
            content: 'Your cart is empty';
            display: block;
            text-align: center;
            color: #666;
            padding: 20px;
            font-style: italic;
        }

        /* Price formatting */
        .price-amount {
            font-family: 'SF Mono', 'Roboto Mono', monospace;
            letter-spacing: -0.5px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .order-summary {
                position: static;
                margin-top: 30px;
            }

            .order-item-image {
                width: 60px;
                height: 60px;
            }

            .order-item-title {
                font-size: 1rem;
            }

            .delete-item-btn {
                top: 10px;
                right: 0;
            }
        }

        /* Quantity Controls Styles */
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f8f8f8;
            padding: 4px 8px;
            border-radius: 6px;
            margin-right: 10px;
        }

        .quantity-btn {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 2px 8px;
            font-size: 1.1rem;
            line-height: 1;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 4px;
        }

        .quantity-btn:hover {
            background: #e9ecef;
            color: #333;
        }

        .quantity-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .quantity-input {
            width: 40px;
            text-align: center;
            border: none;
            background: none;
            font-size: 0.95rem;
            font-weight: 500;
            color: #333;
            padding: 0;
            -moz-appearance: textfield;
        }

        .quantity-input::-webkit-outer-spin-button,
        .quantity-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .quantity-input:focus {
            outline: none;
        }
    </style>
</head>
<body>
    <?php include_once 'shared/header.php'; ?>

    <!--BREADCRUMBS BEGIN-->
    <section class="image-header">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="info">
                        <div class="wrap">
                            <ul class="breadcrumbs">
                                <li><a href="index.php">Main</a>/</li>
                                <li>Checkout</li>
                            </ul>
                            <h1>Checkout</h1>
                        </div>
                    </div>
                </div>    
            </div>
        </div>
    </section>
    <!--BREADCRUMBS END-->

    <section class="checkout-wrap">
        <div class="container">
            <?php if (isset($_SESSION['checkout_success'])): ?>
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($_SESSION['checkout_success']); ?>
                    <?php unset($_SESSION['checkout_success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-7">
                    <div class="checkout-form">
                        <h3>Billing Details</h3>
                        <form id="checkoutForm" method="POST">
                            <input type="hidden" name="cart" id="cartData">
                            <input type="hidden" name="total_amount" id="totalAmount">
                            
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <div class="alert alert-warning">
                                    Please <a href="login.php?redirect=checkout.php">login</a> to complete your order.
                                </div>
                            <?php else: ?>
                                <?php
                                // Get user details if logged in
                                $userQuery = $connect->prepare("SELECT * FROM users WHERE id = ?");
                                $userQuery->execute([$_SESSION['user_id']]);
                                $user = $userQuery->fetch(PDO::FETCH_ASSOC);
                                ?>
                                
                                <div class="form-group">
                                    <label for="customer_name">Full Name *</label>
                                    <input type="text" class="form-control" id="customer_name" name="customer_name" 
                                           value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="customer_email">Email Address *</label>
                                    <input type="email" class="form-control" id="customer_email" name="customer_email" 
                                           value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="customer_phone">Phone Number *</label>
                                    <input type="tel" class="form-control" id="customer_phone" name="customer_phone" 
                                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="address_line1">Address line 1 *</label>
                                    <input type="text" class="form-control" id="address_line1" name="address_line1" 
                                           value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="address_line2">Address line 2</label>
                                    <input type="text" class="form-control" id="address_line2" name="address_line2">
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="city">City *</label>
                                            <input type="text" class="form-control" id="city" name="city" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="state">State/Province/Region</label>
                                            <input type="text" class="form-control" id="state" name="state">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="zip">ZIP/Postal code *</label>
                                            <input type="text" class="form-control" id="zip" name="zip" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="country">Country *</label>
                                            <input type="text" class="form-control" id="country" name="country" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="payment-methods">
                                    <h3>Payment Method</h3>
                                    <div class="payment-method-selection">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" checked disabled>
                                            <label class="form-check-label" for="cash">
                                                Cash on Delivery
                                            </label>
                                        </div>
                                    </div>

                                    <div id="cashForm" class="payment-form">
                                        <div class="cash-delivery-info">
                                            <p>You will pay in cash when your order is delivered.</p>
                                            <p>Additional delivery fee: 25 EGP</p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <button type="submit" class="btn place-order-btn">Place Order</button>
                        </form>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="order-summary">
                        <h3>Order Summary</h3>
                        <div id="orderItems"></div>
                        <div class="subtotal">
                            <span>Subtotal:</span>
                            <span>EGP <span id="subtotalAmount">0.00</span></span>
                        </div>
                        <div class="delivery-fee">
                            <span>Delivery Fee:</span>
                            <span>25.00 EGP</span>
                        </div>
                        <div class="order-total">
                            <strong>Total:</strong>
                            <strong>EGP <span id="orderTotal">0.00</span></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include_once 'shared/footer.php'; ?>
    <?php include_once 'shared/script.php'; ?>

    <!-- Add Delete Confirmation Modal -->
    <div class="delete-confirmation-modal" id="deleteConfirmationModal">
        <div class="delete-confirmation-content">
            <h4>Remove Item</h4>
            <p>Are you sure you want to remove this item from your cart?</p>
            <div class="delete-confirmation-buttons">
                <button class="cancel-delete-btn" id="cancelDelete">Cancel</button>
                <button class="confirm-delete-btn" id="confirmDelete">Remove</button>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get DOM elements
        const checkoutForm = document.getElementById('checkoutForm');
        const orderItemsContainer = document.getElementById('orderItems');
        const subtotalAmount = document.getElementById('subtotalAmount');
        const orderTotal = document.getElementById('orderTotal');
        const cartData = document.getElementById('cartData');
        const totalAmountInput = document.getElementById('totalAmount');
        const deleteConfirmationModal = document.getElementById('deleteConfirmationModal');
        const cancelDeleteBtn = document.getElementById('cancelDelete');
        const confirmDeleteBtn = document.getElementById('confirmDelete');

        // Get cart from localStorage
        let cart = JSON.parse(localStorage.getItem('storeCart')) || [];
        let itemToDelete = null;

        // Function to update order summary
        function updateOrderSummary() {
            orderItemsContainer.innerHTML = '';
            let subtotal = 0;

            if (cart.length === 0) {
                orderItemsContainer.innerHTML = '<p>Your cart is empty</p>';
                subtotalAmount.textContent = '0.00';
                orderTotal.textContent = '0.00';
                totalAmountInput.value = '0';
                return;
            }

            cart.forEach((item, index) => {
                // Validate item
                if (!item.id || !item.name || isNaN(item.price) || isNaN(item.quantity)) {
                    console.error('Invalid cart item:', item);
                    return;
                }
                
                const price = parseFloat(item.price);
                const quantity = parseInt(item.quantity);
                const itemTotal = price * quantity;
                subtotal += itemTotal;

                const itemElement = document.createElement('div');
                itemElement.className = 'order-item';
                itemElement.innerHTML = `
                    <div class="order-item-image">
                        <img src="${item.image || 'assets/images/placeholder.jpg'}" alt="${item.name}" onerror="this.src='assets/images/placeholder.jpg'">
                    </div>
                    <div class="order-item-details">
                        <div class="order-item-title">${item.name}</div>
                        <div class="order-item-meta">
                            <div class="order-item-quantity">
                                <div class="quantity-controls">
                                    <button class="quantity-btn decrease" data-index="${index}" ${quantity <= 1 ? 'disabled' : ''}>-</button>
                                    <input type="number" class="quantity-input" value="${quantity}" min="1" max="99" data-index="${index}">
                                    <button class="quantity-btn increase" data-index="${index}">+</button>
                                </div>
                                <div class="order-item-price">EGP ${price.toFixed(2)}</div>
                            </div>
                            <button class="delete-item-btn" data-index="${index}">
                                <i class="fas fa-trash-alt"></i>
                                <span>Remove</span>
                            </button>
                            <div class="order-item-total">EGP ${itemTotal.toFixed(2)}</div>
                        </div>
                    </div>
                `;
                orderItemsContainer.appendChild(itemElement);
            });

            // Calculate total with delivery fee
            const deliveryFee = 25;
            const total = subtotal + deliveryFee;

            // Update displayed amounts
            subtotalAmount.textContent = subtotal.toFixed(2);
            orderTotal.textContent = total.toFixed(2);
            
            // Update hidden inputs
            cartData.value = JSON.stringify(cart.map(item => ({
                id: parseInt(item.id),
                name: String(item.name),
                price: parseFloat(item.price),
                quantity: parseInt(item.quantity),
                image: item.image || ''
            })));
            totalAmountInput.value = total.toFixed(2);

            // Add event listeners to quantity controls
            document.querySelectorAll('.quantity-btn').forEach(btn => {
                btn.addEventListener('click', handleQuantityChange);
            });

            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', handleQuantityInput);
            });

            // Add event listeners to delete buttons
            document.querySelectorAll('.delete-item-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const index = parseInt(btn.dataset.index);
                    showDeleteConfirmation(index);
                });
            });
        }

        // Function to handle quantity button clicks
        function handleQuantityChange(e) {
            const index = parseInt(e.target.dataset.index);
            const isIncrease = e.target.classList.contains('increase');
            const currentQuantity = cart[index].quantity;

            if (isIncrease) {
                cart[index].quantity = currentQuantity + 1;
            } else {
                if (currentQuantity > 1) {
                    cart[index].quantity = currentQuantity - 1;
                }
            }

            // Update localStorage and UI
            localStorage.setItem('storeCart', JSON.stringify(cart));
            updateOrderSummary();
        }

        // Function to handle direct quantity input
        function handleQuantityInput(e) {
            const index = parseInt(e.target.dataset.index);
            let newQuantity = parseInt(e.target.value);

            // Validate input
            if (isNaN(newQuantity) || newQuantity < 1) {
                newQuantity = 1;
            } else if (newQuantity > 99) {
                newQuantity = 99;
            }

            cart[index].quantity = newQuantity;

            // Update localStorage and UI
            localStorage.setItem('storeCart', JSON.stringify(cart));
            updateOrderSummary();
        }

        // Function to show delete confirmation modal
        function showDeleteConfirmation(index) {
            itemToDelete = index;
            deleteConfirmationModal.classList.add('active');
        }

        // Function to hide delete confirmation modal
        function hideDeleteConfirmation() {
            deleteConfirmationModal.classList.remove('active');
            itemToDelete = null;
        }

        // Function to delete item from cart
        function deleteItem() {
            if (itemToDelete !== null) {
                cart.splice(itemToDelete, 1);
                localStorage.setItem('storeCart', JSON.stringify(cart));
                updateOrderSummary();
                hideDeleteConfirmation();
            }
        }

        // Event listeners for delete confirmation modal
        cancelDeleteBtn.addEventListener('click', hideDeleteConfirmation);
        confirmDeleteBtn.addEventListener('click', deleteItem);

        // Close modal when clicking outside
        deleteConfirmationModal.addEventListener('click', (e) => {
            if (e.target === deleteConfirmationModal) {
                hideDeleteConfirmation();
            }
        });

        // Handle form submission
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Check if cart is empty
            if (cart.length === 0) {
                alert('Your cart is empty. Please add items before checking out.');
                return;
            }

            // Validate required fields
            const requiredFields = [
                'customer_name', 'customer_email', 'customer_phone', 
                'address_line1', 'city', 'zip', 'country'
            ];
            
            let missingFields = [];
            requiredFields.forEach(field => {
                const input = checkoutForm.querySelector(`[name="${field}"]`);
                if (input && !input.value.trim()) {
                    missingFields.push(field.replace(/_/g, ' '));
                }
            });

            if (missingFields.length > 0) {
                alert(`Please fill in the following fields: ${missingFields.join(', ')}`);
                return;
            }

            // Validate email format
            const email = checkoutForm.querySelector('[name="customer_email"]').value;
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                alert('Please enter a valid email address');
                return;
            }

            // Disable submit button to prevent duplicate submissions
            const submitBtn = checkoutForm.querySelector('.place-order-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';

            // Submit the form
            checkoutForm.submit();
        });

        // Initialize order summary
        updateOrderSummary();
        
        // Auto-hide success message after 5 seconds
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.display = 'none';
            }, 5000);
        }
    });
    </script>
</body>
</html>