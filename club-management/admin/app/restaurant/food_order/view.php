<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Get order ID from query string
if (!isset($_GET['view'])) {
    redirect("/app/restaurant/food_order/index.php");
}

$id = intval($_GET['view']);

// Get order details
$query = "SELECT fo.*, u.name AS user_name, r.name AS restaurant_name 
          FROM food_orders fo
          JOIN users u ON fo.user_id = u.id
          JOIN restaurants r ON fo.restaurant_id = r.id
          WHERE fo.id = $id";

$result = mysqli_query($connect, $query);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    redirect("/app/restaurant/food_order/index.php");
}
?>

<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>View Order #<?= $order['id'] ?></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">Food Orders</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card p-4">
            <h5 class="card-title">Order Details</h5>
            <ul class="list-group">
                <li class="list-group-item"><strong>User:</strong> <?= htmlspecialchars($order['user_name']) ?></li>
                <li class="list-group-item"><strong>Restaurant:</strong> <?= htmlspecialchars($order['restaurant_name']) ?></li>
                <li class="list-group-item"><strong>Order Date:</strong> <?= date('Y-m-d H:i:s', strtotime($order['order_date'])) ?></li>
                <li class="list-group-item"><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></li>
                <li class="list-group-item"><strong>Total Price:</strong> EGP <?= htmlspecialchars($order['total_price']) ?></li>
            </ul>
            <div class="text-start mt-4">
                <a href="index.php" class="btn btn-secondary btn"> Back to List</a>
            </div>
        </div>

    </section>
</main>

<?php include_once '../../../shared/footer.php'; ?>
<?php include_once '../../../shared/script.php'; ?>
</body>

</html>