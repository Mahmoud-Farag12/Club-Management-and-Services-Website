<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

if (isset($_POST['submit'])) {
    $first_name       = mysqli_real_escape_string($connect, $_POST['first_name']);
    $last_name        = mysqli_real_escape_string($connect, $_POST['last_name']);
    $email            = mysqli_real_escape_string($connect, $_POST['email']);
    $phone            = mysqli_real_escape_string($connect, $_POST['phone']);
    $membership_type  = mysqli_real_escape_string($connect, $_POST['membership_type']);
    $reason           = mysqli_real_escape_string($connect, $_POST['reason']);
    $terms_accepted   = isset($_POST['terms_accepted']) ? 1 : 0;

    $profile_picture = null;

    // Handle file upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/club-management/admin/app/members/uploads/';  // Full path to the upload directory
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);  // Ensure the directory exists and is writable
        }

        $file_ext  = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $file_name = time() . '_' . uniqid() . '.' . $file_ext;
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $file_path)) {
            $profile_picture = $file_name;
        } else {
            $error = "Failed to upload profile picture.";
        }
    }

    // Insert data into database
    $insert = "INSERT INTO membership_request 
              (first_name, last_name, email, phone, profile_picture, membership_type, reason, terms_accepted, status, created_at)
              VALUES 
              ('$first_name', '$last_name', '$email', '$phone', '$profile_picture', '$membership_type', '$reason', '$terms_accepted', 'pending', NOW())";

    if (mysqli_query($connect, $insert)) {
        redirect("/app/members/request.php");
    } else {
        $error = "Database Error: " . mysqli_error($connect);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<body>
  <?php include_once '../../shared/header.php'; ?>
  <?php include_once '../../shared/aside.php'; ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Create New Membership Request</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="/app/members/request.php">Membership Requests</a></li>
          <li class="breadcrumb-item active">Create New</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add New Membership Request</h5>

              <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
              <?php endif; ?>

              <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                  <label for="first_name" class="form-label">First Name</label>
                  <input type="text" class="form-control" id="first_name" name="first_name" required>
                </div>

                <div class="mb-3">
                  <label for="last_name" class="form-label">Last Name</label>
                  <input type="text" class="form-control" id="last_name" name="last_name" required>
                </div>

                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="mb-3">
                  <label for="phone" class="form-label">Phone</label>
                  <input type="text" class="form-control" id="phone" name="phone" required>
                </div>

                <div class="mb-3">
                  <label for="membership_type" class="form-label">Membership Type</label>
                  <select class="form-control" id="membership_type" name="membership_type" required>
                    <option value="individual">Individual</option>
                    <option value="family">Family</option>
                    <option value="student">Student</option>
                    <option value="corporate">Corporate</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="reason" class="form-label">Reason for Membership</label>
                  <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
                </div>

                <div class="mb-3 form-check">
                  <input type="checkbox" class="form-check-input" id="terms_accepted" name="terms_accepted">
                  <label class="form-check-label" for="terms_accepted">I accept the terms and conditions</label>
                </div>

                <div class="mb-3">
                  <label for="profile_picture" class="form-label">Profile Picture</label>
                  <input type="file" class="form-control" id="profile_picture" name="profile_picture">
                </div>

                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
              </form>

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
