<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

// Get the booking ID from the query string
if (isset($_GET['view'])) {
    $booking_id = intval($_GET['view']);
} else {
    redirect('index.php');
}

// Fetch booking details
$query = "SELECT ab.id, ab.user_id, ab.activity_id, ab.playground_id, ab.time_slot_id, ab.booking_date, ab.status, ab.created_at, 
                 u.username AS user_name, 
                 a.name AS activity_name, 
                 p.name AS playground_name, 
                 ats.start_time, ats.end_time 
          FROM activity_bookings ab
          JOIN users u ON ab.user_id = u.id
          JOIN activities a ON ab.activity_id = a.id
          JOIN playgrounds p ON ab.playground_id = p.id
          JOIN activity_time_slots ats ON ab.time_slot_id = ats.id
          WHERE ab.id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $booking_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    redirect('index.php');
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>View Booking</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="index.php">Activity Bookings</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body pt-4">
                        <h5 class="card-title">Booking Details</h5>

                        <div class="mb-3">
                            <label class="form-label">User</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($booking['user_name']) ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Activity</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($booking['activity_name']) ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Playground</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($booking['playground_name']) ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Time Slot</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($booking['start_time']) ?> - <?= htmlspecialchars($booking['end_time']) ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Booking Date</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($booking['booking_date']) ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($booking['status']) ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Created At</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($booking['created_at']) ?>" readonly>
                        </div>

                        <div class="mt-3">
                            <a href="index.php" class="btn btn-secondary">Back to Bookings</a>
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
