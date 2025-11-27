<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

if (!isset($_GET['edit']) || !is_numeric($_GET['edit'])) {
    die("Invalid Order ID! (No ID provided or ID is not numeric)");
}

$order_id = intval($_GET['edit']);

// Fetch order details
$orderQuery = "SELECT * FROM orders WHERE id = $order_id";
$orderResult = mysqli_query($connect, $orderQuery);
if (mysqli_num_rows($orderResult) == 0) {
    die("Order not found for ID: $order_id");
}
$order = mysqli_fetch_assoc($orderResult);

// Fetch users (customers)
$usersResult = mysqli_query($connect, "SELECT id, name FROM users");

// Fetch merchandise
$merchandiseResult = mysqli_query($connect, "SELECT id, name, price, quantity FROM merchandise");

// Fetch existing order items
$orderItemsResult = mysqli_query($connect, "SELECT * FROM order_details WHERE order_id = $order_id");
$orderItems = [];
while ($row = mysqli_fetch_assoc($orderItemsResult)) {
    $orderItems[$row['merchandise_id']] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = intval($_POST['user_id']);
    $status = mysqli_real_escape_string($connect, $_POST['status']);
    $payment_status = mysqli_real_escape_string($connect, $_POST['payment_status']);
    $payment_method = mysqli_real_escape_string($connect, $_POST['payment_method']);
    $total_price = 0;

    // Update orders table
    mysqli_query($connect, "UPDATE orders 
        SET user_id = $user_id, status = '$status', payment_status = '$payment_status', payment_method = '$payment_method' 
        WHERE id = $order_id");

    // Delete old order items and payments
    mysqli_query($connect, "DELETE FROM order_details WHERE order_id = $order_id");
    mysqli_query($connect, "DELETE FROM merchandise_payments WHERE order_id = $order_id");

    // Insert new items
    foreach ($_POST['merchandise'] as $merchandise_id => $quantity) {
        $merchandise_id = intval($merchandise_id);
        $quantity = intval($quantity);

        if ($quantity > 0) {
            $merchandiseData = mysqli_query($connect, "SELECT price FROM merchandise WHERE id = $merchandise_id");
            $item = mysqli_fetch_assoc($merchandiseData);
            $price = $item['price'];
            $subtotal = $price * $quantity;
            $total_price += $subtotal;

            mysqli_query($connect, "INSERT INTO order_details (order_id, merchandise_id, quantity, price_at_purchase, subtotal) 
                VALUES ($order_id, $merchandise_id, $quantity, $price, $subtotal)");

            if ($payment_status == 'paid') {
                mysqli_query($connect, "INSERT INTO merchandise_payments (order_id, merchandise_id, user_id, amount, method, status, created_at)
                    VALUES ($order_id, $merchandise_id, $user_id, $subtotal, '$payment_method', 'paid', NOW())");
            }
        }
    }

    // Update total price
    mysqli_query($connect, "UPDATE orders SET total_price = $total_price WHERE id = $order_id");

    redirect('/app/store/orders');
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Order</h1>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Order Details</h5>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Select Customer</label>
                                <select name="user_id" class="form-select" required>
                                    <?php while ($user = mysqli_fetch_assoc($usersResult)): ?>
                                        <option value="<?= $user['id'] ?>" <?= ($user['id'] == $order['user_id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($user['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Order Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="pending" <?= ($order['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                                    <option value="shipped" <?= ($order['status'] == 'shipped') ? 'selected' : '' ?>>Shipped</option>
                                    <option value="delivered" <?= ($order['status'] == 'delivered') ? 'selected' : '' ?>>Delivered</option>
                                    <option value="canceled" <?= ($order['status'] == 'canceled') ? 'selected' : '' ?>>Canceled</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Payment Status</label>
                                <select name="payment_status" class="form-select" required>
                                    <option value="pending" <?= ($order['payment_status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                                    <option value="paid" <?= ($order['payment_status'] == 'paid') ? 'selected' : '' ?>>Paid</option>
                                    <option value="failed" <?= ($order['payment_status'] == 'failed') ? 'selected' : '' ?>>Failed</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="cash" <?= ($order['payment_method'] == 'cash') ? 'selected' : '' ?>>Cash</option>
                                </select>
                            </div>

                            <h5 class="mt-4">Edit Merchandise</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Price</th>
                                            <th>Available Stock</th>
                                            <th>Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php mysqli_data_seek($merchandiseResult, 0); ?>
                                        <?php while ($item = mysqli_fetch_assoc($merchandiseResult)): ?>
                                            <?php
                                                $orderedQty = isset($orderItems[$item['id']]) ? $orderItems[$item['id']]['quantity'] : 0;
                                                $availableQty = $item['quantity'] + $orderedQty;
                                            ?>
                                            <tr>
                                                <td><?= htmlspecialchars($item['name']) ?></td>
                                                <td>EGP <?= number_format($item['price'], 2) ?></td>
                                                <td><?= $item['quantity'] ?>
                                                    <small class="text-muted">(Available + Reserved: <?= $availableQty ?>)</small>
                                                </td>
                                                <td>
                                                    <input type="number" name="merchandise[<?= $item['id'] ?>]" 
                                                           class="form-control" min="0" max="<?= $availableQty ?>" 
                                                           value="<?= $orderedQty ?>">
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">Update Order</button>
                                <a href="./index.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once '../../../shared/footer.php'; ?>
<?php include_once '../../../shared/script.php'; ?>
</body>
</html>
