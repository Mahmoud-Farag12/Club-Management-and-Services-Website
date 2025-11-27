<?php
include_once 'vendor/env.php';
include_once 'vendor/functions.php';
include_once 'shared/head.php';

$errors = [];
$success = false;
$valid_token = false;

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    global $connect;
    $query = "SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW()";
    $stmt = mysqli_prepare($connect, $query);
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    
    if ($user) {
        $valid_token = true;
        $user_id = $user['id'];
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            if (empty($password)) {
                $errors[] = "Password is required";
            } elseif ($password !== $confirm_password) {
                $errors[] = "Passwords do not match";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Update password and clear reset token
                $query = "UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?";
                $stmt = mysqli_prepare($connect, $query);
                mysqli_stmt_bind_param($stmt, 'si', $hashed_password, $user_id);
                
                if (mysqli_stmt_execute($stmt)) {
                    $success = true;
                } else {
                    $errors[] = "Failed to update password";
                }
            }
        }
    }
}
?>

<main class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body">
                    <?php if (!$valid_token): ?>
                        <div class="alert alert-danger">
                            Invalid or expired password reset link. Please request a new one.
                        </div>
                        <div class="text-center">
                            <a href="forgot_password.php" class="btn btn-primary">Request New Reset Link</a>
                        </div>
                    <?php elseif ($success): ?>
                        <div class="alert alert-success">
                            Your password has been updated successfully. You can now <a href="login.php">login</a> with your new password.
                        </div>
                    <?php else: ?>
                        <h3 class="text-center mb-4">Reset Password</h3>
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <p><?= htmlspecialchars($error) ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Reset Password</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>