<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

$count = 1;
$aboutList = mysqli_query($connect, "SELECT * FROM about ORDER BY id DESC");

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $fetchImage = mysqli_query($connect, "SELECT image FROM about WHERE id = $id");
    $row = mysqli_fetch_assoc($fetchImage);
    if ($row && $row['image']) {
        @unlink("../../app/about/uploads/" . $row['image']);
    }

    mysqli_query($connect, "DELETE FROM about WHERE id = $id");
    redirect("app/about");
}
?>

<body>
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>About Us Management</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Home</a></li>
                <li class="breadcrumb-item active">About Us</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            About Us List
                            <a class="btn btn-primary btn-sm float-end" href="create.php">+ Add Entry</a>
                        </h5>

                        <div class="table-responsive">
                            <table class="table table-sm table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Content</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($about = mysqli_fetch_assoc($aboutList)): ?>
                                        <tr>
                                            <td><?= $count++ ?></td>
                                            <td>
                                                <?php
                                                $imagePath = "../../app/about/uploads/" . htmlspecialchars($about['image']);
                                                if (!empty($about['image']) && file_exists($imagePath)) {
                                                    echo "<img src='$imagePath' width='60' height='60' style='object-fit: cover;' alt='Image'>";
                                                } else {
                                                    echo "<img src='../../assets/img/placeholder.png' width='60' alt='No Image'>";
                                                }
                                                ?>
                                            </td>
                                            <td><?= htmlspecialchars($about['title']) ?></td>
                                            <td><?= substr(strip_tags($about['content']), 0, 50) ?>...</td>
                                            <td><?= date('Y-m-d', strtotime($about['created_at'])) ?></td>
                                            <td>
                                                <a class="text-info" href="view.php?view=<?= $about['id'] ?>">View</a> |
                                                <a class="text-warning" href="edit.php?id=<?= $about['id'] ?>">Edit</a> |
                                                <a class="text-danger" href="?delete=<?= $about['id'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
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
