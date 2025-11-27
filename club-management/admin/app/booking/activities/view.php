<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Redirect if no view ID
if (!isset($_GET['view']) || !is_numeric($_GET['view'])) {
    redirect("/admin/app/booking/activities");
}

$id = intval($_GET['view']);

// Fetch activity
$select = "SELECT * FROM activities WHERE id = ?";
$stmt = mysqli_prepare($connect, $select);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$activity = mysqli_fetch_assoc($result);

if (!$activity) {
    redirect("/admin/app/booking/activities");
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>View Activity</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="/admin/app/booking/activities">Activities</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body pt-4">
                        <h5 class="card-title">Activity Details</h5>

                        <?php if (!empty($activity['image'])): ?>
                        <div class="text-center mb-4">
                            <img src="<?= htmlspecialchars($activity['image']) ?>" 
                                 alt="Activity Image" 
                                 class="img-fluid rounded"
                                 style="max-height: 300px;">
                        </div>
                        <?php endif; ?>

                        <ul class="list-group">
                            <li class="list-group-item">
                                <strong>Name:</strong> <?= htmlspecialchars($activity['name']) ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Description:</strong><br>
                                <?= nl2br(htmlspecialchars($activity['description'])) ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Price:</strong> <?= htmlspecialchars($activity['price']) ?> EGP
                            </li>
                            <li class="list-group-item">
                                <strong>Status:</strong> <?= ucfirst(htmlspecialchars($activity['status'])) ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Created At:</strong> <?= htmlspecialchars($activity['created_at']) ?>
                            </li>
                        </ul>

                        <div class="mt-4">
                            <a href="edit.php?edit=<?= $activity['id'] ?>" class="btn btn-primary">Edit</a>
                            <a href="index.php" class="btn btn-secondary">Back to List</a>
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