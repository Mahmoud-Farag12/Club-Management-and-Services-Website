<?php
include_once '../../vendor/env.php';
include_once '../../vendor/functions.php';

global $connect;

if (isset($_GET['id'])) {
    $userId = $_GET['id'];

    // Fetch user data from the database
    $getUser = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($connect, $getUser);
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$user) {
        echo "<script>alert('User not found!'); window.location.href='/app/users';</script>";
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input data, ensuring that POST data is set
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $status = isset($_POST['status']) ? $_POST['status'] : null;

    // Check if email or username already exists
    $checkUser = "SELECT id FROM users WHERE (email = ? OR username = ?) AND id != ?";
    $stmt = mysqli_prepare($connect, $checkUser);
    mysqli_stmt_bind_param($stmt, 'ssi', $email, $username, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "<script>alert('Email or Username already exists!');</script>";
        mysqli_stmt_close($stmt);
    } else {
        mysqli_stmt_close($stmt);

        // Handle file upload for profile image
        $image = $user['image']; // Keep the current image by default
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
            $target_dir = "../../app/users/uploads/";
            $image = time() . '_' . basename($_FILES['image']['name']);
            $target_file = $target_dir . $image;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image = $user['image']; // Revert to the previous image if upload fails
            }
        }

        // Update user data in the database
        $updateUser = "UPDATE users SET name = ?, email = ?, role = ?, username = ?, phone = ?, address = ?, image = ? WHERE id = ?";
        $stmt = mysqli_prepare($connect, $updateUser);
        mysqli_stmt_bind_param($stmt, 'sssssssi', $name, $email, $role, $username, $phone, $address, $image, $userId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // If the role is 'Member', update membership record with status
        if ($role === 'Member') {
            $updateMember = "UPDATE members SET status = ? WHERE user_id = ?";
            $stmt = mysqli_prepare($connect, $updateMember);
            mysqli_stmt_bind_param($stmt, 'si', $status, $userId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // Redirect to the users list page
        redirect('/app/users');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include_once '../../shared/head.php'; ?>

<body>
    <?php include_once '../../shared/header.php'; ?>
    <?php include_once '../../shared/aside.php'; ?>
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Edit User</h1>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-6 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Edit User</h5>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Role</label>
                                    <select name="role" class="form-control" id="roleSelect" required>
                                        <option value="Member" <?php echo $user['role'] == 'Member' ? 'selected' : ''; ?>>Member</option>
                                        <option value="Guest" <?php echo $user['role'] == 'Guest' ? 'selected' : ''; ?>>Guest</option>
                                    </select>
                                </div>
                                <div class="mb-3" id="membershipField" style="display: <?php echo $user['role'] == 'Member' ? 'block' : 'none'; ?>;">
                                    <label class="form-label">Membership Number</label>
                                    <input type="text" name="membership_number" class="form-control" value="<?php echo uniqid('MEM-'); ?>" readonly>
                                </div>
                                <div class="mb-3" id="statusField" style="display: <?php echo $user['role'] == 'Member' ? 'block' : 'none'; ?>;">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="active" <?php echo isset($user['status']) && $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo isset($user['status']) && $user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Profile Image</label>
                                    <input type="file" name="image" class="form-control">
                                    <small>Current image: <img src="../../app/users/uploads/<?php echo $user['image']; ?>" width="100"></small>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include_once '../../shared/footer.php'; ?>
    <?php include_once '../../shared/script.php'; ?>

    <script>
        document.getElementById('roleSelect').addEventListener('change', function() {
            let membershipField = document.getElementById('membershipField');
            let statusField = document.getElementById('statusField');
            if (this.value === 'Member') {
                membershipField.style.display = 'block';
                statusField.style.display = 'block';
            } else {
                membershipField.style.display = 'none';
                statusField.style.display = 'none';
            }
        });
    </script>
</body>

</html>