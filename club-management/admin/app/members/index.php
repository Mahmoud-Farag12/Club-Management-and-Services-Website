<!DOCTYPE html>
<html lang="en">
<?php
include_once '../../shared/head.php';
auth();
check_admin_session();
?>

<body>
  <?php
  include_once '../../vendor/env.php';
  include_once '../../vendor/functions.php';

  $count = 1;

  // Fetch all members
  $select = "SELECT 
              members.id, 
              members.membership_number, 
              members.status, 
              users.name 
          FROM members 
          JOIN users ON members.user_id = users.id";
  $allMembers = mysqli_query($connect, $select);

  // Handle deletion
  if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $delete = "DELETE FROM members WHERE id = $id";
    mysqli_query($connect, $delete);
    redirect("/app/members");
  }
  ?>

  <?php include_once '../../shared/header.php'; ?>
  <?php include_once '../../shared/aside.php'; ?>

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>List All Members</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
          <li class="breadcrumb-item">Tables</li>
          <li class="breadcrumb-item active">Members</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">
                List Members
                <<a class="float-end btn btn-primary btn-sm" href="/club-management/admin/app/users/create.php">+ Create New</a>
              </h5>

              <!-- Members Table -->
              <div class="table-responsive">
                <table class="table table-sm table-striped datatable">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>User Name</th>
                      <th>Membership #</th>
                      <th>Status</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($allMembers as $item): ?>
                      <tr>
                        <td><?= $count++ ?></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= htmlspecialchars($item['membership_number']) ?></td>
                        <td><?= ucfirst($item['status']) ?></td>
                        <td>
                          <a class="text-warning" href="edit.php?id=<?= $item['id'] ?>">Edit</a> |
                          <a class="text-info" href="view.php?view=<?= $item['id'] ?>">View</a> |
                          <?php if ($item['status'] === 'expired'): ?>
                            <a class="text-success" href="renew.php?id=<?= $item['id'] ?>">Renew</a> |
                          <?php else: ?>
                            <a class="text-success" href="renew.php?id=<?= $item['id'] ?>">Renew</a> |
                          <?php endif; ?>
                          <a class="text-danger" href="?delete=<?= $item['id'] ?>" onclick="return confirm('Are you sure you want to delete this member?')">Delete</a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div> <!-- End Table -->
            </div>
          </div>
        </div>
      </div>
    </section>
  </main><!-- End #main -->

  <?php include_once '../../shared/footer.php'; ?>
  <?php include_once '../../shared/script.php'; ?>
</body>

</html>