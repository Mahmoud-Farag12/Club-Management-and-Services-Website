<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

$errors = [];
$id = $_GET['edit'] ?? null;

if (!$id || !is_numeric($id)) {
    redirect('app/booking/playgrounds');
}

$query = "SELECT * FROM playgrounds WHERE id = $id LIMIT 1";
$result = mysqli_query($connect, $query);
$playground = mysqli_fetch_assoc($result);

if (!$playground) {
    redirect('app/booking/playgrounds');
}

// Fetch activities for dropdown
$activities = mysqli_query($connect, "SELECT id, name FROM activities");

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $type = trim($_POST['type']);
    $location = trim($_POST['location']);
    $capacity = intval($_POST['capacity']);
    $activity_id = intval($_POST['activity_id']);

    if (empty($name)) $errors[] = "Name is required.";
    if (empty($type)) $errors[] = "Type is required.";
    if (empty($location)) $errors[] = "Location is required.";
    if ($capacity <= 0) $errors[] = "Capacity must be positive.";
    if ($activity_id <= 0) $errors[] = "Please select a valid activity.";

    if (empty($errors)) {
        $update = "UPDATE playgrounds SET name = ?, type = ?, location = ?, capacity = ?, activity_id = ? WHERE id = ?";
        $stmt = mysqli_prepare($connect, $update);
        mysqli_stmt_bind_param($stmt, "sssiii", $name, $type, $location, $capacity, $activity_id, $id);
        mysqli_stmt_execute($stmt);
        redirect("app/booking/playgrounds");
    }
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Playground</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item">Booking</li>
                <li class="breadcrumb-item"><a href="/admin/app/booking/playgrounds">Playgrounds</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body pt-4">
                        <h5 class="card-title">Update Playground</h5>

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
                                <label class="form-label">Playground Name</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($playground['name']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($playground['location']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Capacity</label>
                                <input type="number" name="capacity" class="form-control" value="<?= htmlspecialchars($playground['capacity']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Type</label>
                                <input type="text" name="type" class="form-control" value="<?= htmlspecialchars($playground['type']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Activity</label>
                                <select name="activity_id" class="form-select" required>
                                    <option value="">Select Activity</option>
                                    <?php while ($activity = mysqli_fetch_assoc($activities)): ?>
                                        <option value="<?= $activity['id'] ?>" <?= $playground['activity_id'] == $activity['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($activity['name']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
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
