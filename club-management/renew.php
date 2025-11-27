<?php
session_start();
include_once 'vendor/env.php';
include_once 'vendor/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    redirect('/login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch member details
$select = "SELECT 
              m.*, 
              u.name AS user_name,
              u.email AS user_email
           FROM members m
           JOIN users u ON m.user_id = u.id
           WHERE m.user_id = ?";

$stmt = mysqli_prepare($connect, $select);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    redirect('/index.php');
}

$member = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Calculate days remaining
$end_date = new DateTime($member['end_date']);
$today = new DateTime();
$days_remaining = $today->diff($end_date)->days;

// Check if membership is expiring soon (within 10 days)
$expiring_soon = $days_remaining <= 10 && $days_remaining > 0;

// Handle renewal submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_end_date = date('Y-m-d', strtotime($_POST['end_date']));
    $status = 'active';
    
    $update = "UPDATE members SET end_date = ?, status = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($connect, $update);
    mysqli_stmt_bind_param($stmt, "ssi", $new_end_date, $status, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Membership renewed successfully!";
        redirect('/index.php');
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renew Membership - Club Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .membership-card {
            max-width: 800px;
            margin: 2rem auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
    </style>
</head>
<body>
    <?php include_once 'shared/header.php'; ?>

    <div class="container py-5">
        <div class="card membership-card">
            <div class="card-body">
                <h2 class="card-title text-center mb-4">Membership Details</h2>
                
                <?php if ($expiring_soon): ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Your membership will expire in <?= $days_remaining ?> days!
                </div>
                <?php endif; ?>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Member Name:</strong> <?= htmlspecialchars($member['user_name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($member['user_email']) ?></p>
                        <p><strong>Membership Number:</strong> <?= htmlspecialchars($member['membership_number']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Current Status:</strong> 
                            <span class="badge bg-<?= $member['status'] === 'active' ? 'success' : 'danger' ?> status-badge">
                                <?= ucfirst($member['status']) ?>
                            </span>
                        </p>
                        <p><strong>Start Date:</strong> <?= htmlspecialchars($member['start_date']) ?></p>
                        <p><strong>End Date:</strong> <?= htmlspecialchars($member['end_date']) ?></p>
                    </div>
                </div>

                <form method="POST" class="row g-3">
                    <div class="col-md-6 mx-auto">
                        <label class="form-label">New End Date</label>
                        <input type="date" name="end_date" class="form-control" required 
                               min="<?= date('Y-m-d') ?>" 
                               value="<?= date('Y-m-d', strtotime('+1 year')) ?>">
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary px-4">Renew Membership</button>
                        <a href="/index.php" class="btn btn-secondary px-4">Back to Home</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include_once 'shared/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
