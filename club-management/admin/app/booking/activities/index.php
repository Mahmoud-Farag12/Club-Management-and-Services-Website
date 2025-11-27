<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;

// Fetch all activities
$select = "SELECT * FROM activities";
$allActivities = mysqli_query($connect, $select);

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Delete activity
    $delete = "DELETE FROM activities WHERE id = $id";
    mysqli_query($connect, $delete);

    redirect("app/booking/activities/");
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>All Activities</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item active">Activities</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Activities List
                            <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Add Activity</a>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while ($activity = mysqli_fetch_assoc($allActivities)): ?>
                                    <tr>
                                        <td><?= $count++ ?></td>
                                        <td>
                                            <?php if (!empty($activity['image'])): ?>
                                                <img src="<?= htmlspecialchars($activity['image']) ?>" 
                                                     alt="Activity Image" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <div style="width: 50px; height: 50px; background: #f8f9fa;"></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($activity['name']) ?></td>
                                        <td><?= htmlspecialchars($activity['description']) ?></td>
                                        <td><?= htmlspecialchars($activity['price']) ?> EGP</td>
                                        <td><?= htmlspecialchars($activity['status']) ?></td>
                                        <td><?= htmlspecialchars($activity['created_at']) ?></td>
                                        <td>
                                            <a class="text-info" href="view.php?view=<?= $activity['id'] ?>">View</a> |
                                            <a class="text-primary" href="edit.php?edit=<?= $activity['id'] ?>">Edit</a> |
                                            <a class="text-danger" href="?delete=<?= $activity['id'] ?>" onclick="return confirm('Delete this activity?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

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