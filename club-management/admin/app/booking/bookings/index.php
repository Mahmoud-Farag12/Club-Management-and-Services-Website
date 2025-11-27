<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$count = 1;

// Fetch all activity bookings with joins including playground
$query = "SELECT ab.id, ab.booking_date, ab.status, ab.created_at, 
                 u.username AS user_name, 
                 a.name AS activity_name, 
                 ats.start_time AS time_slot_start, 
                 p.name AS playground_name
          FROM activity_bookings ab
          JOIN users u ON ab.user_id = u.id
          JOIN activities a ON ab.activity_id = a.id
          JOIN activity_time_slots ats ON ab.time_slot_id = ats.id
          JOIN playgrounds p ON ab.playground_id = p.id";

$allBookings = mysqli_query($connect, $query);

// Handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($connect, "DELETE FROM activity_bookings WHERE id = $id");
    redirect("app/booking/bookings/");
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Activity Bookings</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item active">Activity Bookings</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Activity Booking List
                            <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Add Booking</a>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Activity</th>
                                        <th>Playground</th>
                                        <th>Time Slot</th>
                                        <th>Booking Date</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while ($booking = mysqli_fetch_assoc($allBookings)): ?>
                                    <tr>
                                        <td><?= $count++ ?></td>
                                        <td><?= htmlspecialchars($booking['user_name']) ?></td>
                                        <td><?= htmlspecialchars($booking['activity_name']) ?></td>
                                        <td><?= htmlspecialchars($booking['playground_name']) ?></td>
                                        <td><?= htmlspecialchars($booking['time_slot_start']) ?></td>
                                        <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                                        <td><?= htmlspecialchars($booking['status']) ?></td>
                                        <td><?= htmlspecialchars($booking['created_at']) ?></td>
                                        <td>
                                            <a class="text-info" href="view.php?view=<?= $booking['id'] ?>">View</a> |
                                            <a class="text-primary" href="edit.php?edit=<?= $booking['id'] ?>">Edit</a> |
                                            <a class="text-danger" href="?delete=<?= $booking['id'] ?>" onclick="return confirm('Delete this booking?')">Delete</a>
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
