<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Fetch users (customers)
$usersQuery = "SELECT id, name FROM users";
$usersResult = mysqli_query($connect, $usersQuery);

// Fetch available merchandise
$merchandiseQuery = "SELECT id, name, price, quantity FROM merchandise WHERE stock_status != 'out_of_stock'";
$merchandiseResult = mysqli_query($connect, $merchandiseQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = intval($_POST['user_id']);
    $status = mysqli_real_escape_string($connect, $_POST['status']);
    $payment_status = mysqli_real_escape_string($connect, $_POST['payment_status']);
    $payment_method = mysqli_real_escape_string($connect, $_POST['payment_method']);
    $total_price = 0;
    $order_number = uniqid('ORD-');

    // Insert new order
    $insertOrder = "INSERT INTO orders (order_number, user_id, order_date, status, total_price, payment_status, payment_method) 
                    VALUES ('$order_number', $user_id, NOW(), '$status', 0, '$payment_status', '$payment_method')";
    mysqli_query($connect, $insertOrder);
    $order_id = mysqli_insert_id($connect);

    // Insert order details
    foreach ($_POST['merchandise'] as $merchandise_id => $quantity) {
        $merchandise_id = intval($merchandise_id);
        $quantity = intval($quantity);

        if ($quantity > 0) {
            $merchandiseData = mysqli_query($connect, "SELECT price, quantity FROM merchandise WHERE id = $merchandise_id");
            $row = mysqli_fetch_assoc($merchandiseData);
            $price_at_purchase = $row['price'];
            $stock_available = $row['quantity'];

            if ($quantity <= $stock_available) {
                $subtotal = $price_at_purchase * $quantity;
                $total_price += $subtotal;

                // Insert into `order_details`
                $insertOrderDetail = "INSERT INTO order_details (order_id, merchandise_id, quantity, price_at_purchase, subtotal) 
                                      VALUES ($order_id, $merchandise_id, $quantity, $price_at_purchase, $subtotal)";
                mysqli_query($connect, $insertOrderDetail);

                // Reduce stock
                $new_stock = $stock_available - $quantity;
                mysqli_query($connect, "UPDATE merchandise SET quantity = $new_stock WHERE id = $merchandise_id");

                // Insert payment if paid
                if ($payment_status == 'paid') {
                    $amount = $subtotal; // Payment per merchandise
                    $insertPayment = "INSERT INTO merchandise_payments (order_id, merchandise_id, user_id, amount, method, status, created_at) 
                                      VALUES ($order_id, $merchandise_id, $user_id, $amount, 'cash', 'paid', NOW())";
                    mysqli_query($connect, $insertPayment);
                }
            }
        }
    }

    // Update total price
    mysqli_query($connect, "UPDATE orders SET total_price = $total_price WHERE id = $order_id");

    redirect("/app/store/orders");
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Create Order</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item">Store</li>
                <li class="breadcrumb-item"><a href="index.php">Orders</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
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
                                    <option value="" disabled selected>Select a customer</option>
                                    <?php while ($user = mysqli_fetch_assoc($usersResult)): ?>
                                        <option value="<?= $user['id'] ?>">
                                            <?= htmlspecialchars($user['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Order Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="pending">Pending</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="canceled">Canceled</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Payment Status</label>
                                <select name="payment_status" class="form-select" required>
                                    <option value="pending">Pending</option>
                                    <option value="paid">Paid</option>
                                    <option value="failed">Failed</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="cash">Cash</option>
                                </select>
                            </div>

                            <h5 class="mt-4">Select Merchandise</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Price (EGP)</th>
                                        <th>Stock</th>
                                        <th>Quantity</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php mysqli_data_seek($merchandiseResult, 0); ?>
                                    <?php while ($item = mysqli_fetch_assoc($merchandiseResult)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($item['name']) ?></td>
                                            <td>EGP <?= number_format($item['price'], 2) ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td>
                                                <input type="number" name="merchandise[<?= $item['id'] ?>]" 
                                                       class="form-control" min="0" max="<?= $item['quantity'] ?>" 
                                                       value="0">
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">Create Order</button>
                                <a href="index.php" class="btn btn-secondary">Cancel</a>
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
