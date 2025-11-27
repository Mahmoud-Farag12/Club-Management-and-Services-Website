<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

$count = 1;

// Fetch all sponsorships
$select = "SELECT * FROM sponsorships";
$allSponsorships = mysqli_query($connect, $select);

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Delete sponsor
    $delete = "DELETE FROM sponsorships WHERE id = $id";
    mysqli_query($connect, $delete);

    redirect("app/sponsorship/index.php");
}
?>

<body>
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>All Sponsors</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item">Sponsorship</li>
                <li class="breadcrumb-item active">List</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Sponsorship List
                            <a class="float-end btn btn-primary btn-sm" href="./create.php">+ Add Sponsor</a>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Logo</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while ($sponsor = mysqli_fetch_assoc($allSponsorships)): ?>
                                    <tr>
                                        <td><?= $count++ ?></td>
                                        <td>
                                            <?php
                                            $imgPath = "./uploads/" . htmlspecialchars($sponsor['logo']);
                                            if (!empty($sponsor['logo']) && file_exists($imgPath)) {
                                                echo "<img src='$imgPath' width='50'>";
                                            } else {
                                                echo "<img src='../../assets/img/placeholder.png' width='50'>";
                                            }
                                            ?>
                                        </td>
                                        <td><?= htmlspecialchars($sponsor['name']) ?></td>
                                        <td><?= htmlspecialchars(ucfirst($sponsor['type'])) ?></td>
                                        <td><?= htmlspecialchars($sponsor['status']) ?></td>
                                        <td><?= htmlspecialchars($sponsor['start_date']) ?></td>
                                        <td><?= htmlspecialchars($sponsor['end_date']) ?></td>
                                        <td>
                                            <a class="text-info" href="view.php?view=<?= $sponsor['id'] ?>">View</a> |
                                            <a class="text-primary" href="edit.php?edit=<?= $sponsor['id'] ?>">Edit</a> |
                                            <a class="text-danger" href="?delete=<?= $sponsor['id'] ?>" onclick="return confirm('Delete this sponsor?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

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
