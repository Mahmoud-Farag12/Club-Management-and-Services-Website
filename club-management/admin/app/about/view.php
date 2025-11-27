<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

$id = intval($_GET['view'] ?? 0);
$select = mysqli_query($connect, "SELECT * FROM about WHERE id = $id");
$about = mysqli_fetch_assoc($select);

if (!$about) {
    redirect("app/about");
}
?>

<body>
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>View About Entry</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">About Us</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body pt-4">
                        <h3><?= htmlspecialchars($about['title']) ?></h3>
                        <p><strong>Date Created:</strong> <?= date("Y-m-d H:i", strtotime($about['created_at'])) ?></p>

                        <?php if ($about['image']): ?>
                            <div class="mb-3">
                                <img src="../../app/about/uploads/<?= htmlspecialchars($about['image']) ?>" width="100%" alt="Image">
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <p><?= nl2br(htmlspecialchars($about['content'])) ?></p>
                        </div>

                        <a href="index.php" class="btn btn-secondary">Back</a>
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
