<?php
include_once '../../../shared/head.php';
auth();
check_admin_session();

include_once '../../../vendor/env.php';
include_once '../../../vendor/functions.php';

global $connect;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    // Check if category name already exists
    $checkCategory = "SELECT id FROM category_merchandise WHERE name = ?";
    $stmt = mysqli_prepare($connect, $checkCategory);
    mysqli_stmt_bind_param($stmt, 's', $name);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "<script>alert('⚠️ Category name already exists!');</script>";
        mysqli_stmt_close($stmt);
    } else {
        mysqli_stmt_close($stmt);
        
        // Insert new category
        $insertCategory = "INSERT INTO category_merchandise (name, description, created_at) VALUES (?, ?, NOW())";
        $stmt = mysqli_prepare($connect, $insertCategory);
        mysqli_stmt_bind_param($stmt, 'ss', $name, $description);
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
?>

<!DOCTYPE html>
<html lang="en">
<body>
    <?php include_once '../../../shared/header.php'; ?>
    <?php include_once '../../../shared/aside.php'; ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Create Category</h1>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-6 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Add New Category</h5>
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Category Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Create</button>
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
