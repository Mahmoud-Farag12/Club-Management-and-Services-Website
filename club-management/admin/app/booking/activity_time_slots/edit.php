<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$errors = [];
$start_time = $end_time = $price = $status = $playground_id = "";
$time_slot_id = intval($_GET['edit']);  // Get the ID of the time slot to be edited

// Fetch the existing time slot data
$query = "SELECT ats.*, pg.name AS playground_name 
          FROM activity_time_slots ats 
          JOIN playgrounds pg ON ats.playground_id = pg.id 
          WHERE ats.id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $time_slot_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$time_slot = mysqli_fetch_assoc($result);

if (!$time_slot) {
    // Redirect if the time slot doesn't exist
    redirect("app/booking/activity_time_slots");
}

// Fetch all playgrounds for dropdown selection
$playgrounds = mysqli_query($connect, "SELECT id, name FROM playgrounds");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_time = trim($_POST['start_time']);
    $end_time = trim($_POST['end_time']);
    $price = floatval($_POST['price']);
    $status = trim($_POST['status']);
    $playground_id = intval($_POST['playground_id']);

    // Validate input fields
    if (empty($start_time)) $errors[] = "Start time is required.";
    if (empty($end_time)) $errors[] = "End time is required.";
    if ($price <= 0) $errors[] = "Price must be a positive number.";
    if (empty($status)) $errors[] = "Status is required.";
    if ($playground_id <= 0) $errors[] = "Please select a valid playground.";

    if (empty($errors)) {
        // Update the time slot in the database
        $update = "UPDATE activity_time_slots 
                   SET playground_id = ?, start_time = ?, end_time = ?, price = ?, status = ? 
                   WHERE id = ?";
        $stmt = mysqli_prepare($connect, $update);
        mysqli_stmt_bind_param($stmt, "issdsi", $playground_id, $start_time, $end_time, $price, $status, $time_slot_id);
        mysqli_stmt_execute($stmt);
        redirect("app/booking/activity_time_slots");
    }
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Activity Time Slot</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="index.php">Activity Time Slots</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body pt-4">
                        <h5 class="card-title">Edit Time Slot Info</h5>

                        <!-- Display validation errors if any -->
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= htmlspecialchars($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <!-- Form to edit an existing time slot -->
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Playground</label>
                                <select name="playground_id" class="form-select" required>
                                    <?php while ($playground = mysqli_fetch_assoc($playgrounds)): ?>
                                        <option value="<?= $playground['id'] ?>" <?= $playground_id == $playground['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($playground['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="start_time" class="form-control" value="<?= htmlspecialchars($time_slot['start_time']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">End Time</label>
                                <input type="time" name="end_time" class="form-control" value="<?= htmlspecialchars($time_slot['end_time']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price (EGP)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($time_slot['price']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="available" <?= $time_slot['status'] == 'available' ? 'selected' : '' ?>>Available</option>
                                    <option value="booked" <?= $time_slot['status'] == 'booked' ? 'selected' : '' ?>>Booked</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">Save Changes</button>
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
