<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

global $connect;

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id = intval($_GET['edit']);

    // Fetch the category details from the database
    $selectCategory = "SELECT id, name, description FROM category_merchandise WHERE id = ?";
    $stmt = mysqli_prepare($connect, $selectCategory);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $categoryId, $categoryName, $categoryDescription);

    if (mysqli_stmt_num_rows($stmt) == 0) {
        echo "<script>alert('⚠️ Category not found!'); window.location.href = '/app/store/categories';</script>";
        exit;
    }

    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Sanitize and get form inputs
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);

        // Check if category name already exists
        $checkCategory = "SELECT id FROM category_merchandise WHERE name = ? AND id != ?";
        $stmt = mysqli_prepare($connect, $checkCategory);
        mysqli_stmt_bind_param($stmt, 'si', $name, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            echo "<script>alert('⚠️ Category name already exists!');</script>";
            mysqli_stmt_close($stmt);
        } else {
            mysqli_stmt_close($stmt);

            // Update category details in the database
            $updateCategory = "UPDATE category_merchandise SET name = ?, description = ? WHERE id = ?";
            $stmt = mysqli_prepare($connect, $updateCategory);
            mysqli_stmt_bind_param($stmt, 'ssi', $name, $description, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // Redirect to categories list page
            if (function_exists('redirect')) {
                redirect('/app/store/categories');
            } else {
                echo "<script>window.location.href = '/app/store/categories';</script>";
            }
            exit;
        }
    }
} else {
    echo "<script>alert('⚠️ Invalid category ID!'); window.location.href = '/app/store/categories';</script>";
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
            <h1>Edit Category</h1>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-6 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Edit Category</h5>
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Category Name</label>
                                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($categoryName) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" required><?= htmlspecialchars($categoryDescription) ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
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
