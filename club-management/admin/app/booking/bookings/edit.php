<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$errors = [];
$booking = null;
$booking_id = null;

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $booking_id = intval($_GET['edit']);

    // Fetch booking details
    $stmt = mysqli_prepare($connect, "
        SELECT ab.id, ab.booking_date, ab.status, ab.user_id, ab.activity_id, ab.time_slot_id, 
               ab.created_at, u.username AS user_name, a.name AS activity_name, ats.start_time AS time_slot_start
        FROM activity_bookings ab
        JOIN users u ON ab.user_id = u.id
        JOIN activities a ON ab.activity_id = a.id
        JOIN activity_time_slots ats ON ab.time_slot_id = ats.id
        WHERE ab.id = ?
    ");
    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $booking = mysqli_fetch_assoc($result);

    if (!$booking) {
        redirect("app/booking/bookings/");
    }
} else {
    redirect("app/booking/bookings/");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = trim($_POST['status']);
    $activity_id = intval($_POST['activity_id']);
    $time_slot_id = intval($_POST['time_slot_id']);

    if (empty($status)) $errors[] = "Status is required.";
    if ($activity_id <= 0) $errors[] = "Please select a valid activity.";
    if ($time_slot_id <= 0) $errors[] = "Please select a valid time slot.";

    if (empty($errors)) {
        $update_query = "UPDATE activity_bookings SET status = ?, activity_id = ?, time_slot_id = ? WHERE id = ?";
        $stmt = mysqli_prepare($connect, $update_query);
        mysqli_stmt_bind_param($stmt, "siii", $status, $activity_id, $time_slot_id, $booking_id);
        $success = mysqli_stmt_execute($stmt);

        if ($success) {
            redirect("app/booking/bookings/");
        } else {
            $errors[] = "Failed to update the booking.";
        }
    }
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Booking</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="index.php">Activity Bookings</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body pt-4">
                        <h5 class="card-title">Booking Info</h5>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= htmlspecialchars($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if ($booking): ?>
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">User</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($booking['user_name']) ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Activity</label>
                                    <select name="activity_id" class="form-select" required>
                                        <option value="">Select Activity</option>
                                        <?php
                                        $activities = mysqli_query($connect, "SELECT id, name FROM activities");
                                        while ($activity = mysqli_fetch_assoc($activities)): ?>
                                            <option value="<?= $activity['id'] ?>" <?= $activity['id'] == $booking['activity_id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($activity['name']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Time Slot</label>
                                    <select name="time_slot_id" class="form-select" required>
                                        <option value="">Select Time Slot</option>
                                        <?php
                                        $playground_id_query = "SELECT playground_id FROM activity_time_slots WHERE id = ?";
                                        $stmt_slot = mysqli_prepare($connect, $playground_id_query);
                                        mysqli_stmt_bind_param($stmt_slot, "i", $booking['time_slot_id']);
                                        mysqli_stmt_execute($stmt_slot);
                                        $result_slot = mysqli_stmt_get_result($stmt_slot);
                                        $playground_row = mysqli_fetch_assoc($result_slot);

                                        if ($playground_row) {
                                            $playground_id = $playground_row['playground_id'];
                                            $time_slots = mysqli_query($connect, "SELECT id, start_time FROM activity_time_slots WHERE playground_id = $playground_id");

                                            while ($slot = mysqli_fetch_assoc($time_slots)): ?>
                                                <option value="<?= $slot['id'] ?>" <?= $slot['id'] == $booking['time_slot_id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($slot['start_time']) ?>
                                                </option>
                                            <?php endwhile;
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="Pending" <?= $booking['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Confirmed" <?= $booking['status'] == 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                        <option value="Cancelled" <?= $booking['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-success">Update Booking</button>
                                <a href="index.php" class="btn btn-secondary">Cancel</a>
                            </form>
                        <?php else: ?>
                            <p class="text-danger">Booking not found.</p>
                        <?php endif; ?>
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
