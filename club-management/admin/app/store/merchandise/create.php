<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Fetch categories for dropdown
$categoryQuery = "SELECT id, name FROM category_merchandise";
$categories = mysqli_query($connect, $categoryQuery);

// Handle form submission
$errors = [];
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($connect, trim($_POST['name']));
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $size = mysqli_real_escape_string($connect, $_POST['size']);
    $color = mysqli_real_escape_string($connect, $_POST['color']);
    $review = mysqli_real_escape_string($connect, $_POST['review']);
    $stock_status = mysqli_real_escape_string($connect, $_POST['stock_status']);
    $category_id = intval($_POST['category_id']);

    // Generate a unique SKU
    do {
        $sku = strtoupper(substr($name, 0, 3)) . rand(1000, 9999);
        $skuCheckQuery = "SELECT id FROM merchandise WHERE sku = '$sku'";
        $skuExists = mysqli_query($connect, $skuCheckQuery);
    } while (mysqli_num_rows($skuExists) > 0);

    // Image upload handling
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . "/club-management/admin/app/store/merchandise/uploads/";

    function upload_image($file_input_name, $upload_dir, &$errors) {
        if (!empty($_FILES[$file_input_name]['name'])) {
            $ext = strtolower(pathinfo($_FILES[$file_input_name]['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $mime = ['image/jpeg', 'image/png', 'image/gif'];

            if (!in_array($ext, $allowed) || !in_array($_FILES[$file_input_name]['type'], $mime)) {
                $errors[] = "Invalid format for $file_input_name. Allowed: JPG, PNG, GIF.";
                return null;
            }

            $name = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $upload_dir . $name)) {
                return $name;
            } else {
                $errors[] = "Upload failed for $file_input_name.";
            }
        }
        return null;
    }

    $image_name = upload_image('image', $upload_dir, $errors);
    $image2 = upload_image('image2', $upload_dir, $errors);
    $image3 = upload_image('image3', $upload_dir, $errors);
    $image4 = upload_image('image4', $upload_dir, $errors);

    if (!$image_name) {
        $errors[] = "Main image is required.";
    }

    if (empty($errors)) {
        $stmt = $connect->prepare("INSERT INTO merchandise 
            (name, price, quantity, size, color, review, stock_status, image, image2, image3, image4, category_id, sku) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdissssssssis", 
            $name, $price, $quantity, $size, $color, $review, $stock_status, 
            $image_name, $image2, $image3, $image4, $category_id, $sku);
        $stmt->execute();
        $stmt->close();

        redirect("app/store/merchandise");
    }
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Add New Merchandise</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item">Store</li>
                    <li class="breadcrumb-item active">Add Merchandise</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Merchandise Form</h5>

                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <ul>
                                        <?php foreach ($errors as $error): ?>
                                            <li><?= htmlspecialchars($error) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Price (EGP)</label>
                                    <input type="number" step="0.01" name="price" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Size</label>
                                    <input type="text" name="size" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Color</label>
                                    <input type="text" name="color" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Review</label>
                                    <textarea name="review" class="form-control" rows="3"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Stock Status</label>
                                    <select name="stock_status" class="form-control" required>
                                        <option value="in_stock">In Stock</option>
                                        <option value="out_of_stock">Out of Stock</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Category</label>
                                    <select name="category_id" class="form-control" required>
                                        <option value="">Select Category</option>
                                        <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                                            <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Main Image</label>
                                    <input type="file" name="image" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Image 2</label>
                                    <input type="file" name="image2" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Image 3</label>
                                    <input type="file" name="image3" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Image 4</label>
                                    <input type="file" name="image4" class="form-control">
                                </div>

                                <button type="submit" name="submit" class="btn btn-primary">Add Merchandise</button>
                                <a href="./index.php" class="btn btn-secondary">Cancel</a>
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
