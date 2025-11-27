<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

if (!isset($_GET['view']) || empty($_GET['view'])) {
    redirect("/app/store/merchandise");
}

$id = intval($_GET['view']);

$query = "SELECT m.*, c.name as category_name 
          FROM merchandise m 
          LEFT JOIN category_merchandise c ON m.category_id = c.id 
          WHERE m.id = $id";

$result = mysqli_query($connect, $query);
$merch = mysqli_fetch_assoc($result);

if (!$merch) {
    redirect("/app/store/merchandise");
}
?>

<body>
<?php include_once '../../../shared/header.php'; ?>
<?php include_once '../../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>View Merchandise</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin">Home</a></li>
                <li class="breadcrumb-item"><a href="/app/store/merchandise">Merchandise</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($merch['name']) ?></li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="row">
                            <!-- Images Column (Carousel) -->
                            <div class="col-md-5 text-center mb-4 mb-md-0">
                                <div id="imageCarousel" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        <!-- Main Image -->
                                        <div class="carousel-item active">
                                            <img src="../merchandise/uploads/<?= htmlspecialchars($merch['image']) ?>" class="d-block w-100 img-fluid rounded shadow" alt="Main Image">
                                        </div>

                                        <!-- Additional Images -->
                                        <?php if ($merch['image2']) : ?>
                                            <div class="carousel-item">
                                                <img src="../merchandise/uploads/<?= htmlspecialchars($merch['image2']) ?>" class="d-block w-100 img-fluid rounded shadow" alt="Image 2">
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($merch['image3']) : ?>
                                            <div class="carousel-item">
                                                <img src="../merchandise/uploads/<?= htmlspecialchars($merch['image3']) ?>" class="d-block w-100 img-fluid rounded shadow" alt="Image 3">
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($merch['image4']) : ?>
                                            <div class="carousel-item">
                                                <img src="../merchandise/uploads/<?= htmlspecialchars($merch['image4']) ?>" class="d-block w-100 img-fluid rounded shadow" alt="Image 4">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Carousel Controls -->
                                    <button class="carousel-control-prev" type="button" data-bs-target="#imageCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#imageCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Text Info Column -->
                            <div class="col-md-7">
                                <h3 class="fw-bold mb-4 border-bottom pb-2"><?= htmlspecialchars($merch['name']) ?></h3>

                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Category:</strong> <?= htmlspecialchars($merch['category_name']) ?>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Price:</strong>
                                        <span class="text-success fw-semibold">EGP <?= number_format($merch['price'], 2) ?></span>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Quantity:</strong> <?= intval($merch['quantity']) ?>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Stock Status:</strong>
                                        <span class="badge bg-<?= $merch['stock_status'] == 'in_stock' ? 'success' : 'danger' ?>">
                                            <?= htmlspecialchars($merch['stock_status']) ?>
                                        </span>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Size:</strong> <?= htmlspecialchars($merch['size']) ?>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Color:</strong> <?= htmlspecialchars($merch['color']) ?>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>SKU:</strong> <code><?= htmlspecialchars($merch['sku']) ?></code>
                                    </li>

                                    <li class="list-group-item">
                                        <strong>Review:</strong>
                                        <p class="text-muted mt-1 mb-0"><?= nl2br(htmlspecialchars($merch['review'])) ?></p>
                                    </li>
                                </ul>

                                <div class="mt-4 d-flex gap-2">
                                    <a href="index.php" class="btn btn-outline-secondary">Back</a>
                                    <a href="edit.php?edit=<?= $merch['id'] ?>" class="btn btn-outline-primary">Edit</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once '../../../shared/footer.php'; ?>
<?php include_once '../../../shared/script.php'; ?>

<!-- Custom CSS for Carousel Arrows -->
<style>
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color:rgb(255, 119, 0); /* Change this to your preferred color */
    }

    .carousel-control-prev-icon:hover,
    .carousel-control-next-icon:hover {
        background-color:rgb(164, 123, 9); /* Darker shade for hover */
    }
</style>

</body>
</html>
