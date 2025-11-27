<?php
include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';
include_once '../../vendor/mail_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

global $connect;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    $username = trim($_POST['username']);
    $original_password = $_POST['password']; // Store original password before hashing
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $status = isset($_POST['status']) ? $_POST['status'] : null;
    $month = isset($_POST['month']) ? (int)$_POST['month'] : 1;

    // Check if email or username already exists
    $checkUser = "SELECT id FROM users WHERE email = ? OR username = ?";
    $stmt = mysqli_prepare($connect, $checkUser);
    mysqli_stmt_bind_param($stmt, 'ss', $email, $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        // Check which field is duplicate
        $checkEmail = "SELECT id FROM users WHERE email = ?";
        $stmtEmail = mysqli_prepare($connect, $checkEmail);
        mysqli_stmt_bind_param($stmtEmail, 's', $email);
        mysqli_stmt_execute($stmtEmail);
        mysqli_stmt_store_result($stmtEmail);
        $emailExists = mysqli_stmt_num_rows($stmtEmail) > 0;
        mysqli_stmt_close($stmtEmail);

        $checkUsername = "SELECT id FROM users WHERE username = ?";
        $stmtUsername = mysqli_prepare($connect, $checkUsername);
        mysqli_stmt_bind_param($stmtUsername, 's', $username);
        mysqli_stmt_execute($stmtUsername);
        mysqli_stmt_store_result($stmtUsername);
        $usernameExists = mysqli_stmt_num_rows($stmtUsername) > 0;
        mysqli_stmt_close($stmtUsername);

        // Prepare error message
        $errorMessage = [];
        if ($emailExists) {
            $errorMessage[] = "Email address";
        }
        if ($usernameExists) {
            $errorMessage[] = "Username";
        }
        $errorText = implode(" and ", $errorMessage) . " already exists!";

        // Send notification email to admin
        $adminSubject = "Duplicate Registration Attempt";
        $adminMessage = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #f8f9fa; padding: 20px; text-align: center; }
                    .content { padding: 20px; }
                    .error { color: #dc3545; }
                    .details { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>Duplicate Registration Attempt</h2>
                    </div>
                    <div class='content'>
                        <p>Someone attempted to register with the following details that already exist in the system:</p>
                        <div class='details'>
                            <ul>
                                <li><strong>Name:</strong> {$name}</li>
                                <li><strong>Email:</strong> {$email}</li>
                                <li><strong>Username:</strong> {$username}</li>
                                <li><strong>Role:</strong> {$role}</li>
                                <li><strong>Attempt Time:</strong> " . date('Y-m-d H:i:s') . "</li>
                            </ul>
                        </div>
                        <p class='error'>Registration was blocked due to duplicate " . strtolower($errorText) . "</p>
                    </div>
                </div>
            </body>
            </html>
        ";

        // Get admin email from database
        $adminQuery = "SELECT email FROM users WHERE role = 'Admin' LIMIT 1";
        $adminResult = mysqli_query($connect, $adminQuery);
        if ($adminRow = mysqli_fetch_assoc($adminResult)) {
            $adminEmail = $adminRow['email'];
            if (sendMail($adminEmail, $adminSubject, $adminMessage)) {
                error_log("Admin notification sent for duplicate registration attempt");
            } else {
                error_log("Failed to send admin notification for duplicate registration");
            }
        }

        echo "<script>alert('{$errorText}');</script>";
        mysqli_stmt_close($stmt);
    } else {
        mysqli_stmt_close($stmt);

        // Handle file upload
        $image = 'user.png';
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
            $target_dir = "../../app/users/uploads/";
            $image = time() . '_' . basename($_FILES['image']['name']);
            $target_file = $target_dir . $image;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image = 'user.png';
            }
        }

        // Insert user
        $insertUser = "INSERT INTO users (name, email, role, username, password, phone, address, image, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = mysqli_prepare($connect, $insertUser);
        mysqli_stmt_bind_param($stmt, 'ssssssss', $name, $email, $role, $username, $password, $phone, $address, $image);
        mysqli_stmt_execute($stmt);
        $user_id = mysqli_insert_id($connect);
        mysqli_stmt_close($stmt);

        // Handle Member
        if ($role === 'Member') {
            $membership_number = uniqid('MEM-');
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d', strtotime("+$month months"));

            $insertMember = "INSERT INTO members (user_id, membership_number, start_date, end_date, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
            $stmt = mysqli_prepare($connect, $insertMember);
            mysqli_stmt_bind_param($stmt, 'issss', $user_id, $membership_number, $start_date, $end_date, $status);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // Handle Guest
        if ($role === 'Guest') {
            $register_date = date('Y-m-d');
            $insertGuest = "INSERT INTO guests (user_id, register_date) VALUES (?, ?)";
            $stmt = mysqli_prepare($connect, $insertGuest);
            mysqli_stmt_bind_param($stmt, 'is', $user_id, $register_date);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // Send welcome email to the user
        $subject = "Welcome to Club Management System";
        $message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #f8f9fa; padding: 20px; text-align: center; }
                    .content { padding: 20px; }
                    .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
                    .credentials { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
                    .warning { color: #dc3545; font-size: 14px; margin-top: 10px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>Welcome to Club Management System</h2>
                    </div>
                    <div class='content'>
                        <p>Dear {$name},</p>
                        <p>Welcome to our Club Management System! Your account has been successfully created.</p>
                        <p>Here are your account details:</p>
                        <ul>
                            <li><strong>Username:</strong> {$username}</li>
                            <li><strong>Role:</strong> {$role}</li>
                        </ul>
                        <div class='credentials'>
                            <p><strong>Your Login Credentials:</strong></p>
                            <ul>
                                <li><strong>Username:</strong> {$username}</li>
                                <li><strong>Password:</strong> {$original_password}</li>
                                <?php if ($role === 'Member'): ?>
                                <li><strong>Membership Number:</strong> {$membership_number}</li>
                                <?php endif; ?>
                            </ul>
                            <p class='warning'>Please change your password after your first login for security reasons.</p>
                        </div>
                        <p>You can now log in to your account using your username and password.</p>
                        <p>If you have any questions or need assistance, please don't hesitate to contact us.</p>
                    </div>
                    <div class='footer'>
                        <p>This is an automated message, please do not reply to this email.</p>
                        <p>For security reasons, please delete this email after you have logged in and changed your password.</p>
                    </div>
                </div>
            </body>
            </html>
        ";

        if (sendMail($email, $subject, $message)) {
            // Email sent successfully
            error_log("Welcome email sent to: " . $email);
        } else {
            // Email sending failed
            error_log("Failed to send welcome email to: " . $email);
        }

        redirect('/app/users');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include_once '../../shared/head.php'; ?>
<body>
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Create User</h1>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Add New User</h5>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-control" id="roleSelect" required>
                                    <option value="Member">Member</option>
                                    <option value="Guest">Guest</option>
                                </select>
                            </div>
                            <div class="mb-3" id="membershipField" style="display: none;">
                                <label class="form-label">Membership Number</label>
                                <input type="text" name="membership_number" class="form-control" value="<?php echo uniqid('MEM-'); ?>" readonly>
                            </div>
                            <div class="mb-3" id="statusField" style="display: none;">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="mb-3" id="monthField" style="display: none;">
                                <label class="form-label">Membership Duration (Months)</label>
                                <select name="month" class="form-control">
                                    <?php for ($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Profile Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary">Create</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include_once '../../shared/footer.php'; ?>
<?php include_once '../../shared/script.php'; ?>

<script>
    document.getElementById('roleSelect').addEventListener('change', function () {
        let membershipField = document.getElementById('membershipField');
        let statusField = document.getElementById('statusField');
        let monthField = document.getElementById('monthField');
        if (this.value === 'Member') {
            membershipField.style.display = 'block';
            statusField.style.display = 'block';
            monthField.style.display = 'block';
        } else {
            membershipField.style.display = 'none';
            statusField.style.display = 'none';
            monthField.style.display = 'none';
        }
    });4
</script>
</body>
</html>
