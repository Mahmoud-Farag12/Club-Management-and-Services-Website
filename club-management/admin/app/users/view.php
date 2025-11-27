<!DOCTYPE html>
<html lang="en">
<?php include_once '../../shared/head.php'; ?>

<body>
    <?php
    include_once '../../shared/header.php';
    include_once '../../shared/aside.php';
    include_once '../../vendor/env.php';
    include_once '../../vendor/functions.php';

    if (!isset($_GET['view']) || !is_numeric($_GET['view'])) {
        header("Location: " . admin_url('app/users/index.php'));
        exit;
    }

    $id = intval($_GET['view']);

    // Fetch all user details including membership information
    $stmt = mysqli_prepare($connect, "SELECT u.*, m.membership_number, m.start_date, m.end_date, m.status FROM users u LEFT JOIN members m ON u.id = m.user_id WHERE u.id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {
        header("Location: " . admin_url('app/users/index.php'));
        exit;
    }

    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>User Profile</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= admin_url('index.php') ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= admin_url('app/users/index.php') ?>">Users</a></li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body p-4 text-center">
                            <div class="profile-header">
                                <img src="<?= admin_url('app/users/uploads/' . htmlspecialchars($user['image'])) ?>" 
                                     alt="User Image" class="rounded-circle border shadow-sm mb-3" width="130" height="130"
                                     onerror="this.onerror=null; this.src='<?= admin_url('assets/img/default-user.png') ?>';">
                                <h4 class="text-primary"> <?= htmlspecialchars($user['name']) ?> </h4>
                                <span class="badge bg-info"> <?= htmlspecialchars($user['role']) ?> </span>
                            </div>
                            <hr class="my-4">
                            <div class="row text-start">
                                <div class="col-md-6 mb-2">
                                    <strong>Email:</strong> <?= htmlspecialchars($user['email']) ?>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Username:</strong> <?= htmlspecialchars($user['username']) ?>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Address:</strong> <?= htmlspecialchars($user['address']) ?>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Joined:</strong> <?= htmlspecialchars($user['created_at']) ?>
                                </div>
                                <?php if (!empty($user['membership_number'])) : ?>
                                    <div class="col-md-6 mb-2">
                                        <strong>Membership Number:</strong> <?= htmlspecialchars($user['membership_number']) ?>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Start Date:</strong> <?= htmlspecialchars($user['start_date']) ?>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>End Date:</strong> <?= htmlspecialchars($user['end_date']) ?>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Status:</strong> 
                                        <span class="badge bg-<?= $user['status'] == 'active' ? 'success' : 'danger' ?>">
                                            <?= htmlspecialchars($user['status']) ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-footer text-center bg-light">
                            <a href="<?= admin_url('app/users/index.php') ?>" class="btn btn-secondary px-4">Back</a>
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
