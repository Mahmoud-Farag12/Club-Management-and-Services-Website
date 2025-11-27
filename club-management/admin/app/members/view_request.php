<!DOCTYPE html>
<html lang="en">
<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

// Get the membership request ID from the URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($connect, $_GET['id']);
    
    // Fetch the membership request details
    $query = "SELECT * FROM membership_request WHERE id = '$id'";
    $result = mysqli_query($connect, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $request = mysqli_fetch_assoc($result);
    } else {
        $error = "Membership request not found.";
    }
} else {
    $error = "Invalid request.";
}

?>

<body>
  <?php include_once '../../shared/header.php'; ?>
  <?php include_once '../../shared/aside.php'; ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Membership Request Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="/app/members/request.php">Membership Requests</a></li>
          <li class="breadcrumb-item active">View Request</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Membership Request Details</h5>

              <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
              <?php endif; ?>

              <?php if (isset($request)): ?>
                <table class="table table-striped">
                  <tr>
                    <th>First Name</th>
                    <td><?= htmlspecialchars($request['first_name']) ?></td>
                  </tr>
                  <tr>
                    <th>Last Name</th>
                    <td><?= htmlspecialchars($request['last_name']) ?></td>
                  </tr>
                  <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($request['email']) ?></td>
                  </tr>
                  <tr>
                    <th>Phone</th>
                    <td><?= htmlspecialchars($request['phone']) ?></td>
                  </tr>
                  <tr>
                    <th>Membership Type</th>
                    <td><?= htmlspecialchars($request['membership_type']) ?></td>
                  </tr>
                  <tr>
                    <th>Reason for Membership</th>
                    <td><?= nl2br(htmlspecialchars($request['reason'])) ?></td>
                  </tr>
                  <tr>
                    <th>Terms Accepted</th>
                    <td><?= $request['terms_accepted'] ? 'Yes' : 'No' ?></td>
                  </tr>
                  <tr>
                    <th>Status</th>
                    <td><?= ucfirst(htmlspecialchars($request['status'])) ?></td>
                  </tr>
                  <tr>
                    <th>Created At</th>
                    <td><?= htmlspecialchars($request['created_at']) ?></td>
                  </tr>
                  <?php if ($request['profile_picture']): ?>
                    <tr>
                      <th>Profile Picture</th>
                      <td>
                        <?php
                          // Construct the relative path to the profile picture
                          $profile_picture_path = $_SERVER['DOCUMENT_ROOT'] . '/club-management/admin/app/members/uploads/' . htmlspecialchars($request['profile_picture']);
                          
                          // Check if the profile picture exists
                          if (file_exists($profile_picture_path) && !empty($request['profile_picture'])):
                        ?>
                          <img src="/club-management/admin/app/members/uploads/<?= htmlspecialchars($request['profile_picture']) ?>" alt="Profile Picture" class="img-thumbnail" width="150">
                        <?php else: ?>
                          <span>No Profile Picture</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endif; ?>
                </table>

                <a href="request.php" class="btn btn-secondary">Back to Requests</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main><!-- End Main -->

  <?php include_once '../../shared/footer.php'; ?>
  <?php include_once '../../shared/script.php'; ?>
</body>
</html>
