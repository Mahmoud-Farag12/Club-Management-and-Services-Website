<?php
// Enable error reporting at the top
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';
include_once '../../vendor/mail_config.php';

// Fetch membership request
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($connect, $_GET['id']);
    $result = mysqli_query($connect, "SELECT * FROM membership_request WHERE id = '$id'");
    
    if (!$result) {
        die("Database query failed: " . mysqli_error($connect));
    }
    
    $request = mysqli_fetch_assoc($result);

    if (!$request) {
        $_SESSION['error_message'] = "Membership request not found.";
        redirect("/app/members/request.php");
        exit;
    }

    // Handle status update
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
        $status = mysqli_real_escape_string($connect, $_POST['status']);

        if ($status === 'approved') {
            // Check if already approved
            $check = mysqli_query($connect, "SELECT * FROM approved_memberships WHERE membership_request_id = '$id'");
            if (mysqli_num_rows($check) == 0) {
                // Generate unique code
                do {
                    $approval_code = strtoupper(bin2hex(random_bytes(5)));
                    $code_check = mysqli_query($connect, "SELECT * FROM approved_memberships WHERE approval_code = '$approval_code'");
                } while (mysqli_num_rows($code_check) > 0);

                $valid_until = date('Y-m-d', strtotime('+1 year'));
                $insert = "INSERT INTO approved_memberships (membership_request_id, approval_code, approved_at, valid_until, status)
                           VALUES ('$id', '$approval_code', NOW(), '$valid_until', 'active')";
                $insert_result = mysqli_query($connect, $insert);
                
                if (!$insert_result) {
                    die("Insert failed: " . mysqli_error($connect));
                }

                // Send approval email
                $subject = "Membership Application Approved!";
                $message = '<!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
                        .content { padding: 20px; background-color: #f9f9f9; border: 1px solid #ddd; border-radius: 0 0 5px 5px; }
                        .code { background-color: #f8f9fa; padding: 10px; border-radius: 5px; font-weight: bold; border: 1px solid #ddd; }
                        .details { margin: 20px 0; }
                        .details li { margin-bottom: 10px; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>Congratulations! 🎉</h1>
                        </div>
                        <div class="content">
                            <p>Dear ' . htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) . ',</p>
                            <p>We are pleased to inform you that your membership application has been approved!</p>
                            
                            <div class="details">
                                <h3>Membership Details:</h3>
                                <ul>
                                    <li><strong>Name:</strong> ' . htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) . '</li>
                                    <li><strong>Membership Type:</strong> ' . htmlspecialchars(ucfirst($request['membership_type'])) . '</li>
                                    <li><strong>Approval Code:</strong> <span class="code">' . htmlspecialchars($approval_code) . '</span></li>
                                    <li><strong>Valid Until:</strong> ' . htmlspecialchars($valid_until) . '</li>
                                </ul>
                            </div>
                            
                            <p>Please keep this approval code safe as you\'ll need it for future reference.</p>
                            <p>Thank you for joining us! 🎊</p>
                        </div>
                    </div>
                </body>
                </html>';

                if (sendMail($request['email'], $subject, $message)) {
                    $_SESSION['success_message'] = "Membership approved successfully! Approval code sent to applicant via email.";
                } else {
                    $_SESSION['warning_message'] = "Membership approved but email could not be sent. Approval code: $approval_code";
                }
            }

            // Update request status to approved
            $update_result = mysqli_query($connect, "UPDATE membership_request SET status = 'approved' WHERE id = '$id'");
            if (!$update_result) {
                die("Update failed: " . mysqli_error($connect));
            }
        } else {
            // Update status (pending or rejected)
            $update_result = mysqli_query($connect, "UPDATE membership_request SET status = '$status' WHERE id = '$id'");
            if ($update_result) {
                if ($status === 'rejected') {
                    // Send rejection email
                    $subject = "Membership Application Status Update";
                    $message = "
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background-color: #f8f9fa; padding: 20px; text-align: center; }
                            .content { padding: 20px; }
                        </style>
                    </head>
                    <body>
                        <div class='container'>
                            <div class='header'>
                                <h1>Application Status Update</h1>
                            </div>
                            <div class='content'>
                                <p>Dear {$request['first_name']} {$request['last_name']},</p>
                                <p>We regret to inform you that your membership application has been rejected.</p>
                                <p>If you believe this was in error, please contact us for more information.</p>
                                <p>Thank you for your interest in our club.</p>
                            </div>
                        </div>
                    </body>
                    </html>";

                    sendMail($request['email'], $subject, $message);
                }
                $_SESSION['success_message'] = "Status updated to $status successfully!";
            } else {
                $_SESSION['error_message'] = "Error updating status: " . mysqli_error($connect);
            }
        }

        redirect("/app/members/request.php");
        exit;
    }
} else {
    $_SESSION['error_message'] = "Invalid request ID.";
    redirect("/app/members/request.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once '../../shared/head.php'; ?>
</head>
<body>
    <?php include_once '../../shared/header.php'; ?>
    <?php include_once '../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Approve/Reject Membership Request</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="/app/members/request.php">Membership Requests</a></li>
                    <li class="breadcrumb-item active">Update Request</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Request Details for <?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?></h5>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?= htmlspecialchars($request['email']) ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($request['phone']) ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Membership Type</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($request['membership_type']) ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Reason</label>
                                    <textarea class="form-control" rows="3" disabled><?= htmlspecialchars($request['reason']) ?></textarea>
                                </div>

                                <?php if (!empty($request['profile_picture'])): ?>
                                    <div class="mb-3">
                                        <label class="form-label">Profile Picture</label><br>
                                        <?php
                                        $profile_picture_path = $_SERVER['DOCUMENT_ROOT'] . '/club-management/admin/app/members/uploads/' . $request['profile_picture'];
                                        if (file_exists($profile_picture_path)):
                                        ?>
                                            <img src="/club-management/admin/app/members/uploads/<?= htmlspecialchars($request['profile_picture']) ?>" width="150" class="img-thumbnail">
                                        <?php else: ?>
                                            <span>No profile picture available.</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Change Status</label>
                                    <select class="form-select" name="status" id="status" required>
                                        <option value="pending" <?= $request['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="approved" <?= $request['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                                        <option value="rejected" <?= $request['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <button type="submit" class="btn btn-success">Update Status</button>
                                    <a href="request.php" class="btn btn-secondary">Back</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include_once '../../shared/footer.php'; ?>
    <?php include_once '../../shared/script.php'; ?>

    <?php if (isset($_SESSION['success_message'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '<?= $_SESSION['success_message'] ?>'
            });
        </script>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '<?= $_SESSION['error_message'] ?>'
            });
        </script>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['warning_message'])): ?>
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: '<?= $_SESSION['warning_message'] ?>'
            });
        </script>
        <?php unset($_SESSION['warning_message']); ?>
    <?php endif; ?>
</body>
</html>