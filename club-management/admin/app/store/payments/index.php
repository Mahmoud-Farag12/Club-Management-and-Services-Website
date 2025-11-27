<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Fetch all paid orders with complete details
$query = "SELECT 
            po.id as payment_id,
            o.id as order_id,
            o.order_number,
            po.total_price,
            po.payment_method,
            po.created_at,
            u.name AS customer_name,
            u.email,
            u.phone
          FROM paid_orders po
          JOIN orders o ON po.order_id = o.id
          LEFT JOIN users u ON po.user_id = u.id
          ORDER BY po.created_at DESC";

$result = mysqli_query($connect, $query);

// Manual sync button logic
if (isset($_POST['sync_paid_orders'])) {
    $sync_query = "INSERT INTO paid_orders (order_id, user_id, total_price, payment_method, created_at)
                   SELECT o.id, o.user_id, o.total_price, o.payment_method, o.order_date
                   FROM orders o
                   LEFT JOIN paid_orders po ON o.id = po.order_id
                   WHERE o.payment_status = 'paid' AND po.id IS NULL";
    mysqli_query($connect, $sync_query);
    header("Location: index.php");  // Use redirect instead of refresh
    exit();
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Paid Orders</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../dashboard/dashboard.php">Home</a></li>
                    <li class="breadcrumb-item active">Paid Orders</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Paid Orders</h5>

                            <!-- Manual Sync Button -->
                            <form method="POST" class="mb-3">
                                <button type="submit" name="sync_paid_orders" class="btn btn-secondary">
                                    <i class="bi bi-arrow-repeat"></i> Sync with Orders
                                </button>
                            </form>

                            <?php if (mysqli_num_rows($result) == 0): ?>
                                <div class="alert alert-info">No paid orders found in the archive.</div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Payment ID</th>
                                                <th>Order #</th>
                                                <th>Customer</th>
                                                <th>Amount</th>
                                                <th>Method</th>
                                                <th>Date</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($order = mysqli_fetch_assoc($result)): ?>
                                                <tr>
                                                    <td><?= $order['payment_id'] ?></td>
                                                    <td><?= htmlspecialchars($order['order_number']) ?></td>
                                                    <td>
                                                        <?= htmlspecialchars($order['customer_name'] ?? 'Deleted User') ?>
                                                        <?php if (!empty($order['email'])): ?>
                                                            <br><small class="text-muted"><?= htmlspecialchars($order['email']) ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-end">EGP <?= number_format($order['total_price'], 2) ?></td>
                                                    <td><?= ucfirst($order['payment_method']) ?></td>
                                                    <td><?= date('M j, Y h:i A', strtotime($order['created_at'])) ?></td>

                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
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
