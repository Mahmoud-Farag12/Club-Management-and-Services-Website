<?php
include_once 'shared/head.php';
include_once 'shared/header.php';
include_once 'vendor/env.php';
include_once 'vendor/functions.php';
is_guest();
$error = $success = '';
$last_id = 0;

// Check if cancellation request
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $request_id = mysqli_real_escape_string($connect, $_GET['cancel']);
    $delete_query = "DELETE FROM membership_request WHERE id = '$request_id' AND status = 'pending'";
    
    if (mysqli_query($connect, $delete_query)) {
        $success = "Your membership request has been cancelled successfully!";
    } else {
        $error = "Error cancelling your request: " . mysqli_error($connect);
    }
    
    // Clear GET parameters
    echo "<script>window.history.replaceState({}, document.title, 'apply.php');</script>";
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize form inputs
    $first_name = mysqli_real_escape_string($connect, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($connect, $_POST['last_name']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $phone = mysqli_real_escape_string($connect, $_POST['phone']);
    $membership_type = mysqli_real_escape_string($connect, $_POST['membership_type']);
    $reason = mysqli_real_escape_string($connect, $_POST['reason']);
    $terms_accepted = isset($_POST['terms']) ? 1 : 0; // Checkbox for terms accepted

    // Check if email already exists
    $check_email = "SELECT id FROM membership_request WHERE email = '$email'";
    $email_result = mysqli_query($connect, $check_email);
    
    if (mysqli_num_rows($email_result) > 0) {
        $error = "This email address is already registered. Please use a different email.";
    } else {
        // Profile picture upload handling
        $profile_picture = '';
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $profile_picture = $_FILES['profile_picture']['name'];
            $target_dir = "admin/app/members/uploads/";  // Path for saving images
            $target_file = $target_dir . basename($profile_picture);

            // Move the uploaded file to the server's directory
            if (!move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
                $error = "Sorry, there was an error uploading your file.";
            }
        }

        // Insert the data into the database
        if (empty($error)) {
            $query = "INSERT INTO membership_request (first_name, last_name, email, phone, profile_picture, membership_type, reason, terms_accepted, created_at, status)
                      VALUES ('$first_name', '$last_name', '$email', '$phone', '$profile_picture', '$membership_type', '$reason', '$terms_accepted', NOW(), 'pending')";

            if (mysqli_query($connect, $query)) {
                $last_id = mysqli_insert_id($connect);
                $success = "Your membership request has been submitted successfully!";
                
                // Clear form data to prevent resubmission
                echo "<script>
                    if (window.history.replaceState) {
                        window.history.replaceState({}, document.title, 'apply.php');
                    }
                </script>";
            } else {
                $error = "Error: " . mysqli_error($connect);
            }
        }
    }
}
?>

<div class="container py-5">
    <h2 class="text-center mb-5 display-6 fw-semibold" style="color: #3498db;">Join Our Community</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success; ?>
            <?php if ($last_id > 0): ?>
                <div class="mt-2">
                    <a href="apply.php?cancel=<?php echo $last_id; ?>" class="btn btn-sm btn-outline-danger">Cancel Registration</a>
                </div>
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <script>
            // Auto-dismiss the success message after 30 seconds
            setTimeout(function() {
                document.getElementById('success-alert').classList.remove('show');
                // After fading out, set display to none after 500ms
                setTimeout(function() {
                    document.getElementById('success-alert').style.display = 'none';
                }, 500);
            }, 30000); // 30 seconds
        </script>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data" class="p-5 rounded-4 shadow bg-white">

        <div class="row g-4 mb-5">
            <?php
            $fields = [
                'first_name' => 'First Name',
                'last_name' => 'Last Name',
                'email' => 'Email Address',
                'phone' => 'Phone Number',
            ];
            foreach ($fields as $name => $label) {
                echo '
                <div class="col-md-6">
                    <label for="' . $name . '" class="form-label fw-medium">' . $label . '</label>
                    <input type="text" class="form-control form-control-lg" id="' . $name . '" name="' . $name . '" required>
                </div>';
            }
            ?>
        </div>
        <br>
        <div class="mb-5">
            <label for="profile_picture" class="form-label fw-medium">Profile Picture</label>
            <input type="file" class="form-control form-control-lg" id="profile_picture" name="profile_picture">
        </div>
        <br>
        <div class="mb-5">
            <label for="membership_type" class="form-label fw-medium">Membership Type</label>
            <select class="form-select form-select-lg" id="membership_type" name="membership_type" required>
                <option selected disabled>Select Type</option>
                <option value="individual">Individual</option>
                <option value="family">Family</option>
                <option value="student">Student</option>
                <option value="corporate">Corporate</option>
            </select>
        </div>
        <br>
        <div class="mb-5">
            <label for="reason" class="form-label fw-medium">Why are you joining?</label>
            <textarea class="form-control form-control-lg" id="reason" name="reason" rows="4" placeholder="Write a short message..."></textarea>
        </div>
        <br>
        <div class="form-check mb-5">
            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
            <label class="form-check-label fw-medium" for="terms">
                I agree to the <a href="#">terms and conditions</a>.
            </label>
        </div>
        <br>
        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill">Submit Registration</button>
    </form>
    <br>
</div>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>
