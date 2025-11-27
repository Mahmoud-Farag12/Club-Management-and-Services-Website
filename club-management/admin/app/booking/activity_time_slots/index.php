<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;

// Fetch all activity time slots along with playground details
$query = "SELECT ats.id, ats.start_time, ats.end_time, ats.price, ats.status, ats.created_at, 
                 pg.name AS playground_name, pg.location AS playground_location 
          FROM activity_time_slots ats 
          JOIN playgrounds pg ON ats.playground_id = pg.id";
$allTimeSlots = mysqli_query($connect, $query);

// Handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($connect, "DELETE FROM activity_time_slots WHERE id = $id");
    redirect("app/booking/activity_time_slots");
}
?>

<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Activity Time Slots</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                    <li class="breadcrumb-item">Booking</li>
                    <li class="breadcrumb-item active">Activity Time Slots</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                Activity Time Slot List
                                <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Add Time Slot</a>
                            </h5>

                            <div class="table-responsive">
                                <table class="table table-sm table-striped datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Playground</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($slot = mysqli_fetch_assoc($allTimeSlots)): ?>
                                            <tr>
                                                <td><?= $count++ ?></td>
                                                <td><?= htmlspecialchars($slot['playground_name']) ?> (<?= htmlspecialchars($slot['playground_location']) ?>)</td>
                                                <td><?= date("h:i A", strtotime($slot['start_time'])) ?></td>
                                                <td><?= date("h:i A", strtotime($slot['end_time'])) ?></td>
                                                <td><?= htmlspecialchars($slot['price']) ?></td>
                                                <td>
                                                    <?php
                                                    $status = strtolower($slot['status']);
                                                    echo $status === 'available'
                                                        ? '<span class="badge bg-success">Available</span>'
                                                        : '<span class="badge bg-secondary">Booked</span>';
                                                    ?>
                                                </td>
                                                <td><?= htmlspecialchars($slot['created_at']) ?></td>
                                                <td>
                                                    <a class="text-info" href="view.php?view=<?= $slot['id'] ?>">View</a> |
                                                    <a class="text-primary" href="edit.php?edit=<?= $slot['id'] ?>">Edit</a> |
                                                    <a class="text-danger" href="?delete=<?= $slot['id'] ?>" onclick="return confirm('Delete this time slot?')">Delete</a>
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