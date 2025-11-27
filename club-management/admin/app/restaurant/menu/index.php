<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;

// Fetch all food items from `food_items` table with restaurant name
$select = "
    SELECT f.id, f.restaurant_id, f.name AS food_name, f.image, f.price, f.status, r.name AS restaurant_name
    FROM food_items f
    JOIN restaurants r ON f.restaurant_id = r.id
";
$allFoodItems = mysqli_query($connect, $select);

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Delete food item
    $delete = "DELETE FROM food_items WHERE id = $id";
    mysqli_query($connect, $delete);
    
    redirect("/app/restaurant/menu/index.php");
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>List All Food Items</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                    <li class="breadcrumb-item">Menu</li>
                    <li class="breadcrumb-item active">Food Items</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Food Item List
                                <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Add New Food Item</a>
                            </h5>

                            <!-- Responsive Table -->
                            <div class="table-responsive">
                                <table class="table table-sm table-striped datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Restaurant</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($foodItem = mysqli_fetch_assoc($allFoodItems)): ?>
                                            <tr>
                                                <td><?= $count++ ?></td>
                                                <td>
                                                    <?php
                                                    $imagePath = "../../../app/restaurant/menu/uploads/" . htmlspecialchars($foodItem['image']);
                                                    if (!empty($foodItem['image']) && file_exists($_SERVER['DOCUMENT_ROOT'] . "/club-management/admin/app/restaurant/menu/uploads/" . $foodItem['image'])) {
                                                        echo "<img src='" . $imagePath . "' alt='" . htmlspecialchars($foodItem['food_name']) . "' width='50'>";
                                                    } else {
                                                        echo "<img src='../../../assets/img/placeholder.png' alt='No Image' width='50'>";
                                                    }
                                                    ?>
                                                </td>
                                                <td><?= htmlspecialchars($foodItem['food_name']) ?></td>
                                                <td><?= htmlspecialchars($foodItem['restaurant_name']) ?></td>
                                                <td><?= htmlspecialchars($foodItem['status'] == 'available' ? 'Available' : 'Out of Stock') ?></td>
                                                <td>
                                                    <a class="text-info" href="view.php?view=<?= $foodItem['id'] ?>">View</a> |
                                                    <a class="text-primary" href="edit.php?edit=<?= $foodItem['id'] ?>">Edit</a> |
                                                    <a class="text-danger" href="?delete=<?= $foodItem['id'] ?>" onclick="return confirm('Are you sure you want to delete this food item?');">Delete</a>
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
