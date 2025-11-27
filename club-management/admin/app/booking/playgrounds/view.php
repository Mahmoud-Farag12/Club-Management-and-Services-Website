<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Fetch the specific playground details based on the ID
if (isset($_GET['view'])) {
    $id = intval($_GET['view']);
    $query = "SELECT playgrounds.*, activities.name AS activity_name 
              FROM playgrounds 
              JOIN activities ON playgrounds.activity_id = activities.id 
              WHERE playgrounds.id = $id";
    $playground = mysqli_query($connect, $query);
    if (mysqli_num_rows($playground) > 0) {
        $pg = mysqli_fetch_assoc($playground);
    } else {
        redirect("/admin/app/booking/playgrounds");
    }
} else {
    redirect("/admin/app/booking/playgrounds");
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>View Playground</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="index.php">Playgrounds</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($pg['name']) ?> Details</h5>

                        <table class="table">
                            <tr>
                                <th>Name</th>
                                <td><?= htmlspecialchars($pg['name']) ?></td>
                            </tr>
                            <tr>
                                <th>Activity</th>
                                <td><?= htmlspecialchars($pg['activity_name']) ?></td>
                            </tr>
                            <tr>
                                <th>Location</th>
                                <td><?= htmlspecialchars($pg['location']) ?></td>
                            </tr>
                            <tr>
                                <th>Capacity</th>
                                <td><?= htmlspecialchars($pg['capacity']) ?></td>
                            </tr>
                            <tr>
                                <th>Type</th>
                                <td><?= htmlspecialchars($pg['type']) ?></td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td><?= htmlspecialchars($pg['created_at']) ?></td>
                            </tr>
                        </table>

                        <a href="edit.php?edit=<?= $pg['id'] ?>" class="btn btn-primary">Edit</a>
                        <a href="index.php" class="btn btn-secondary">Back to List</a>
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
