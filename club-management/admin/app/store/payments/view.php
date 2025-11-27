<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Validate order_id parameter
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    $_SESSION['error'] = "Invalid Order ID";
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['order_id']);

// Fetch the complete paid order details using prepared statement
$order_query = "SELECT 
    po.id as payment_id,
    po.order_id,
    o.order_number,
    po.total_price,
    po.payment_method,
    po.created_at as payment_date,
    u.name AS customer_name,
    u.email,
    u.phone,
    u.address,
    o.order_date,
    o.status as order_status
FROM paid_orders po
JOIN orders o ON po.order_id = o.id
LEFT JOIN users u ON po.user_id = u.id
WHERE po.id = ? LIMIT 1";

$stmt = mysqli_prepare($connect, $order_query);
if (!$stmt) {
    $_SESSION['error'] = "Database error: " . mysqli_error($connect);
    header("Location: index.php");
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$order_result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($order_result) == 0) {
    $_SESSION['error'] = "Order not found";
    header("Location: index.php");
    exit();
}

$order = mysqli_fetch_assoc($order_result);

// Fetch order items with merchandise details
$items_query = "SELECT 
    od.id as detail_id,
    m.name,
    m.sku,
    od.quantity,
    od.price_at_purchase as unit_price,
    od.subtotal,
    m.image
FROM order_details od
JOIN merchandise m ON od.merchandise_id = m.id
WHERE od.order_id = ?";

$stmt_items = mysqli_prepare($connect, $items_query);
mysqli_stmt_bind_param($stmt_items, "i", $order['order_id']);
mysqli_stmt_execute($stmt_items);
$order_items_result = mysqli_stmt_get_result($stmt_items);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once '../../../shared/head.php'; ?>
    <title>Order #<?= htmlspecialchars($order['order_number']) ?> Details</title>
    <style>
        .item-image {
            max-width: 60px;
            height: auto;
            border-radius: 4px;
        }
        .order-status {
            font-size: 0.9rem;
            padding: 0.35rem 0.65rem;
        }
        .info-card {
            border-left: 4px solid #0d6efd;
        }
    </style>
</head>
<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Order #<?= htmlspecialchars($order['order_number']) ?></h1>
            <span class="order-status badge bg-<?= 
                $order['order_status'] == 'delivered' ? 'success' : 
                ($order['order_status'] == 'shipped' ? 'info' : 'warning') 
            ?>">
                <?= ucfirst($order['order_status']) ?>
            </span>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../dashboard/dashboard.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Paid Orders</a></li>
                    <li class="breadcrumb-item active">Order Details</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card info-card">
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5 class="card-title">Customer Information</h5>
                                    <div class="mb-3">
                                        <strong>Name:</strong> 
                                        <?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Email:</strong> 
                                        <a href="mailto:<?= htmlspecialchars($order['email'] ?? '') ?>">
                                            <?= htmlspecialchars($order['email'] ?? 'N/A') ?>
                                        </a>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Phone:</strong> 
                                        <?= htmlspecialchars($order['phone'] ?? 'N/A') ?>
                                    </div>
                                    <?php if (!empty($order['address'])): ?>
                                    <div>
                                        <strong>Address:</strong><br>
                                        <?= nl2br(htmlspecialchars($order['address'])) ?>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-6">
                                    <h5 class="card-title">Payment Information</h5>
                                    <div class="mb-3">
                                        <strong>Payment ID:</strong> 
                                        <?= $order['payment_id'] ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Order Date:</strong> 
                                        <?= date('F j, Y g:i A', strtotime($order['order_date'])) ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Payment Date:</strong> 
                                        <?= date('F j, Y g:i A', strtotime($order['payment_date'])) ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Payment Method:</strong> 
                                        <?= ucfirst($order['payment_method']) ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Total Amount:</strong> 
                                        <span class="fw-bold">$<?= number_format($order['total_price'], 2) ?></span>
                                    </div>
                                </div>
                            </div>

                            <h5 class="card-title">Order Items</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 40%">Item</th>
                                            <th>SKU</th>
                                            <th>Price</th>
                                            <th>Qty</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($item = mysqli_fetch_assoc($order_items_result)): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($item['image'])): ?>
                                                    <img src="../../../assets/img/merchandise/<?= htmlspecialchars($item['image']) ?>" 
                                                         class="item-image me-3" 
                                                         alt="<?= htmlspecialchars($item['name']) ?>">
                                                    <?php endif; ?>
                                                    <div><?= htmlspecialchars($item['name']) ?></div>
                                                </div>
                                            </td>
                                            <td><?= htmlspecialchars($item['sku']) ?></td>
                                            <td>$<?= number_format($item['unit_price'], 2) ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td>$<?= number_format($item['subtotal'], 2) ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                        <tr class="table-active">
                                            <td colspan="4" class="text-end fw-bold">Total:</td>
                                            <td class="fw-bold">$<?= number_format($order['total_price'], 2) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4 d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to Orders
                                </a>
                                <div>
                                    <button onclick="window.print()" class="btn btn-primary me-2">
                                        <i class="bi bi-printer"></i> Print Invoice
                                    </button>
                                    <a href="receipt.php?order_id=<?= $order['order_id'] ?>" class="btn btn-success">
                                        <i class="bi bi-receipt"></i> Generate Receipt
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include_once '../../../shared/footer.php'; ?>
    <?php include_once '../../../shared/script.php'; ?>
    
    <script>
        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>