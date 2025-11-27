<!DOCTYPE html>
<html lang="en">
<?php 
include_once '../../shared/head.php'; 
auth();
check_admin_session();
?>

<body>
<?php
include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

// Get current data
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $select = "SELECT * FROM members WHERE id = $id LIMIT 1";
    $memberData = mysqli_query($connect, $select);
    $row = mysqli_fetch_assoc($memberData);
}

// Update data
if (isset($_POST['update'])) {
    $user_id = $_POST['user_id'];
    $membership_number = $_POST['membership_number'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $status = $_POST['status'];

    $update = "UPDATE members 
               SET user_id = $user_id, membership_number = '$membership_number',
                   start_date = '$start_date', end_date = '$end_date',
                   status = '$status' 
               WHERE id = $id";

    mysqli_query($connect, $update);
    redirect("/app/members");
}
?>

<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Member</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">Members</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body pt-4">
                        <h5 class="card-title">Edit Member Details</h5>

                        <form method="POST">
                            <!-- Select User -->
                            <div class="mb-3">
                                <label class="form-label">User</label>
                                <select name="user_id" class="form-select" required>
                                    <option disabled>Select user</option>
                                    <?php
                                    $users = mysqli_query($connect, "SELECT id, name FROM users");
                                    foreach ($users as $user) {
                                        $selected = $user['id'] == $row['user_id'] ? 'selected' : '';
                                        echo "<option value='{$user['id']}' $selected>{$user['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Membership Number -->
                            <div class="mb-3">
                                <label class="form-label">Membership Number</label>
                                <input type="text" name="membership_number" class="form-control" value="<?= $row['membership_number'] ?>" required>
                            </div>

                            <!-- Start Date -->
                            <div class="mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="<?= $row['start_date'] ?>" required>
                            </div>

                            <!-- End Date -->
                            <div class="mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="<?= $row['end_date'] ?>" required>
                            </div>

                            <!-- Status -->
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="active" <?= $row['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= $row['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                    <option value="expired" <?= $row['status'] == 'expired' ? 'selected' : '' ?>>Expired</option>
                                </select>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="update" class="btn btn-primary">Update</button>
                            <a href="index.php" class="btn btn-secondary">Cancel</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->

<?php include_once '../../shared/footer.php'; ?>
<?php include_once '../../shared/script.php'; ?>
</body>
</html>
