<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;


mysqli_query($connect, "UPDATE merchandise SET stock_status = 'out_of_stock' WHERE quantity = 0");
mysqli_query($connect, "UPDATE merchandise SET stock_status = 'in_stock' WHERE quantity > 0");

// Fetch all merchandise from `merchandise` table
$select = "SELECT m.id, m.name, m.price, m.quantity, m.stock_status, m.image, c.name AS category 
           FROM merchandise m
           LEFT JOIN category_merchandise c ON m.category_id = c.id";
$allMerchandise = mysqli_query($connect, $select);

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Delete merchandise item
    $delete = "DELETE FROM merchandise WHERE id = $id";
    mysqli_query($connect, $delete);
    
    redirect("/app/store/merchandise");
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>List All Merchandise</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item">Store</li>
                    <li class="breadcrumb-item active">Merchandise</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Merchandise List
                                <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Add New Merchandise</a>
                            </h5>

                            <!-- Responsive Table -->
                            <div class="table-responsive">
                                <table class="table table-sm table-striped datatable align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price (EGP)</th>
                                            <th>Stock</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($item = mysqli_fetch_assoc($allMerchandise)): ?>
                                            <tr>
                                                <td><?= $count++ ?></td>
                                                <td>
                                                    <?php
                                                    $imagePath = "../../../app/store/merchandise/uploads/" . htmlspecialchars($item['image']);
                                                    if (!empty($item['image']) && file_exists($imagePath)) {
                                                        echo "<img src='$imagePath' alt='".htmlspecialchars($item['name'])."' width='50'>";
                                                    } else {
                                                        echo "<img src='../../../assets/img/placeholder.png' alt='No Image' width='50'>";
                                                    }
                                                    ?>
                                                </td>
                                                <td><?= htmlspecialchars($item['name']) ?></td>
                                                <td><?= htmlspecialchars($item['category']) ?></td>
                                                <td>EGP <?= number_format($item['price'], 2) ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span><?= htmlspecialchars($item['quantity']) ?></span>
                                                        <?php if ($item['stock_status'] === 'in_stock'): ?>
                                                            <span class="badge rounded-pill bg-success px-2 py-1">In Stock</span>
                                                        <?php else: ?>
                                                            <span class="badge rounded-pill bg-danger px-2 py-1">Out of Stock</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a class="text-info" href="view.php?view=<?= $item['id'] ?>">View</a> |
                                                    <a class="text-primary" href="edit.php?edit=<?= $item['id'] ?>">Edit</a> |
                                                    <a class="text-danger" href="?delete=<?= $item['id'] ?>" onclick="return confirm('Are you sure you want to delete this merchandise?');">Delete</a>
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
