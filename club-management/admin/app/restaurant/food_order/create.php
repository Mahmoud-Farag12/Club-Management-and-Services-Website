<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$users = mysqli_query($connect, "SELECT id, name FROM users");
$restaurants = mysqli_query($connect, "SELECT id, name FROM restaurants");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = intval($_POST['user_id']);
    $restaurant_id = intval($_POST['restaurant_id']);
    $order_date = date('Y-m-d H:i:s');
    $status = $_POST['status'];
    $total_price = floatval($_POST['total_price']);

    $insert = "INSERT INTO food_orders (user_id, restaurant_id, order_date, status, total_price)
               VALUES ($user_id, $restaurant_id, '$order_date', '$status', $total_price)";
    mysqli_query($connect, $insert);
    redirect("/app/restaurant/food_order/index.php");
}
?>

<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Add New Food Order</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">Food Orders</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-select" required>
                        <option disabled selected>Select User</option>
                        <?php while($user = mysqli_fetch_assoc($users)): ?>
                            <option value="<?= $user['id'] ?>"><?= $user['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Restaurant</label>
                    <select name="restaurant_id" class="form-select" required>
                        <option disabled selected>Select Restaurant</option>
                        <?php while($restaurant = mysqli_fetch_assoc($restaurants)): ?>
                            <option value="<?= $restaurant['id'] ?>"><?= $restaurant['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                        <option value="canceled">Canceled</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Price (EGP)</label>
                    <input type="number" name="total_price" step="0.01" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Create Order</button>
            </form>
        </div>
    </section>
</main>

<?php include_once '../../../shared/footer.php'; ?>
<?php include_once '../../../shared/script.php'; ?>
</body>
</html>