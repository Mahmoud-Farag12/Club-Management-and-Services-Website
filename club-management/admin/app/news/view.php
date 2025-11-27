<?php
include_once '../../shared/head.php'; 
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

// Validate and fetch news by ID
if (!isset($_GET['view']) || empty($_GET['view'])) {
    redirect("index.php");
}

$id = intval($_GET['view']);
$newsQuery = mysqli_query($connect, "SELECT * FROM news WHERE id = $id");
$news = mysqli_fetch_assoc($newsQuery);

if (!$news) {
    redirect("index.php");
}
?>

<body>
    <?php include_once '../../shared/header.php'; ?>
    <?php include_once '../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle d-flex justify-content-between align-items-center">
            <h1>View News</h1>
            <a href="index.php" class="btn btn-outline-secondary btn-sm">← Back to News</a>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h3 class="card-title mb-3"><?= htmlspecialchars($news['title']) ?></h3>

                            <p class="text-muted mb-3">
                                <i class="bi bi-calendar-event me-1"></i>
                                <strong>Published:</strong> <?= date('F j, Y, g:i A', strtotime($news['created_at'])) ?>
                            </p>

                            <?php if ($news['image']): ?>
                                <div class="mb-4 text-center">
                                    <img src="<?= admin_url('app/news/uploads/' . $news['image']) ?>" alt="News Image" class="img-fluid rounded shadow-sm" style="max-height: 400px;">
                                </div>
                            <?php else: ?>
                                <div class="alert alert-light text-muted">No image available for this news.</div>
                            <?php endif; ?>

                            <div>
                                <h5 class="fw-bold">Content</h5>
                                <p class="text-body"><?= nl2br(htmlspecialchars($news['content'])) ?></p>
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
