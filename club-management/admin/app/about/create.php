<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($connect, $_POST['title']);
    $content = mysqli_real_escape_string($connect, $_POST['content']);
    $created_at = date("Y-m-d H:i:s");

    $image_name = null;
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image'];
        $image_name = time() . '-' . basename($image['name']);
        $image_path = "../../app/about/uploads/" . $image_name;
        move_uploaded_file($image['tmp_name'], $image_path);
    }

    $insert = mysqli_query($connect, "INSERT INTO about (title, content, image, created_at) VALUES ('$title', '$content', '$image_name', '$created_at')");

    if ($insert) {
        redirect("app/about");
    }
}
?>

<body>
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Add About Us Entry</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">About Us</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">New Entry</h5>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" id="title" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea name="content" id="content" class="form-control" rows="6" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Image (optional)</label>
                                <input type="file" name="image" id="image" class="form-control">
                            </div>

                            <button type="submit" name="submit" class="btn btn-primary">Add Entry</button>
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
