<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

$errors = [];
$name = $type = $status = $start_date = $end_date = '';
$logo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $status = $_POST['status'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // File Upload Handling
    if (!empty($_FILES['logo']['name'])) {
        $uploadDir = './uploads/';
        $logo = time() . '_' . basename($_FILES['logo']['name']);
        $targetFile = $uploadDir . $logo;

        if (!move_uploaded_file($_FILES['logo']['tmp_name'], $targetFile)) {
            $errors[] = "Failed to upload logo.";
        }
    } else {
        $errors[] = "Logo is required.";
    }

    // Validation
    if (empty($name)) $errors[] = "Sponsor name is required.";
    if (empty($type)) $errors[] = "Type is required.";
    if (empty($status)) $errors[] = "Status is required.";
    if (empty($start_date) || empty($end_date)) $errors[] = "Start and End dates are required.";

    if (empty($errors)) {
        $insert = "INSERT INTO sponsorships (name, logo, type, status, start_date, end_date)
                   VALUES ('$name', '$logo', '$type', '$status', '$start_date', '$end_date')";
        mysqli_query($connect, $insert);
        redirect("/app/sponsorship");
    }
}
?>

<body>
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Add Sponsor</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Sponsorship</li>
                <li class="breadcrumb-item active">Add</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Sponsor Info</h5>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul>
                                    <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Sponsor Name</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Logo</label>
                                <input type="file" name="logo" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select">
                                    <option value="gold" <?= $type == 'gold' ? 'selected' : '' ?>>Gold</option>
                                    <option value="silver" <?= $type == 'silver' ? 'selected' : '' ?>>Silver</option>
                                    <option value="bronze" <?= $type == 'bronze' ? 'selected' : '' ?>>Bronze</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" <?= $status == 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= $status == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">End Date</label>
                                    <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Add Sponsor</button>
                            <a href="index.php" class="btn btn-secondary">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once '../../shared/footer.php'; ?>
<?php include_once '../../shared/script.php'; ?>
</body>
</html>
