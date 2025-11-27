<?php
include_once 'shared/head.php';
include_once 'shared/header.php';
include_once 'vendor/env.php';
include_once 'config/database.php';
require_member();

// User authentication check already handled by require_member()
$user_id = $_SESSION['user_id'];
$orders = [];
$message = '';

// Initialize database connection
$db = new Database();
$conn = $db->getConnection();

// Handle order cancellation
if (isset($_POST['cancel_order']) && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    
    try {
        // Verify the order belongs to this user and is in 'pending' status
        $stmt = $conn->prepare("
            SELECT id, status FROM food_orders 
            WHERE id = :order_id AND user_id = :user_id AND status = 'pending'
        ");
        $stmt->bindParam(':order_id', $order_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            // Update the order status to 'canceled'
            $update = $conn->prepare("
                UPDATE food_orders SET status = 'canceled' 
                WHERE id = :order_id
            ");
            $update->bindParam(':order_id', $order_id);
            
            if ($update->execute()) {
                $message = '<div class="alert alert-success">Order #' . $order_id . ' has been canceled successfully.</div>';
            } else {
                $message = '<div class="alert alert-danger">Failed to cancel order. Please try again.</div>';
            }
        } else {
            $message = '<div class="alert alert-warning">Order not found or cannot be canceled.</div>';
        }
    } catch (Exception $e) {
        $message = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        error_log("Error canceling order: " . $e->getMessage());
    }
}

// Get all food orders for the current user
try {
    $stmt = $conn->prepare("
        SELECT fo.id, fo.order_date, fo.status, fo.total_price, r.name as restaurant_name
        FROM food_orders fo
        JOIN restaurants r ON fo.restaurant_id = r.id
        WHERE fo.user_id = :user_id 
        ORDER BY fo.order_date DESC
    ");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error fetching orders: " . $e->getMessage());
}

// Get order details if a specific order is selected
$order_details = [];
$selected_order = null;
$selected_order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : null;

if ($selected_order_id) {
    try {
        // Verify the order belongs to the user and get order info
        $stmt = $conn->prepare("
            SELECT fo.*, r.name as restaurant_name 
            FROM food_orders fo
            JOIN restaurants r ON fo.restaurant_id = r.id
            WHERE fo.id = :order_id 
            AND fo.user_id = :user_id
            LIMIT 1
        ");
        $stmt->bindParam(':order_id', $selected_order_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $selected_order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($selected_order) {
            // First try to fetch specific order items from order_items table
            try {
                $stmt = $conn->prepare("
                    SELECT oi.order_id, oi.food_item_id, oi.quantity, oi.price as ordered_price,
                           fi.name, fi.image, fi.price as menu_price,
                           fis.size, fis.price as size_price
                    FROM order_items oi
                    JOIN food_items fi ON oi.food_item_id = fi.id
                    LEFT JOIN food_item_sizes fis ON (fi.id = fis.food_item_id AND oi.size_id = fis.id)
                    WHERE oi.order_id = :order_id
                ");
                $stmt->bindParam(':order_id', $selected_order_id);
                $stmt->execute();
                $order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // If no specific items found, fallback to a simpler display with just the order total
                if (empty($order_details)) {
                    $order_details = [
                        [
                            'name' => 'Order Items',
                            'price' => $selected_order['total_price'],
                            'quantity' => 1,
                            'image' => null
                        ]
                    ];
                }
            } catch (Exception $e) {
                error_log("Error fetching order items: " . $e->getMessage());
                // Fallback to basic order information
                $order_details = [
                    [
                        'name' => 'Order #' . $selected_order_id,
                        'price' => $selected_order['total_price'],
                        'quantity' => 1,
                        'image' => null
                    ]
                ];
            }
        }
    } catch (Exception $e) {
        error_log("Error fetching order details: " . $e->getMessage());
    }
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
                            <li>Food Order Tracking</li>
                        </ul>
                        <h1>My Food Orders</h1>
                    </div>
                </div>
            </div>	
        </div>
    </div>
</section>
<!--BREADCRUMBS END-->

<!--ORDER TRACKING BEGIN-->
<section class="order-tracking-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php if (!empty($message)): ?>
                    <?php echo $message; ?>
                <?php endif; ?>
                
                <div class="order-tracking">
                    <div class="row">
                        <!-- Order List Column -->
                        <div class="col-md-6">
                            <h4>MY FOOD ORDERS</h4>
                            <div class="order-list">
                                <?php if (empty($orders)): ?>
                                    <div class="alert alert-info">You haven't placed any food orders yet.</div>
                                <?php else: ?>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>ORDER #</th>
                                                <th>DATE</th>
                                                <th>RESTAURANT</th>
                                                <th>TOTAL</th>
                                                <th>STATUS</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($orders as $order): ?>
                                                <tr class="<?php echo $selected_order_id == $order['id'] ? 'active' : ''; ?>">
                                                    <td>#<?php echo $order['id']; ?></td>
                                                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                                    <td><?php echo htmlspecialchars($order['restaurant_name']); ?></td>
                                                    <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                                                    <td>
                                                        <span class="status-badge <?php echo strtolower($order['status']); ?>">
                                                            <?php echo ucfirst($order['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="food_order_track.php?order_id=<?php echo $order['id']; ?>" class="btn btn-xs btn-view">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Order Details Column -->
                        <div class="col-md-6">
                            <?php if ($selected_order): ?>
                                <h4>Order #<?php echo $selected_order_id; ?> Details</h4>
                                <div class="order-details">
                                    <div class="order-items">
                                        <?php 
                                        $subtotal = 0;
                                        foreach ($order_details as $item): 
                                            // Use ordered_price if available (this is what the customer actually paid)
                                            // Fallback to size_price, then to regular price
                                            $item_price = isset($item['ordered_price']) ? $item['ordered_price'] : 
                                                        (!empty($item['size_price']) ? $item['size_price'] : $item['price']);
                                            $item_total = $item_price * $item['quantity'];
                                            $subtotal += $item_total;
                                        ?>
                                            <div class="order-item">
                                                <div class="item-info">
                                                    <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                                    <div class="item-meta">
                                                        <span class="quantity">Qty: <?php echo $item['quantity']; ?></span>
                                                        <?php if (!empty($item['size'])): ?>
                                                        <span class="size">Size: <?php echo ucfirst($item['size']); ?></span>
                                                        <?php endif; ?>
                                                        <span class="price">Unit Price: $<?php echo number_format($item_price, 2); ?></span>
                                                    </div>
                                                </div>
                                                <div class="item-total">
                                                    $<?php echo number_format($item_total, 2); ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <div class="order-summary">
                                        <div class="summary-row">
                                            <span>Subtotal:</span>
                                            <span>$<?php echo number_format($subtotal, 2); ?></span>
                                        </div>
                                        <div class="summary-row total">
                                            <span>Total:</span>
                                            <span>$<?php echo number_format($selected_order['total_price'], 2); ?></span>
                                        </div>
                                        
                                        <?php if ($selected_order['status'] == 'pending'): ?>
                                        <div class="order-actions">
                                            <form method="post" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                                <input type="hidden" name="order_id" value="<?php echo $selected_order['id']; ?>">
                                                <button type="submit" name="cancel_order" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-times"></i> Cancel Order
                                                </button>
                                            </form>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="order-status-timeline">
                                        <h5>Order Status</h5>
                                        <div class="timeline">
                                            <div class="timeline-step <?php echo $selected_order['status'] == 'pending' ? 'active' : ($selected_order['status'] == 'completed' || $selected_order['status'] == 'canceled' ? 'completed' : ''); ?>">
                                                <div class="timeline-icon">
                                                    <i class="fa fa-clock-o"></i>
                                                </div>
                                                <div class="timeline-content">
                                                    <h6>Pending</h6>
                                                    <p>Order received</p>
                                                </div>
                                            </div>
                                            <div class="timeline-step <?php echo $selected_order['status'] == 'completed' ? 'active' : ''; ?>">
                                                <div class="timeline-icon">
                                                    <i class="fa fa-check"></i>
                                                </div>
                                                <div class="timeline-content">
                                                    <h6>Completed</h6>
                                                    <p>Order delivered successfully</p>
                                                </div>
                                            </div>
                                            <div class="timeline-step <?php echo $selected_order['status'] == 'canceled' ? 'active' : ''; ?>">
                                                <div class="timeline-icon">
                                                    <i class="fa fa-times"></i>
                                                </div>
                                                <div class="timeline-content">
                                                    <h6>Cancelled</h6>
                                                    <p>Order has been cancelled</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="order-placeholder">
                                    <i class="fa fa-search"></i>
                                    <h4>Select an order to view details</h4>
                                    <p>Click on any order from the list to see its details and current status.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--ORDER TRACKING END-->

<style>
    .order-tracking-wrap {
        padding: 50px 0;
    }
    
    h4 {
        font-weight: bold;
        margin-bottom: 20px;
        font-size: 22px;
    }
    
    .order-list {
        margin-bottom: 30px;
        background: #fff;
        border-radius: 5px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        padding: 25px;
        overflow: visible;
        height: auto;
    }
    
    .order-list table {
        width: 100%;
        table-layout: fixed;
    }
    
    .order-list th {
        background-color: #222;
        color: white;
        font-weight: bold;
        text-transform: uppercase;
        padding: 15px 6px;
    }
    
    .order-list td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 15px;
        padding: 12px 6px;
    }
    
    /* Column widths */
    .order-list th:nth-child(1), .order-list td:nth-child(1) { width: 15%; }
    .order-list th:nth-child(2), .order-list td:nth-child(2) { width: 25%; }
    .order-list th:nth-child(3), .order-list td:nth-child(3) { width: 25%; }
    .order-list th:nth-child(4), .order-list td:nth-child(4) { width: 15%; }
    .order-list th:nth-child(5), .order-list td:nth-child(5) { width: 15%; }
    .order-list th:nth-child(6), .order-list td:nth-child(6) { width: 10%; }
    
    .order-details {
        background: #fff;
        border-radius: 5px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        padding: 25px;
        height: 100%;
    }
    
    .status-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-badge.pending {
        background-color: #ffc107;
        color: #000;
    }
    
    .status-badge.completed {
        background-color: #28a745;
        color: #fff;
    }
    
    .status-badge.canceled {
        background-color: #dc3545;
        color: #fff;
    }
    
    .status-badge.preparing,
    .status-badge.on_the_way {
        background-color: #17a2b8;
        color: #fff;
    }
    
    .order-item {
        display: flex;
        border-bottom: 1px solid #eee;
        padding: 20px 0;
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .item-image {
        width: 80px;
        height: 80px;
        margin-right: 15px;
    }
    
    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 5px;
    }
    
    .item-info {
        flex: 1;
    }
    
    .item-info h5 {
        margin: 0 0 10px;
        font-size: 18px;
    }
    
    .item-meta {
        display: flex;
        flex-direction: column;
        color: #666;
        font-size: 16px;
    }
    
    .item-meta span {
        margin-bottom: 6px;
    }
    
    .item-total {
        font-weight: bold;
        display: flex;
        align-items: center;
        padding-left: 20px;
        font-size: 18px;
    }
    
    .order-summary {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    
    .summary-row.total {
        font-weight: bold;
        font-size: 18px;
        border-top: 1px solid #eee;
        padding-top: 10px;
        margin-top: 10px;
    }
    
    .order-actions {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px dashed #eee;
        text-align: right;
    }
    
    .timeline {
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
    }
    
    .timeline-step {
        position: relative;
        flex: 1;
        text-align: center;
        padding: 0 10px;
    }
    
    .timeline-step:not(:last-child):after {
        content: '';
        position: absolute;
        top: 25px;
        left: 50%;
        width: 100%;
        height: 2px;
        background-color: #ddd;
        z-index: 1;
    }
    
    .timeline-icon {
        background-color: #ddd;
        color: #555;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        position: relative;
        z-index: 2;
    }
    
    .timeline-step.active .timeline-icon,
    .timeline-step.completed .timeline-icon {
        background-color: #fe6f1f;
        color: #fff;
    }
    
    .timeline-content h6 {
        margin: 0 0 5px;
        font-weight: 600;
    }
    
    .timeline-content p {
        margin: 0;
        font-size: 12px;
        color: #666;
    }
    
    .order-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: #fff;
        border-radius: 5px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        padding: 50px 20px;
        height: 100%;
        min-height: 300px;
    }
    
    .order-placeholder i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 20px;
    }
    
    .btn-view {
        background-color: #fe6f1f;
        color: white;
        padding: 2px 5px;
        font-size: 11px;
    }
    
    .btn-view:hover {
        background-color: #e05e10;
        color: white;
    }
    
    tr.active {
        background-color: #fff8e1;
    }
</style>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>