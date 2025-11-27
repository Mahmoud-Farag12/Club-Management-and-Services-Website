<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id']);
    $activity_id = intval($_POST['activity_id']);
    $time_slot_id = intval($_POST['time_slot_id']);
    $playground_id = intval($_POST['playground_id']);
    $booking_date = trim($_POST['booking_date']);
    $status = trim($_POST['status']);
    $created_at = date('Y-m-d H:i:s');

    // Validate fields
    if ($user_id <= 0) $errors[] = "Please select a valid user.";
    if ($activity_id <= 0) $errors[] = "Please select a valid activity.";
    if ($time_slot_id <= 0) $errors[] = "Please select a valid time slot.";
    if ($playground_id <= 0) $errors[] = "Please select a valid playground.";
    if (empty($booking_date)) $errors[] = "Booking date is required.";
    if (empty($status)) $errors[] = "Status is required.";

    if (empty($errors)) {
        $insert_query = "INSERT INTO activity_bookings 
            (user_id, activity_id, playground_id, booking_date, status, time_slot_id, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $insert_query);
        mysqli_stmt_bind_param($stmt, "iiissis", $user_id, $activity_id, $playground_id, $booking_date, $status, $time_slot_id, $created_at);
        $success = mysqli_stmt_execute($stmt);

        if ($success) {
            redirect("app/booking/bookings/");
        } else {
            $errors[] = "Failed to create the booking.";
        }
    }
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Create Booking</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="index.php">Activity Bookings</a></li>
                <li class="breadcrumb-item active">Create</li>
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

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">User</label>
                                <select name="user_id" class="form-select" required>
                                    <option value="">Select User</option>
                                    <?php
                                    $users = mysqli_query($connect, "SELECT id, username FROM users");
                                    while ($user = mysqli_fetch_assoc($users)): ?>
                                        <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['username']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Activity</label>
                                <select name="activity_id" class="form-select" required>
                                    <option value="">Select Activity</option>
                                    <?php
                                    $activities = mysqli_query($connect, "SELECT id, name FROM activities");
                                    while ($activity = mysqli_fetch_assoc($activities)): ?>
                                        <option value="<?= $activity['id'] ?>"><?= htmlspecialchars($activity['name']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Time Slot</label>
                                <select name="time_slot_id" class="form-select" required>
                                    <option value="">Select Time Slot</option>
                                    <?php
                                    $time_slots = mysqli_query($connect, "SELECT id, start_time FROM activity_time_slots");
                                    while ($slot = mysqli_fetch_assoc($time_slots)): ?>
                                        <option value="<?= $slot['id'] ?>"><?= htmlspecialchars($slot['start_time']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Playground</label>
                                <select name="playground_id" class="form-select" required>
                                    <option value="">Select Playground</option>
                                    <?php
                                    $playgrounds = mysqli_query($connect, "SELECT id, name FROM playgrounds");
                                    while ($pg = mysqli_fetch_assoc($playgrounds)): ?>
                                        <option value="<?= $pg['id'] ?>"><?= htmlspecialchars($pg['name']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Booking Date</label>
                                <input type="date" name="booking_date" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Confirmed">Confirmed</option>
                                    <option value="Cancelled">Cancelled</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">Create Booking</button>
                            <a href="index.php" class="btn btn-secondary">Cancel</a>
                        </form>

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
