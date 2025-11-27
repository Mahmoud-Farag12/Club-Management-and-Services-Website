<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Validate and sanitize order ID
$order_id = filter_input(INPUT_GET, 'view', FILTER_VALIDATE_INT);
if (!$order_id) {
    die("Invalid Order ID");
}

// Fetch order details with customer name
$orderQuery = "SELECT o.*, u.name AS customer_name 
               FROM orders o 
               LEFT JOIN users u ON o.user_id = u.id 
               WHERE o.id = $order_id";
$orderResult = mysqli_query($connect, $orderQuery);

if (mysqli_num_rows($orderResult) == 0) {
    die("Order not found for ID: $order_id");
}

$order = mysqli_fetch_assoc($orderResult);

// Fetch billing details
$billingQuery = "SELECT * FROM order_billing_details WHERE order_id = $order_id";
$billingResult = mysqli_query($connect, $billingQuery);

if (mysqli_num_rows($billingResult) == 0) {
    die("Billing details not found for Order ID: $order_id");
}

$billing = mysqli_fetch_assoc($billingResult);
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>View Order #<?= htmlspecialchars($order['order_number']) ?></h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item">Store</li>
                    <li class="breadcrumb-item"><a href="index.php">Orders</a></li>
                    <li class="breadcrumb-item active">View</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Order Details</h5>

                            <dl class="row">
                                <dt class="col-sm-3">Order Number</dt>
                                <dd class="col-sm-9"><?= htmlspecialchars($order['order_number']) ?></dd>

                                <dt class="col-sm-3">Customer</dt>
                                <dd class="col-sm-9"><?= htmlspecialchars($order['customer_name']) ?></dd>

                                <dt class="col-sm-3">Order Date</dt>
                                <dd class="col-sm-9"><?= htmlspecialchars($order['order_date']) ?></dd>

                                <dt class="col-sm-3">Status</dt>
                                <dd class="col-sm-9">
                                    <span class="badge bg-primary"><?= htmlspecialchars($order['status']) ?></span>
                                </dd>

                                <dt class="col-sm-3">Payment Status</dt>
                                <dd class="col-sm-9">
                                    <span class="badge <?= $order['payment_status'] === 'Paid' ? 'bg-success' : 'bg-warning' ?>">
                                        <?= htmlspecialchars($order['payment_status']) ?>
                                    </span>
                                </dd>

                                <dt class="col-sm-3">Payment Method</dt>
                                <dd class="col-sm-9"><?= htmlspecialchars($order['payment_method']) ?></dd>

                                <dt class="col-sm-3">Total Price</dt>
                                <dd class="col-sm-9">EGP <?= number_format($order['total_price'], 2) ?></dd>
                            </dl>

                            <h5 class="mt-4">Billing Details</h5>
                            <dl class="row">
                                <dt class="col-sm-3">Customer Name</dt>
                                <dd class="col-sm-9"><?= htmlspecialchars($billing['customer_name']) ?></dd>

                                <dt class="col-sm-3">Email</dt>
                                <dd class="col-sm-9"><?= htmlspecialchars($billing['customer_email']) ?></dd>

                                <dt class="col-sm-3">Phone</dt>
                                <dd class="col-sm-9"><?= htmlspecialchars($billing['customer_phone']) ?></dd>

                                <dt class="col-sm-3">Address</dt>
                                <dd class="col-sm-9">
                                    <?= htmlspecialchars($billing['address_line1']) ?><br>
                                    <?= htmlspecialchars($billing['address_line2']) ?><br>
                                    <?= htmlspecialchars($billing['city']) ?>, <?= htmlspecialchars($billing['state']) ?> <?= htmlspecialchars($billing['zip']) ?><br>
                                    <?= htmlspecialchars($billing['country']) ?>
                                </dd>
                            </dl>

                            <div class="mt-4">
                                <a href="index.php" class="btn btn-secondary">Back to Orders List</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main><!-- End #main -->

    <?php include_once '../../../shared/footer.php'; ?>
    <?php include_once '../../../shared/script.php'; ?>
</body>
</html>
