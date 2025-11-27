<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

// Validate and fetch news item by ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect("/app/news");
}

$id = intval($_GET['id']);
$newsQuery = "SELECT * FROM news WHERE id = $id";
$result = mysqli_query($connect, $newsQuery);
$news = mysqli_fetch_assoc($result);

if (!$news) {
    redirect("/app/news");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $content = htmlspecialchars($_POST['content']);
    $image = $news['image']; // Default to current image

    // Handle image upload if new one provided
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "../../app/news/uploads/";
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            if ($news['image']) {
                @unlink($uploadDir . $news['image']); // Delete old image
            }
            $image = $imageName;
        }
    }

    // Update news
    $updateQuery = "UPDATE news SET 
                    title = '$title',
                    content = '$content',
                    image = '$image',
                    updated_at = NOW()
                    WHERE id = $id";
    mysqli_query($connect, $updateQuery);

    redirect("/app/news");
}
?>

<body>
    <?php include_once '../../shared/header.php'; ?>
    <?php include_once '../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Edit News</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/app/news">Home</a></li>
                    <li class="breadcrumb-item active">Edit News</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Update News</h5>

                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($news['title']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Content</label>
                                    <textarea name="content" rows="5" class="form-control" required><?= htmlspecialchars($news['content']) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Image</label><br>
                                    <?php if ($news['image']): ?>
                                        <img src="<?= admin_url('app/news/uploads/' . $news['image']) ?>" width="100" alt="Current Image"><br>
                                    <?php endif; ?>
                                    <input type="file" name="image" class="form-control mt-2">
                                    <small class="text-muted">Leave empty to keep current image.</small>
                                </div>

                                <button type="submit" class="btn btn-primary">Update News</button>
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
