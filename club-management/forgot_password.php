<?php
include_once 'vendor/env.php';
include_once 'vendor/functions.php';
include_once 'shared/head.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    if (empty($email) && empty($phone)) {
        $errors[] = "Please provide either email or phone number";
    } else {
        global $connect;
        $query = "SELECT * FROM users WHERE email = ? OR phone = ?";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $email, $phone);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        
        if ($user) {
            // Generate reset token (in a real app, you'd send this via email)
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token in database
            $query = "UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?";
            $stmt = mysqli_prepare($connect, $query);
            mysqli_stmt_bind_param($stmt, 'ssi', $token, $expires, $user['id']);
            mysqli_stmt_execute($stmt);
            
            // In a real app, send email with reset link
            $reset_link = base_url("reset_password.php?token=$token");
            // mail($user['email'], "Password Reset", "Click here to reset: $reset_link");
            
            $success = true;
        } else {
            $errors[] = "No account found with that email or phone number";
        }
    }
}
?>

<main class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h3 class="text-center mb-4">Forgot Password</h3>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            Password reset instructions have been sent to your email if an account exists.
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p><?= htmlspecialchars($error) ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email">
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Or Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter your phone number">
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Reset Password</button>
                            <a href="login.php" class="btn btn-link">Back to Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>