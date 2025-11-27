<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;
$select = "SELECT id, user_id, restaurant_id, order_date, status, total_price FROM food_orders";
$allFoodOrders = mysqli_query($connect, $select);

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete = "DELETE FROM food_orders WHERE id = $id";
    mysqli_query($connect, $delete);
    redirect("/app/restaurant/food_order/index.php");
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>List All Food Orders</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item">Food Orders</li>
                <li class="breadcrumb-item active">List</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Food Orders List
                            <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Add New Order</a>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Restaurant</th>
                                        <th>Order Date</th>
                                        <th>Status</th>
                                        <th>Total Price</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($foodOrder = mysqli_fetch_assoc($allFoodOrders)): ?>
                                        <tr>
                                            <td><?= $count++ ?></td>
                                            <td><?= htmlspecialchars($foodOrder['user_id']) ?></td>
                                            <td><?= htmlspecialchars($foodOrder['restaurant_id']) ?></td>
                                            <td><?= date("Y-m-d H:i:s", strtotime($foodOrder['order_date'])) ?></td>
                                            <td><?= htmlspecialchars($foodOrder['status']) ?></td>
                                            <td>EGP <?= htmlspecialchars($foodOrder['total_price']) ?></td>
                                            <td>
                                                <a class="text-info" href="view.php?view=<?= $foodOrder['id'] ?>">View</a> |
                                                <a class="text-primary" href="edit.php?edit=<?= $foodOrder['id'] ?>">Edit</a> |
                                                <a class="text-danger" href="?delete=<?= $foodOrder['id'] ?>" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div> <!-- End Table -->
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
