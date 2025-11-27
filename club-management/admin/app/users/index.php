<!DOCTYPE html>
<html lang="en">
<?php include_once '../../shared/head.php'; 
auth();
check_admin_session();
?>

<body>
    <?php
    include_once '../../vendor/env.php';
    include_once '../../vendor/functions.php';

    $count = 1;

    $select = "SELECT id, name, email, role FROM users"; // Only fetching essential columns
    $allUsers = mysqli_query($connect, $select);

    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $delete = "DELETE FROM users WHERE id = $id";
        $i = mysqli_query($connect, $delete);
        redirect("/app/users");
    }
    ?>

    <?php include_once '../../shared/header.php'; ?>
    <?php include_once '../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>List All Users</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item">Tables</li>
                    <li class="breadcrumb-item active">Users</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                List Users 
                                <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Create New</a>
                            </h5>

                            <!-- Responsive Table -->
                            <div class="table-responsive">
                                <table class="table table-sm table-striped datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($allUsers as $item): ?>
                                            <tr>
                                                <td><?= $count++ ?></td>
                                                <td><?= htmlspecialchars($item['name']) ?></td>
                                                <td><?= htmlspecialchars($item['email']) ?></td>
                                                <td><?= ucfirst($item['role']) ?></td>
                                                <td>
                                                    <a class="text-warning" href="edit.php?id=<?= $item['id'] ?>">Edit</a> | 
                                                    <a class="text-info" href="view.php?view=<?= $item['id'] ?>">View</a> | 
                                                    <a class="text-danger" href="?delete=<?= $item['id'] ?>">Delete</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div> <!-- End Responsive Table -->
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
