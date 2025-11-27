<?php 
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Fetch the food item details based on 'view' from the URL
if (isset($_GET['view']) && is_numeric($_GET['view'])) {
    $food_item_id = intval($_GET['view']);
    
    // Query to fetch food item and related restaurant
    $foodItemQuery = "SELECT f.id, f.name AS food_name, f.description, f.image, f.status, r.name AS restaurant_name
                      FROM food_items f 
                      JOIN restaurants r ON f.restaurant_id = r.id 
                      WHERE f.id = '$food_item_id'";

    $foodItemResult = mysqli_query($connect, $foodItemQuery);

    if (mysqli_num_rows($foodItemResult) > 0) {
        $foodItem = mysqli_fetch_assoc($foodItemResult);

        // Query to fetch food item sizes and prices
        $sizesQuery = "SELECT size, price FROM food_item_sizes WHERE food_item_id = '$food_item_id'";
        $sizesResult = mysqli_query($connect, $sizesQuery);

        // Organize sizes and prices into an associative array for easier access
        $sizes = [];
        while ($sizeRow = mysqli_fetch_assoc($sizesResult)) {
            $sizes[$sizeRow['size']] = $sizeRow['price'];
        }
    } else {
        // Show message if food item is not found
        $errorMessage = "Food item not found. Please check the menu or go back.";
    }
} else {
    // Show message if 'view' is not provided or invalid
    $errorMessage = "Invalid food item ID.";
}

?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>View Food Item</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">Menu</a></li>
                <li class="breadcrumb-item active">View Food Item</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <?php if (isset($errorMessage)): ?>
                            <div class="alert alert-danger"><?= $errorMessage ?></div>
                        <?php else: ?>
                            <h5 class="card-title"><?= htmlspecialchars($foodItem['food_name']) ?> Details</h5>

                            <div class="mb-3">
                                <strong>Restaurant:</strong> <?= htmlspecialchars($foodItem['restaurant_name']) ?>
                            </div>

                            <div class="mb-3">
                                <strong>Description:</strong> <?= htmlspecialchars($foodItem['description']) ?>
                            </div>

                            <?php if ($foodItem['image']): ?>
                                <div class="mb-3">
                                    <strong>Image:</strong><br>
                                    <img src="../../../app/restaurant/menu/uploads/<?= htmlspecialchars($foodItem['image']) ?>" alt="Food Image" class="img-fluid" width="200">
                                </div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <strong>Status:</strong> <?= ucfirst($foodItem['status']) ?>
                            </div>

                            <h5 class="card-title">Sizes and Prices</h5>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Size</th>
                                        <th>Price (EGP)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Small</td>
                                        <td><?= isset($sizes['small']) ? number_format($sizes['small'], 2) : 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <td>Medium</td>
                                        <td><?= isset($sizes['medium']) ? number_format($sizes['medium'], 2) : 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <td>Large</td>
                                        <td><?= isset($sizes['large']) ? number_format($sizes['large'], 2) : 'N/A' ?></td>
                                    </tr>
                                </tbody>
                            </table>

                            <a href="index.php" class="btn btn-secondary btn-sm">Back to List</a>
                        <?php endif; ?>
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
