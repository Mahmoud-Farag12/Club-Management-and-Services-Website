<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;

// Fetch all playgrounds with activity name
$query = "SELECT playgrounds.*, activities.name AS activity_name 
          FROM playgrounds 
          JOIN activities ON playgrounds.activity_id = activities.id";
$allPlaygrounds = mysqli_query($connect, $query);

// Handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($connect, "DELETE FROM playgrounds WHERE id = $id");
    redirect("app/booking/playgrounds/");
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>All Playgrounds</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item active">Playgrounds</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Playground List
                            <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Add Playground</a>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Activity</th>
                                        <th>Location</th>
                                        <th>Capacity</th>
                                        <th>Type</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while ($pg = mysqli_fetch_assoc($allPlaygrounds)): ?>
                                    <tr>
                                        <td><?= $count++ ?></td>
                                        <td><?= htmlspecialchars($pg['name']) ?></td>
                                        <td><?= htmlspecialchars($pg['activity_name']) ?></td>
                                        <td><?= htmlspecialchars($pg['location']) ?></td>
                                        <td><?= htmlspecialchars($pg['capacity']) ?></td>
                                        <td><?= htmlspecialchars($pg['type']) ?></td>
                                        <td><?= htmlspecialchars($pg['created_at']) ?></td>
                                        <td>
                                            <a class="text-info" href="view.php?view=<?= $pg['id'] ?>">View</a> |
                                            <a class="text-primary" href="edit.php?edit=<?= $pg['id'] ?>">Edit</a> |
                                            <a class="text-danger" href="?delete=<?= $pg['id'] ?>" onclick="return confirm('Delete this playground?')">Delete</a>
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
