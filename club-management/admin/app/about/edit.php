<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

$id = intval($_GET['id'] ?? 0);
$select = mysqli_query($connect, "SELECT * FROM about WHERE id = $id");
$row = mysqli_fetch_assoc($select);

if (!$row) {
    redirect("app/about");
}

if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($connect, $_POST['title']);
    $content = mysqli_real_escape_string($connect, $_POST['content']);

    $image_name = $row['image'];
    if (!empty($_FILES['image']['name'])) {
        if (!empty($image_name) && file_exists("../../app/about/uploads/$image_name")) {
            unlink("../../app/about/uploads/$image_name");
        }

        $new_image = $_FILES['image'];
        $image_name = time() . '-' . basename($new_image['name']);
        $image_path = "../../app/about/uploads/" . $image_name;
        move_uploaded_file($new_image['tmp_name'], $image_path);
    }

    $update = mysqli_query($connect, "UPDATE about SET title = '$title', content = '$content', image = '$image_name' WHERE id = $id");

    if ($update) {
        redirect("app/about");
    }
}
?>

<body>
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit About Entry</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">About Us</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Edit Entry</h5>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($row['title']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea name="content" id="content" class="form-control" rows="6" required><?= htmlspecialchars($row['content']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Image (optional)</label><br>
                                <?php if ($row['image']): ?>
                                    <img src="../../app/about/uploads/<?= htmlspecialchars($row['image']) ?>" width="100" class="mb-2">
                                <?php endif; ?>
                                <input type="file" name="image" id="image" class="form-control">
                            </div>

                            <button type="submit" name="update" class="btn btn-primary">Update</button>
                            <a href="index.php" class="btn btn-secondary">Cancel</a>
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
