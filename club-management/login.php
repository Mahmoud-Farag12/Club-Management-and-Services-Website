<?php
include_once 'vendor/env.php';
include_once 'vendor/functions.php';
// include_once 'vendor/env.php';

global $connect;

// Check if user is already logged in - show a message instead of redirecting
$already_logged_in = false;
if (isset($_SESSION['user_id'])) {
    $already_logged_in = true;
    $user_name = $_SESSION['user_name'] ?? 'User';
    $role = $_SESSION['user_role'] ?? 'guest';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emailOrUsername = trim($_POST['email_or_username']);
    $password = $_POST['password'];
    $isMember = isset($_POST['is_member']);
    $membershipNumber = $isMember ? trim($_POST['membership_number']) : '';

    // Ensure membership number has proper format
    if ($isMember && !empty($membershipNumber)) {
        if (strpos($membershipNumber, 'MEM-') !== 0) {
            $membershipNumber = 'MEM-' . $membershipNumber;
        }
    }

    // Query to fetch the user by email or username
    $query = "SELECT * FROM users WHERE email = ? OR username = ?";
    $stmt = mysqli_prepare($connect, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $emailOrUsername, $emailOrUsername);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // Check if user exists and password is correct
    if ($user && password_verify($password, $user['password'])) {
        // Set up basic session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_phone'] = $user['phone'] ?? '';
        $_SESSION['username'] = $user['username'];
        
        // If user is a member and provided membership number, verify it
        if ($isMember && !empty($membershipNumber)) {
            $memberQuery = "SELECT * FROM members WHERE user_id = ? AND membership_number = ?";
            $memberStmt = mysqli_prepare($connect, $memberQuery);
            mysqli_stmt_bind_param($memberStmt, 'is', $user['id'], $membershipNumber);
            mysqli_stmt_execute($memberStmt);
            $memberResult = mysqli_stmt_get_result($memberStmt);
            
            if ($memberRow = mysqli_fetch_assoc($memberResult)) {
                // If membership verified, store additional info
                $_SESSION['member_id'] = $memberRow['id'];
                $_SESSION['membership_number'] = $memberRow['membership_number'];
                $_SESSION['user_role'] = 'member'; // Set role to member
                
                // Set membership data in the format expected by functions.php
                $_SESSION['membership'] = [
                    'membership_type' => 'regular', // Default type if not specified
                    'valid_until' => $memberRow['end_date'],
                    'status' => $memberRow['status']
                ];
                
                // Redirect to the home page with direct redirect
                header("Location: index.php");
                exit();
            } else {
                // Invalid membership number
                $error = "Invalid membership number. Please try again.";
                // Clear session
                session_unset();
            }
            
            mysqli_stmt_close($memberStmt);
        } else {
            // Regular user login without membership verification
            $_SESSION['user_role'] = 'guest'; // Ensure role is set to guest
            // Redirect to the home page with direct redirect
            header("Location: index.php");
            exit();
        }
    } else {
        // Invalid login credentials
        $error = "Invalid email/username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <style>
        body {
            background: #000000;
            background: linear-gradient(135deg, #000000 0%, #1a1a00 50%, #333300 100%);
            color: #fff;
            font-family: 'Montserrat', sans-serif;
        }
        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background-color: #121212;
            border-radius: 15px;
            border: 1px solid #ffcc00;
            padding: 35px 40px;
            box-shadow: 0 8px 30px rgba(255, 204, 0, 0.2);
            width: 500px;
        }
        .card-title {
            color: #ffcc00;
            font-weight: 700;
            font-size: 28px;
            text-align: center;
            margin-bottom: 25px;
        }
        .form-control {
            background-color: #242424;
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #333;
            margin-bottom: 20px;
            color: #fff;
            width: 100%;
            box-sizing: border-box;
        }
        .form-control:focus {
            background-color: #242424;
            border-color: #ffcc00;
            box-shadow: 0 0 0 0.2rem rgba(255, 204, 0, 0.25);
            color: #fff;
        }
        label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #ffcc00;
            display: block;
        }
        .btn-custom {
            cursor: pointer;
            display: block;
            padding: 12px 24px;
            font-size: 18px;
            color: #000;
            background-color: #ffcc00;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        .btn-custom:hover {
            background-color: #e6b800;
        }
        .text-center {
            text-align: center;
            margin-top: 20px;
        }
        .text-yellow {
            color: #ffcc00 !important;
        }
        a {
            color: #ffcc00;
            text-decoration: none;
        }
        a:hover {
            color: #e6b800;
            text-decoration: underline;
        }
        .alert-danger {
            background-color: #2a0000;
            border-color: #5c0000;
            color: #ff6b6b;
        }
        .alert-info {
            background-color: #002a3a;
            border-color: #005c7a;
            color: #6bcaff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-info p {
            margin-bottom: 10px;
        }
        .alert-info a {
            color: #ffcc00;
            text-decoration: none;
        }
        .alert-info a:hover {
            text-decoration: underline;
        }
        .mb-3 {
            margin-bottom: 18px;
        }
        /* Checkbox styling */
        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .form-check-input {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            accent-color: #ffcc00;
            background-color: #242424;
            border: 1px solid #333;
        }
        .form-check-label {
            margin-bottom: 0;
            font-weight: 500;
            cursor: pointer;
        }
        /* Add custom styles for the membership prefix */
        .membership-input-container {
            position: relative;
            display: flex;
            align-items: center;
            background-color: #242424;
            border-radius: 8px;
            border: 1px solid #333;
            margin-bottom: 20px;
        }
        .membership-input-container:focus-within {
            border-color: #ffcc00;
            box-shadow: 0 0 0 0.2rem rgba(255, 204, 0, 0.25);
        }
        .membership-input {
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            margin-bottom: 0 !important;
            padding-left: 15px !important;
        }
        .membership-input:focus {
            outline: none !important;
            box-shadow: none !important;
        }
        #membershipField {
            display: none;
        }
        /* Login type selection */
        .login-type-container {
            margin-bottom: 25px;
            text-align: center;
        }
        .login-type-tabs {
            display: flex;
            border-radius: 30px;
            overflow: hidden;
            background-color: #242424;
            border: 1px solid #333;
            margin-bottom: 20px;
        }
        .login-type-tab {
            flex: 1;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            color: #fff;
        }
        .login-type-tab.active {
            background-color: #ffcc00;
            color: #000;
        }
        .login-type-info {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            background-color: rgba(255, 204, 0, 0.1);
            border: 1px solid rgba(255, 204, 0, 0.2);
        }
        .welcome-text {
            color: #000;
            text-align: center;
            margin-bottom: 25px;
            font-size: 18px;
            background-color: #ffcc00;
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: 600;
        }
        .welcome-text i {
            color: #000;
            margin-right: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow">
        <h3 class="card-title">Login</h3>
        
        <div class="welcome-text">
            <i class="fas fa-star"></i> Welcome to our club
        </div>

        <?php if ($already_logged_in): ?>
            <div class="alert alert-info">
                <p>You are already logged in as <strong><?= htmlspecialchars($user_name) ?></strong> (<?= htmlspecialchars($role) ?>).</p>
                <p>You can <a href="index.php">return to the homepage</a> or <a href="?action=signout">sign out</a> if you wish to login with a different account.</p>
            </div>
        <?php else: ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <!-- Login Type Selection -->
            <div class="login-type-container">
                <div class="login-type-tabs">
                    <div class="login-type-tab" id="guestTab">Guest Login</div>
                    <div class="login-type-tab" id="memberTab">Member Login</div>
                </div>
            </div>

            <!-- Login Form -->
            <form method="POST">
                <div class="mb-3">
                    <label>Email or Username</label>
                    <input type="text" name="email_or_username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <!-- Hidden input for member status -->
                <input type="hidden" id="isMember" name="is_member" value="0">
                
                <div id="membershipField" class="mb-3">
                    <label>Membership Number</label>
                    <div class="membership-input-container">
                        <input type="text" name="membership_number" class="form-control membership-input" placeholder="(Enter your membership ID)">
                    </div>
                </div>

                <button type="submit" class="btn-custom" id="loginButton">Login</button>
            </form>

            <div class="text-center">
                <span style="color: #fff;">Don't have an account?</span> <a href="<?= base_url('register.php') ?>">Register</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isMemberCheckbox = document.getElementById('isMember');
    const membershipField = document.getElementById('membershipField');
    const membershipInput = document.querySelector('input[name="membership_number"]');
    const guestTab = document.getElementById('guestTab');
    const memberTab = document.getElementById('memberTab');
    const loginButton = document.getElementById('loginButton');
    
    // Initialize as guest login by default
    guestTab.classList.add('active');
    
    // Toggle between guest and member login
    guestTab.addEventListener('click', function() {
        setLoginType('guest');
    });
    
    memberTab.addEventListener('click', function() {
        setLoginType('member');
    });
    
    function setLoginType(type) {
        if (type === 'guest') {
            guestTab.classList.add('active');
            memberTab.classList.remove('active');
            isMemberCheckbox.checked = false;
            membershipField.style.display = 'none';
            membershipInput.removeAttribute('required');
            loginButton.textContent = 'Login as Guest';
        } else {
            memberTab.classList.add('active');
            guestTab.classList.remove('active');
            isMemberCheckbox.checked = true;
            membershipField.style.display = 'block';
            membershipInput.setAttribute('required', '');
            loginButton.textContent = 'Login as Member';
            
            // Focus and set initial value when shown
            setTimeout(() => {
                membershipInput.focus();
                if (!membershipInput.value.startsWith('MEM-')) {
                    membershipInput.value = 'MEM-';
                    membershipInput.setSelectionRange(4, 4);
                }
            }, 100);
        }
    }
    
    // Handle membership number prefix
    if (membershipInput) {
        // Handle input to ensure MEM- stays and only letters and numbers are entered after
        membershipInput.addEventListener('input', function(e) {
            const cursorPosition = this.selectionStart;
            const prefix = 'MEM-';
            
            // If the user tries to delete the prefix, restore it
            if (!this.value.startsWith(prefix)) {
                // Restore the prefix
                this.value = prefix + this.value.replace(prefix, '');
                this.setSelectionRange(prefix.length, prefix.length);
                return;
            }
            
            // Only allow letters and numbers after the prefix
            let inputValue = this.value;
            let numberPart = inputValue.substring(prefix.length);
            // Replace non-alphanumeric with empty string (allow both letters and numbers)
            numberPart = numberPart.replace(/[^a-zA-Z0-9]/g, '');
            
            // Update the value
            this.value = prefix + numberPart;
            
            // Adjust cursor position
            const newPosition = Math.max(prefix.length, Math.min(cursorPosition, this.value.length));
            this.setSelectionRange(newPosition, newPosition);
        });
        
        // Prevent backspace from deleting the prefix
        membershipInput.addEventListener('keydown', function(e) {
            const cursorPosition = this.selectionStart;
            const prefix = 'MEM-';
            
            // If backspace key is pressed and cursor is at prefix length or selection includes prefix
            if (e.key === 'Backspace' && (cursorPosition <= prefix.length || this.selectionStart < prefix.length)) {
                e.preventDefault();
            }
        });
        
        // Set initial focus position after the prefix
        membershipInput.addEventListener('focus', function() {
            if (this.value === '' || !this.value.startsWith('MEM-')) {
                this.value = 'MEM-';
            }
            const prefix = 'MEM-';
            this.setSelectionRange(prefix.length, prefix.length);
        });
    }
});
</script>
</body>
</html>
