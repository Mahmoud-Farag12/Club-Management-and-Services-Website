<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;

// Fetch all categories from `category_merchandise`
$select = "SELECT id, name, description FROM category_merchandise";
$allCategories = mysqli_query($connect, $select);

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete = "DELETE FROM category_merchandise WHERE id = $id";
    mysqli_query($connect, $delete);
    redirect("/app/store/categories");
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>List All Categories</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item">Store</li>
                    <li class="breadcrumb-item active">Category Merchandise</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                List Categories
                                <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Create New</a>
                            </h5>

                            <!-- Responsive Table -->
                            <div class="table-responsive">
                                <table class="table table-sm table-striped datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($item = mysqli_fetch_assoc($allCategories)): ?>
                                            <tr>
                                                <td><?= $count++ ?></td>
                                                <td><?= htmlspecialchars($item['name']) ?></td>
                                                <td><?= htmlspecialchars($item['description']) ?></td>
                                                <td>
                                                    <a class="text-danger" href="?delete=<?= $item['id'] ?>" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a> |
                                                    <a class="text-info" href="view.php?view=<?= $item['id'] ?>">View</a> |
                                                    <a class="text-warning" href="edit.php?edit=<?= $item['id'] ?>">Edit</a>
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
