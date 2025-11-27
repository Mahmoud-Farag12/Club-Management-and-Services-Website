<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($connect, trim($_POST['title']));
    $content = mysqli_real_escape_string($connect, trim($_POST['content']));

    // Validate required fields
    if (empty($title) || empty($content)) {
        $errors[] = "Title and Content are required.";
    }

    // Validate image
    $image_name = '';
    if (!empty($_FILES['image']['name'])) {
        $image_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $allowed_mime = ['image/jpeg', 'image/png', 'image/gif'];

        if (!in_array($image_ext, $allowed_ext) || !in_array($_FILES['image']['type'], $allowed_mime)) {
            $errors[] = "Invalid image format! Allowed formats: JPG, PNG, GIF.";
        } else {
            $image_name = uniqid() . '.' . $image_ext;
            $image_folder = $_SERVER['DOCUMENT_ROOT'] . "/club-management/admin/app/news/uploads/" . $image_name;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_folder)) {
                $errors[] = "Image upload failed.";
            }
        }
    }

    // Insert into DB
    if (empty($errors)) {
        $stmt = $connect->prepare("INSERT INTO news (title, image, content, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("sss", $title, $image_name, $content);
        $stmt->execute();
        $stmt->close();

        redirect("app/news");
    }
}
?>

<body>
    <?php include_once '../../shared/header.php'; ?>
    <?php include_once '../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Add News</h1>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="card p-3 shadow-sm">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group mb-3">
                                <label for="title">Title</label>
                                <input type="text" id="title" name="title" class="form-control" placeholder="Enter news title" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="image">Image</label>
                                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                            </div>

                            <div class="form-group mb-3">
                                <label for="content">Content</label>
                                <textarea id="content" name="content" class="form-control" rows="5" placeholder="Enter news content" required></textarea>
                            </div>

                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <ul>
                                        <?php foreach ($errors as $error): ?>
                                            <li><?= htmlspecialchars($error) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <button type="submit" class="btn btn-primary btn-sm">Publish</button>
                            <a href="index.php" class="btn btn-secondary btn-sm">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include_once '../../shared/footer.php'; ?>
    <?php include_once '../../shared/script.php'; ?>
</body>
</html>
