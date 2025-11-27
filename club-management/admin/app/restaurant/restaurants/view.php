<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Fetch the restaurant details
if (isset($_GET['view'])) {
    $id = intval($_GET['view']);
    $selectQuery = "SELECT id, name, location, image, created_at FROM restaurants WHERE id = $id";
    $result = mysqli_query($connect, $selectQuery);
    $restaurant = mysqli_fetch_assoc($result);

    if (!$restaurant) {
        redirect("/app/restaurant/restaurants/index.php");
    }
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Restaurant Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Restaurants</a></li>
                    <li class="breadcrumb-item active">View</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="card-title">Restaurant Details</h5>
                            </div>

                            <!-- Restaurant Info -->
                            <div class="mb-4">
                                <h6 class="form-label">Restaurant Name</h6>
                                <p class="fs-5 text-muted"><?= htmlspecialchars($restaurant['name']) ?></p>
                            </div>

                            <div class="mb-4">
                                <h6 class="form-label">Location</h6>
                                <p class="fs-5 text-muted"><?= htmlspecialchars($restaurant['location']) ?></p>
                            </div>

                            <div class="mb-4">
                                <h6 class="form-label">Created At</h6>
                                <p class="fs-5 text-muted"><?= date("Y-m-d", strtotime($restaurant['created_at'])) ?></p>
                            </div>

                            <div class="mb-4">
                                <h6 class="form-label">Restaurant Image</h6>
                                <div class="text-center">
                                    <?php if (!empty($restaurant['image'])): ?>
                                        <img src="../../../app/restaurant/restaurants/uploads/<?= htmlspecialchars($restaurant['image']) ?>" alt="Restaurant Image" class="img-fluid rounded shadow" width="300">
                                    <?php else: ?>
                                        <p class="text-muted">No image available</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <a href="index.php" class="btn btn-secondary btn-sm">Back to List</a>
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