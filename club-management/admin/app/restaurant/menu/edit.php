<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Get the food item ID from query string
$id = intval($_GET['edit'] ?? 0);


// Fetch food item
$foodQuery = "SELECT * FROM food_items WHERE id = $id LIMIT 1";
$foodResult = mysqli_query($connect, $foodQuery);
$food = mysqli_fetch_assoc($foodResult);

if (!$food) {
    die("Food item not found.");
}

// Fetch size prices
$sizeQuery = "SELECT size, price FROM food_item_sizes WHERE food_item_id = $id";
$sizeResult = mysqli_query($connect, $sizeQuery);
$sizes = [];
while ($row = mysqli_fetch_assoc($sizeResult)) {
    $sizes[$row['size']] = $row['price'];
}

// Fetch all restaurants for dropdown
$restaurantsQuery = "SELECT id, name FROM restaurants";
$restaurantsResult = mysqli_query($connect, $restaurantsQuery);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $restaurant_id = intval($_POST['restaurant_id']);
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $description = mysqli_real_escape_string($connect, $_POST['description']);
    $status = ($_POST['status'] === 'available') ? 'available' : 'out_of_stock';

    $image = $food['image']; // Keep old image if no new one
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../../../app/restaurant/menu/uploads/";
        $imageName = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $imageName;
        $imageType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                $image = $imageName;
            }
        }
    }

    // Update food item
    $updateQuery = "UPDATE food_items 
                    SET restaurant_id = '$restaurant_id',
                        name = '$name',
                        description = '$description',
                        image = '$image',
                        status = '$status'
                    WHERE id = $id";
    mysqli_query($connect, $updateQuery);

    // Update size prices
    $sizeTypes = ['small', 'medium', 'large'];
    foreach ($sizeTypes as $size) {
        $price = floatval($_POST["price_$size"]);
        $updateSize = "UPDATE food_item_sizes 
                       SET price = '$price' 
                       WHERE food_item_id = $id AND size = '$size'";
        mysqli_query($connect, $updateSize);
    }

    header("Location: index.php?restaurant_id=$restaurant_id");
    exit();
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Food Item</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">Menu</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Edit Food Item</h5>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="restaurant_id" class="form-label">Restaurant</label>
                                <select class="form-control" id="restaurant_id" name="restaurant_id" required>
                                    <option value="">Select Restaurant</option>
                                    <?php while ($restaurant = mysqli_fetch_assoc($restaurantsResult)): ?>
                                        <option value="<?= $restaurant['id'] ?>" <?= $restaurant['id'] == $food['restaurant_id'] ? 'selected' : '' ?>>
                                            <?= $restaurant['name'] ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">Food Item Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($food['name']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" required><?= htmlspecialchars($food['description']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Size Prices (EGP)</label>
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Small</span>
                                    <input type="number" step="0.01" name="price_small" class="form-control" value="<?= $sizes['small'] ?? '' ?>" required>
                                </div>
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Medium</span>
                                    <input type="number" step="0.01" name="price_medium" class="form-control" value="<?= $sizes['medium'] ?? '' ?>" required>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text">Large</span>
                                    <input type="number" step="0.01" name="price_large" class="form-control" value="<?= $sizes['large'] ?? '' ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Food Item Image</label>
                                <?php if (!empty($food['image'])): ?>
                                    <div class="mb-2">
                                        <img src="../../../app/restaurant/menu/uploads/<?= $food['image'] ?>" alt="Food Image" width="120">
                                    </div>
                                <?php endif; ?>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="available" <?= $food['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                                    <option value="out_of_stock" <?= $food['status'] === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Food Item</button>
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
