<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Fetch the restaurant to be edited
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $selectQuery = "SELECT id, name, location, image FROM restaurants WHERE id = $id";
    $result = mysqli_query($connect, $selectQuery);
    $restaurant = mysqli_fetch_assoc($result);

    if (!$restaurant) {
        redirect("/app/restaurant/restaurants/index.php");
    }
}

// Handle form submission to update the restaurant
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $location = mysqli_real_escape_string($connect, $_POST['location']);
    
    // Handle image upload
    $image = $restaurant['image'];  // Keep existing image if no new image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../../../app/restaurant/restaurants/uploads/";
        $imageName = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $imageName;
        $imageType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        // Check if the file is a valid image
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                $image = $imageName;
            }
        }
    }

    // Update restaurant details in the database
    if (!empty($name) && !empty($location)) {
        $updateQuery = "UPDATE restaurants SET name = '$name', location = '$location', image = '$image' WHERE id = $id";
        
        if (mysqli_query($connect, $updateQuery)) {
            redirect("/app/restaurant/restaurants/index.php");
        } else {
            $error = "Error: " . mysqli_error($connect);
        }
    } else {
        $error = "Name and location are required!";
    }
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Edit Restaurant</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Restaurants</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Edit Restaurant</h5>

                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>

                            <!-- Edit Restaurant Form -->
                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Restaurant Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($restaurant['name']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="location" class="form-label">Location</label>
                                    <input type="text" class="form-control" id="location" name="location" value="<?= htmlspecialchars($restaurant['location']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Restaurant Image</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                    <?php if (!empty($restaurant['image'])): ?>
                                        <div class="mt-2">
                                            <img src="../../../app/restaurant/restaurants/uploads/<?= htmlspecialchars($restaurant['image']) ?>" alt="Restaurant Image" width="100">
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <button type="submit" class="btn btn-primary">Update Restaurant</button>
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
