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

if (isset($_GET['view'])) {
    $id = $_GET['view'];

    $select = "SELECT 
                  members.*, 
                  users.name AS user_name, 
                  users.email AS user_email 
               FROM members 
               JOIN users ON members.user_id = users.id 
               WHERE members.id = $id 
               LIMIT 1";

    $member = mysqli_query($connect, $select);
    $data = mysqli_fetch_assoc($member);
}
?>

<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Member Details</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">Members</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body pt-4">
                        <h5 class="card-title text-center">Member Information</h5>
                        <ul class="list-group">
                            <li class="list-group-item"><strong>User Name:</strong> <?= htmlspecialchars($data['user_name']) ?></li>
                            <li class="list-group-item"><strong>User Email:</strong> <?= htmlspecialchars($data['user_email']) ?></li>
                            <li class="list-group-item"><strong>Membership Number:</strong> <?= htmlspecialchars($data['membership_number']) ?></li>
                            <li class="list-group-item"><strong>Status:</strong> <?= ucfirst($data['status']) ?></li>
                            <li class="list-group-item"><strong>Start Date:</strong> <?= $data['start_date'] ?></li>
                            <li class="list-group-item"><strong>End Date:</strong> <?= $data['end_date'] ?></li>
                            <li class="list-group-item"><strong>Created At:</strong> <?= $data['created_at'] ?></li>
                        </ul>
                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-secondary">Back to List</a>
                        </div>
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
