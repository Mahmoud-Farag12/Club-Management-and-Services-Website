<?php 
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $restaurant_id = intval($_POST['restaurant_id']);
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $description = mysqli_real_escape_string($connect, $_POST['description']);
    $status = ($_POST['status'] === 'available') ? 'available' : 'out_of_stock';

    // Handle image upload
    $image = '';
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

    // Insert new food item and related sizes
    if (!empty($name) && !empty($description)) {
        $insertQuery = "INSERT INTO food_items (restaurant_id, name, description, image, status) 
                        VALUES ('$restaurant_id', '$name', '$description', '$image', '$status')";

        if (mysqli_query($connect, $insertQuery)) {
            $food_item_id = mysqli_insert_id($connect); // Get inserted food item ID

            $sizes = ['small', 'medium', 'large'];
            foreach ($sizes as $size) {
                $price = floatval($_POST["price_$size"]);
                $insertSizeQuery = "INSERT INTO food_item_sizes (food_item_id, size, price) 
                                    VALUES ('$food_item_id', '$size', '$price')";
                mysqli_query($connect, $insertSizeQuery);
            }

            header("Location: index.php?restaurant_id=$restaurant_id");
            exit();
        } else {
            $error = "Error: " . mysqli_error($connect);
        }
    } else {
        $error = "Name, description, and all size prices are required!";
    }
}

// Fetch all restaurants
$restaurantsQuery = "SELECT id, name FROM restaurants";
$restaurantsResult = mysqli_query($connect, $restaurantsQuery);
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Create New Food Item</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">Menu</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create a New Food Item</h5>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="restaurant_id" class="form-label">Restaurant</label>
                                <select class="form-control" id="restaurant_id" name="restaurant_id" required>
                                    <option value="">Select Restaurant</option>
                                    <?php while ($restaurant = mysqli_fetch_assoc($restaurantsResult)): ?>
                                        <option value="<?= $restaurant['id'] ?>"><?= $restaurant['name'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">Food Item Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Size Prices (EGP)</label>
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Small</span>
                                    <input type="number" step="0.01" name="price_small" class="form-control" required>
                                </div>
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Medium</span>
                                    <input type="number" step="0.01" name="price_medium" class="form-control" required>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text">Large</span>
                                    <input type="number" step="0.01" name="price_large" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Food Item Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="available">Available</option>
                                    <option value="out_of_stock">Out of Stock</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Create Food Item</button>
                        </form>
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
