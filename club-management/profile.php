<?php
include_once 'vendor/env.php';
include_once 'vendor/functions.php';
include_once 'shared/head.php';
include_once 'shared/header.php';
if (isset($_GET['action']) && $_GET['action'] == 'signout') {
    session_unset();
    session_destroy();
    redirect('login.php');
}
global $connect;

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Fetch member or guest details
$role = strtolower($user['role']);
if ($role === 'member') {
    $query = "SELECT * FROM members WHERE user_id = ?";
} elseif ($role === 'guest') {
    $query = "SELECT * FROM guests WHERE user_id = ?";
}
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$details = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<style>
    .profile-image {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 1rem;
        border: 3px solid #007bff;
    }
</style>

<main class="container mt-5">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <h3 class="mb-4">Welcome  <?= htmlspecialchars($user['name']) ?></h3>
            <img src="<?= base_url('admin/app/users/uploads/' . $user['image']) ?>" class="profile-image" alt="Profile Image">

            <div class="row mt-4 text-start">
                <div class="col-md-6">
                    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                    <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
                    <p><strong>Role:</strong> <?= ucfirst($user['role']) ?></p>
                </div>
            </div>

            <?php if ($role === 'member'): ?>
                <hr>
                <h5 class="mt-4">Membership Details</h5>
                <p><strong>Membership Number:</strong> <?= $details['membership_number'] ?></p>
                <p><strong>Status:</strong> <?= ucfirst($details['status']) ?></p>
                <p><strong>Start Date:</strong> <?= $details['start_date'] ?></p>
                <p><strong>End Date:</strong> <?= $details['end_date'] ?></p>
            <?php elseif ($role === 'guest'): ?>
                <hr>
                <h5 class="mt-4">Guest Info</h5>
                <p><strong>Registered On:</strong> <?= $details['register_date'] ?></p>
            <?php endif; ?>
            <br>
            <!-- <a href="logout.php" class="btn btn-outline-danger mt-4">Logout</a> -->
            <a href="update_profile.php" class="btn btn-primary mt-4 me-2"><span>Edit Profile</span></a>
            <a href="?action=signout" class="btn btn-outline-danger mt-4"><span>Sign Out</span></a>
        </div>
        <br>
    </div>
</main>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>