<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$errors = [];

if (!isset($_GET['edit']) || !is_numeric($_GET['edit'])) {
    redirect("/admin/app/booking/activities");
}

$id = intval($_GET['edit']);

// Fetch existing activity
$select = "SELECT * FROM activities WHERE id = ?";
$stmt = mysqli_prepare($connect, $select);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$activity = mysqli_fetch_assoc($result);

if (!$activity) {
    redirect("app/booking/activities");
}

// Create uploads directory if it doesn't exist
$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $status = $_POST['status'];
    $currentImage = $activity['image']; // Keep current image unless changed

    // Validation
    if (empty($name)) {
        $errors[] = "Activity name is required.";
    }
    if ($price < 0) {
        $errors[] = "Price must be a positive number.";
    }
    if (!in_array($status, ['available', 'full'])) {
        $errors[] = "Invalid status selected.";
    }

    // Handle file upload if a new image is provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        // Validate file type
        if (!in_array($image['type'], $allowedTypes)) {
            $errors[] = "Only JPG, PNG, and GIF images are allowed.";
        }
        
        // Validate file size
        if ($image['size'] > $maxSize) {
            $errors[] = "Image size must be less than 2MB.";
        }
        
        if (empty($errors)) {
            // Generate unique filename
            $extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $extension;
            $targetPath = $uploadDir . $filename;
            
            if (move_uploaded_file($image['tmp_name'], $targetPath)) {
                // Delete old image if it exists
                if ($currentImage && file_exists($currentImage)) {
                    unlink($currentImage);
                }
                $currentImage = $targetPath;
            } else {
                $errors[] = "Failed to upload image.";
            }
        }
    }

    if (empty($errors)) {
        $update = "UPDATE activities SET name = ?, description = ?, price = ?, status = ?, image = ? WHERE id = ?";
        $stmt = mysqli_prepare($connect, $update);
        mysqli_stmt_bind_param($stmt, "ssdssi", $name, $description, $price, $status, $currentImage, $id);
        mysqli_stmt_execute($stmt);
        redirect("app/booking/activities");
    }
} else {
    // Fill form with existing data
    $name = $activity['name'];
    $description = $activity['description'];
    $price = $activity['price'];
    $status = $activity['status'];
    $currentImage = $activity['image'];
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Activity</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="/admin/app/booking/activities">Activities</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Update Activity Info</h5>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= htmlspecialchars($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Activity Name</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($description) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price (EGP)</label>
                                <input type="number" name="price" class="form-control" step="0.01" value="<?= htmlspecialchars($price) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="available" <?= $status === 'available' ? 'selected' : '' ?>>Available</option>
                                    <option value="full" <?= $status === 'full' ? 'selected' : '' ?>>Full</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Activity Image</label>
                                <input type="file" name="image" class="form-control" accept="image/jpeg, image/png, image/gif">
                                <small class="text-muted">Max size: 2MB. Allowed types: JPG, PNG, GIF</small>
                                <?php if ($currentImage): ?>
                                    <div class="mt-2">
                                        <img src="<?= htmlspecialchars($currentImage) ?>" alt="Current Image" style="max-width: 200px; max-height: 200px;">
                                        <p class="text-muted mt-1">Current image</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="./index.php" class="btn btn-secondary">Cancel</a>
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