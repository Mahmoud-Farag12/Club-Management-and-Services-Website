<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$errors = [];
$start_time = $end_time = $price = $status = $playground_id = "";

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
        // Insert new time slot into the database
        $insert = "INSERT INTO activity_time_slots (playground_id, start_time, end_time, price, status) 
                   VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $insert);
        mysqli_stmt_bind_param($stmt, "issds", $playground_id, $start_time, $end_time, $price, $status);
        mysqli_stmt_execute($stmt);
        redirect("app/booking/activity_time_slots/");
    }
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Add Activity Time Slot</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="index.php">Activity Time Slots</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body pt-4">
                        <h5 class="card-title">Time Slot Info</h5>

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

                        <!-- Form to add a new activity time slot -->
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Playground</label>
                                <select name="playground_id" class="form-select" required>
                                    <option value="">Select Playground</option>
                                    <?php while ($playground = mysqli_fetch_assoc($playgrounds)): ?>
                                        <option value="<?= $playground['id'] ?>" <?= $playground_id == $playground['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($playground['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="start_time" class="form-control" value="<?= htmlspecialchars($start_time) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">End Time</label>
                                <input type="time" name="end_time" class="form-control" value="<?= htmlspecialchars($end_time) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price (EGP)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($price) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="">Select Status</option>
                                    <option value="available" <?= $status == 'available' ? 'selected' : '' ?>>Available</option>
                                    <option value="booked" <?= $status == 'booked' ? 'selected' : '' ?>>Booked</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">Add Time Slot</button>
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
