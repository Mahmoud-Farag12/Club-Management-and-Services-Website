<?php
include_once '../../shared/head.php';
auth();
check_admin_session();

include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

// Fetch sponsorship details
if (isset($_GET['view'])) {
    $id = intval($_GET['view']);
    $select = "SELECT * FROM sponsorships WHERE id = $id";
    $sponsorQuery = mysqli_query($connect, $select);
    $sponsor = mysqli_fetch_assoc($sponsorQuery);
}
?>

<body>
<?php include_once '../../shared/header.php'; ?>
<?php include_once '../../shared/aside.php'; ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>View Sponsor</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="index.php">Sponsorship</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="bi bi-eye"></i> Sponsor Details
                        </h5>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Logo:</strong>
                            </div>
                            <div class="col-md-8">
                                <?php
                                $imgPath = "./uploads/" . htmlspecialchars($sponsor['logo']);
                                if (!empty($sponsor['logo']) && file_exists($imgPath)) {
                                    echo "<img src='$imgPath' class='img-fluid' width='150'>";
                                } else {
                                    echo "<img src='../../assets/img/placeholder.png' class='img-fluid' width='150'>";
                                }
                                ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Sponsor Name:</strong>
                            </div>
                            <div class="col-md-8">
                                <p><?= htmlspecialchars($sponsor['name']) ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Type:</strong>
                            </div>
                            <div class="col-md-8">
                                <p><?= htmlspecialchars(ucfirst($sponsor['type'])) ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Status:</strong>
                            </div>
                            <div class="col-md-8">
                                <p><?= htmlspecialchars(ucfirst($sponsor['status'])) ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Start Date:</strong>
                            </div>
                            <div class="col-md-8">
                                <p><?= htmlspecialchars($sponsor['start_date']) ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>End Date:</strong>
                            </div>
                            <div class="col-md-8">
                                <p><?= htmlspecialchars($sponsor['end_date']) ?></p>
                            </div>
                        </div>

                        <div class="text-end">
                            <a href="index.php" class="btn btn-secondary btn-sm">Back to Sponsorship List</a>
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
