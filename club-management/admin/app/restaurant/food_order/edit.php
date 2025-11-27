<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$id = intval($_GET['edit']);
$select = "SELECT * FROM food_orders WHERE id = $id";
$query = mysqli_query($connect, $select);
$order = mysqli_fetch_assoc($query);

$users = mysqli_query($connect, "SELECT id, name FROM users");
$restaurants = mysqli_query($connect, "SELECT id, name FROM restaurants");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = intval($_POST['user_id']);
    $restaurant_id = intval($_POST['restaurant_id']);
    $status = $_POST['status'];
    $total_price = floatval($_POST['total_price']);

    $update = "UPDATE food_orders SET 
                user_id = $user_id,
                restaurant_id = $restaurant_id,
                status = '$status',
                total_price = $total_price
               WHERE id = $id";
    mysqli_query($connect, $update);
    redirect("/app/restaurant/food_order/index.php");
}
?>

<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Food Order</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">Food Orders</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-select" required>
                        <?php while($user = mysqli_fetch_assoc($users)): ?>
                            <option value="<?= $user['id'] ?>" <?= $user['id'] == $order['user_id'] ? 'selected' : '' ?>>
                                <?= $user['name'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Restaurant</label>
                    <select name="restaurant_id" class="form-select" required>
                        <?php while($restaurant = mysqli_fetch_assoc($restaurants)): ?>
                            <option value="<?= $restaurant['id'] ?>" <?= $restaurant['id'] == $order['restaurant_id'] ? 'selected' : '' ?>>
                                <?= $restaurant['name'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="canceled" <?= $order['status'] == 'canceled' ? 'selected' : '' ?>>Canceled</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Price</label>
                    <input type="number" name="total_price" step="0.01" value="<?= $order['total_price'] ?>" class="form-control" required>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <button type="submit" class="btn btn-success">Update Order</button>
                    <a href="index.php" class="btn btn-secondary">Back to List</a>
                </div>
            </form>
        </div>
    </section>
</main>

<?php include_once '../../../shared/footer.php'; ?>
<?php include_once '../../../shared/script.php'; ?>
</body>
</html>
