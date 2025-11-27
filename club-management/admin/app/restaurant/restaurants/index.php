<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;

// Fetch all restaurants from `restaurants` table
$select = "SELECT id, name, location, image, created_at FROM restaurants";
$allRestaurants = mysqli_query($connect, $select);

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Delete restaurant
    $delete = "DELETE FROM restaurants WHERE id = $id";
    mysqli_query($connect, $delete);
    
    redirect("/app/restaurant/restaurants/index.php");
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>List All Restaurants</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                    <li class="breadcrumb-item">Restaurant</li>
                    <li class="breadcrumb-item active">Restaurants</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Restaurant List
                                <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Add New Restaurant</a>
                            </h5>

                            <!-- Responsive Table -->
                            <div class="table-responsive">
                                <table class="table table-sm table-striped datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Location</th>
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($restaurant = mysqli_fetch_assoc($allRestaurants)): ?>
                                            <tr>
                                                <td><?= $count++ ?></td>
                                                <td>
                                                    <?php
                                                    // Define the path for the image
                                                    $imagePath = "../../../app/restaurant/restaurants/uploads/" . htmlspecialchars($restaurant['image']);
                                                    
                                                    // Check if the image exists and is accessible
                                                    if (!empty($restaurant['image']) && file_exists($_SERVER['DOCUMENT_ROOT'] . "/club-management/admin/app/restaurant/restaurants/uploads/" . $restaurant['image'])) {
                                                        echo "<img src='" . $imagePath . "' alt='" . htmlspecialchars($restaurant['name']) . "' width='50'>";
                                                    } else {
                                                        echo "<img src='../../../assets/img/' alt='No Image' width='50'>";
                                                    }
                                                    ?>
                                                </td>
                                                <td><?= htmlspecialchars($restaurant['name']) ?></td>
                                                <td><?= htmlspecialchars($restaurant['location']) ?></td>
                                                <td><?= date("Y-m-d", strtotime($restaurant['created_at'])) ?></td>
                                                <td>
                                                    <a class="text-info" href="view.php?view=<?= $restaurant['id'] ?>">View</a> |
                                                    <a class="text-primary" href="edit.php?edit=<?= $restaurant['id'] ?>">Edit</a> |
                                                    <a class="text-danger" href="?delete=<?= $restaurant['id'] ?>" onclick="return confirm('Are you sure you want to delete this restaurant?');">Delete</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div> <!-- End Responsive Table -->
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
