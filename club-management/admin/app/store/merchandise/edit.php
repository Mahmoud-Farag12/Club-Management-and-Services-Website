<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

if (!isset($_GET['edit']) || empty($_GET['edit'])) {
    redirect("/app/store/merchandise");
}

$id = intval($_GET['edit']);
$select = "SELECT * FROM merchandise WHERE id = $id";
$result = mysqli_query($connect, $select);
$merchandise = mysqli_fetch_assoc($result);

if (!$merchandise) {
    redirect("/app/store/merchandise");
}

$categoryQuery = "SELECT * FROM category_merchandise";
$categories = mysqli_query($connect, $categoryQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $stock_status = htmlspecialchars($_POST['stock_status']);
    $category_id = intval($_POST['category_id']);
    $size = htmlspecialchars($_POST['size']);
    $color = htmlspecialchars($_POST['color']);
    $review = htmlspecialchars($_POST['review']);

    // Debugging: Log the stock_status to ensure it's being received correctly
    error_log("Stock Status POST Value: " . $_POST['stock_status']);

    // Validate stock status to ensure only valid options are used
    if ($stock_status !== 'in_stock' && $stock_status !== 'out_of_stock') {
        // Default to "out_of_stock" if an invalid value is provided
        $stock_status = 'out_of_stock';
    }

    $uploadDir = "../../../app/store/merchandise/uploads/";

    function upload_image_edit($inputName, $existingImage, $uploadDir) {
        if (!empty($_FILES[$inputName]['name'])) {
            $imageName = time() . "_" . basename($_FILES[$inputName]['name']);
            $targetFilePath = $uploadDir . $imageName;
            if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetFilePath)) {
                return $imageName;
            }
        }
        return $existingImage; // Return the existing image if no new one is uploaded
    }

    $image = upload_image_edit('image', $merchandise['image'], $uploadDir);
    $image2 = upload_image_edit('image2', $merchandise['image2'], $uploadDir);
    $image3 = upload_image_edit('image3', $merchandise['image3'], $uploadDir);
    $image4 = upload_image_edit('image4', $merchandise['image4'], $uploadDir);

    $update = "UPDATE merchandise SET 
                name = '$name',
                price = $price,
                quantity = $quantity,
                stock_status = '$stock_status',
                category_id = $category_id,
                size = '$size',
                color = '$color',
                review = '$review',
                image = '$image',
                image2 = '$image2',
                image3 = '$image3',
                image4 = '$image4'
               WHERE id = $id";

    mysqli_query($connect, $update);
    redirect("/app/store/merchandise");
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Merchandise</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item">Store</li>
                <li class="breadcrumb-item active">Edit Merchandise</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Update Merchandise</h5>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($merchandise['name']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price (EGP)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($merchandise['price']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control" value="<?= htmlspecialchars($merchandise['quantity']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Size</label>
                                <input type="text" name="size" class="form-control" value="<?= htmlspecialchars($merchandise['size']) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Color</label>
                                <input type="text" name="color" class="form-control" value="<?= htmlspecialchars($merchandise['color']) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Review</label>
                                <textarea name="review" class="form-control"><?= htmlspecialchars($merchandise['review']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Stock Status</label>
                                <select name="stock_status" class="form-control" required>
                                    <option value="in_stock" <?= ($merchandise['stock_status'] == 'in_stock') ? 'selected' : '' ?>>In Stock</option>
                                    <option value="out_of_stock" <?= ($merchandise['stock_status'] == 'out_of_stock') ? 'selected' : '' ?>>Out of Stock</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-control" required>
                                    <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                                        <option value="<?= $category['id'] ?>" <?= ($merchandise['category_id'] == $category['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <?php
                            function showImageField($label, $inputName, $fileName) {
                                $src = "../../../app/store/merchandise/uploads/" . htmlspecialchars($fileName);
                                echo <<<HTML
                                <div class="mb-3">
                                    <label class="form-label">$label</label><br>
                                    <img src="$src" alt="$label" width="80"><br>
                                    <input type="file" name="$inputName" class="form-control mt-2">
                                    <small>Leave empty to keep current image.</small>
                                </div>
                                HTML;
                            }

                            showImageField("Main Image", "image", $merchandise['image']);
                            showImageField("Image 2", "image2", $merchandise['image2']);
                            showImageField("Image 3", "image3", $merchandise['image3']);
                            showImageField("Image 4", "image4", $merchandise['image4']);
                            ?>

                            <button type="submit" class="btn btn-primary">Update Merchandise</button>
                            <a href="index.php" class="btn btn-secondary">Cancel</a>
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
