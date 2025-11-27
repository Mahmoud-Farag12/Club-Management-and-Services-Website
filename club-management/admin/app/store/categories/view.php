<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

global $connect;

// Debugging: Check what is received in $_GET
if (!isset($_GET['view']) || !filter_var($_GET['view'], FILTER_VALIDATE_INT)) {
    header("Location: index.php"); // Redirect to categories page instead of showing error
    exit;
}

$id = intval($_GET['view']); // Use 'view' instead of 'id'

// Fetch category data
$query = "SELECT name, description, created_at FROM category_merchandise WHERE id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// If category is not found, redirect to index
if (!$category) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<body>
<?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>


    <main id="main" class="main">
        <div class="pagetitle">
            <h1>View Category</h1>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-6 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Category Details</h5>
                            <table class="table">
                                <tr>
                                    <th>Name:</th>
                                    <td><?= htmlspecialchars($category['name']) ?></td>
                                </tr>
                                <tr>
                                    <th>Description:</th>
                                    <td><?= htmlspecialchars($category['description']) ?></td>
                                </tr>
                                <tr>
                                    <th>Created At:</th>
                                    <td><?= htmlspecialchars($category['created_at']) ?></td>
                                </tr>
                            </table>
                            <a href="index.php" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include_once '../../../shared/footer.php'; ?>
    <?php include_once '../../../shared/script.php'; ?>
</body>
</html>
