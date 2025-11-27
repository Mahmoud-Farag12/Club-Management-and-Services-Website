<!DOCTYPE html>
<html lang="en">
<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

$count = 1;

// Fetch all membership requests along with approval code if approved
$requests = mysqli_query($connect, "
  SELECT r.*, a.approval_code
  FROM membership_request r
  LEFT JOIN approved_memberships a 
  ON r.id = a.membership_request_id
  ORDER BY r.created_at DESC
");

// Handle deletion
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  mysqli_query($connect, "DELETE FROM membership_request WHERE id = $id");
  redirect("app/members/request.php");
}
?>

<body>
  <?php include_once '../../shared/header.php'; ?>
  <?php include_once '../../shared/aside.php'; ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Membership Requests</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
          <li class="breadcrumb-item active">Membership Requests</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body pt-4">
              <h5 class="card-title d-flex justify-content-between align-items-center">
                Requests List
                <a class="btn btn-primary btn-sm" href="create.php">+ Create New</a>
              </h5>

              <div class="table-responsive">
                <table class="table table-sm table-striped datatable">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Full Name</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <th>Membership Type</th>
                      <th>Status</th>
                      <th>Approval Code</th>
                      <th>Profile</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($requests as $row): ?>
                      <tr>
                        <td><?= $count++ ?></td>
                        <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= ucfirst($row['membership_type']) ?></td>
                        <td>
                          <span class="badge 
                            <?php 
                              echo $row['status'] === 'approved' ? 'bg-success' : 
                                   ($row['status'] === 'rejected' ? 'bg-danger' : 'bg-warning');
                            ?>">
                            <?= ucfirst($row['status']) ?>
                          </span>
                        </td>
                        <td>
                          <?php if ($row['status'] === 'approved' && $row['approval_code']): ?>
                            <?= htmlspecialchars($row['approval_code']) ?>
                          <?php else: ?>
                            N/A
                          <?php endif; ?>
                        </td>
                        <td>
                          <?php
                            // Check if profile picture exists and is valid
                            $profile_picture_path = $_SERVER['DOCUMENT_ROOT'] . '/club-management/admin/app/members/uploads/' . htmlspecialchars($row['profile_picture']);
                            

                            if (!empty($row['profile_picture']) && file_exists($profile_picture_path)): // Check if file exists
                          ?>
                            <img src="/club-management/admin/app/members/uploads/<?= htmlspecialchars($row['profile_picture']) ?>" width="40" height="40" class="rounded-circle">
                          <?php else: ?>
                            N/A
                          <?php endif; ?>
                        </td>
                        <td>
                          <?php if ($row['status'] !== 'approved'): ?>
                            <a class="text-success" href="approve.php?id=<?= $row['id'] ?>">Approve</a> |
                          <?php endif; ?>
                          <a class="text-info" href="view_request.php?id=<?= $row['id'] ?>">View</a> |
                          <a class="text-danger" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this request?')">Delete</a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div><!-- End Table -->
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
