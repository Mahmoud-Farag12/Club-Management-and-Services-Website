<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;

// Fetch all orders
$select = "SELECT o.id, o.order_number, u.name AS customer, o.order_date, 
                  o.total_price, o.status, o.payment_status, o.payment_method
           FROM orders o
           LEFT JOIN users u ON o.user_id = u.id";
$allOrders = mysqli_query($connect, $select);

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Ensure ID is positive before deleting
    if ($id > 0) {
        $delete = "DELETE FROM orders WHERE id = $id";
        mysqli_query($connect, $delete);
    }

    redirect("/app/store/orders");
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>List All Orders</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item">Store</li>
                    <li class="breadcrumb-item active">Orders</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Orders List
                                <a class="btn btn-primary btn-sm float-end" href="./create.php">+ Add New Order</a>
                            </h5>

                            <div class="table-responsive">
                                <table class="table table-sm table-striped datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Order Number</th>
                                            <th>Customer</th>
                                            <th>Order Date</th>
                                            <th>Total Price (EGP)</th>
                                            <th>Status</th>
                                            <th>Payment</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($order = mysqli_fetch_assoc($allOrders)): ?>
                                            <tr>
                                                <td><?= $count++ ?></td>
                                                <td><?= htmlspecialchars($order['order_number']) ?></td>
                                                <td><?= htmlspecialchars($order['customer']) ?></td>
                                                <td><?= htmlspecialchars($order['order_date']) ?></td>
                                                <td>EGP <?= number_format($order['total_price'], 2) ?></td>
                                                <td><?= htmlspecialchars($order['status']) ?></td>
                                                <td>
                                                    <?= htmlspecialchars($order['payment_status']) ?>
                                                    (<?= htmlspecialchars($order['payment_method']) ?>)
                                                </td>
                                                <td>
                                                    <a class="text-info" href="view.php?view=<?= $order['id'] ?>">View</a> |
                                                    <a class="text-primary" href="edit.php?edit=<?= $order['id'] ?>">Edit</a> |
                                                    <a class="text-danger" href="?delete=<?= $order['id'] ?>" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div> <!-- End Responsive Table -->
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
