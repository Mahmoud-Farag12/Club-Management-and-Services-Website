<?php
include_once '../../shared/head.php'; 
auth(); 
check_admin_session(); 

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

$count = 1;
$newsList = mysqli_query($connect, "SELECT * FROM news ORDER BY id DESC");

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $fetchImage = mysqli_query($connect, "SELECT image FROM news WHERE id = $id");
    $row = mysqli_fetch_assoc($fetchImage);
    if ($row && $row['image']) {
        @unlink("../../app/news/uploads/" . $row['image']);
    }

    mysqli_query($connect, "DELETE FROM news WHERE id = $id");
    redirect("app/news");
}
?>

<body>
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>News Management</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Home</a></li>
                <li class="breadcrumb-item">Content</li>
                <li class="breadcrumb-item active">News</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            News List
                            <a class="btn btn-primary btn-sm float-end" href="create.php">+ Add News</a>
                        </h5>

                        <!-- Responsive Table -->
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
                                    <?php while ($news = mysqli_fetch_assoc($newsList)): ?>
                                        <tr>
                                            <td><?= $count++ ?></td>
                                            <td>
                                                <?php
                                                $imagePath = "../../app/news/uploads/" . htmlspecialchars($news['image']);
                                                if (!empty($news['image']) && file_exists($imagePath)) {
                                                    echo "<img src='$imagePath' width='60' height='60' style='object-fit: cover;' alt='News Image'>";
                                                } else {
                                                    echo "<img src='../../assets/img/placeholder.png' alt='No Image' width='60'>";
                                                }
                                                ?>
                                            </td>
                                            <td><?= htmlspecialchars($news['title']) ?></td>
                                            <td><?= substr(strip_tags($news['content']), 0, 50) ?>...</td>
                                            <td><?= date('Y-m-d', strtotime($news['created_at'])) ?></td>
                                            <td>
                                                <a class="text-info" href="view.php?view=<?= $news['id'] ?>">View</a> |
                                                <a class="text-warning" href="edit.php?id=<?= $news['id'] ?>">Edit</a> |
                                                <a class="text-danger" href="?delete=<?= $news['id'] ?>" onclick="return confirm('Are you sure you want to delete this news item?');">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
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
