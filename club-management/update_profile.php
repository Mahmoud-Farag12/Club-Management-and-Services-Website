<?php
// Initialize variables to avoid undefined errors
$success = false;
$errors = [];

// Add other necessary includes and code here
include_once 'vendor/env.php';
include_once 'vendor/functions.php';
include_once 'shared/head.php';
include_once 'shared/header.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? $user['name'];
    $username = $_POST['username'] ?? $user['username'];
    $email = $_POST['email'] ?? $user['email'];
    $phone = $_POST['phone'] ?? $user['phone'];
    $address = $_POST['address'] ?? $user['address'];
    
    // Handle image upload
    $image = $user['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'admin/app/users/uploads/';
        $file_name = basename($_FILES['image']['name']);
        $file_path = $upload_dir . $file_name;
        
        // Check if file is an image
        $image_info = getimagesize($_FILES['image']['tmp_name']);
        if ($image_info !== false) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                $image = $file_name;
            } else {
                $errors[] = "Failed to upload image.";
            }
        } else {
            $errors[] = "File is not an image.";
        }
    }
    
    // Handle password change if fields are filled
    if (!empty($_POST['current_password']) || !empty($_POST['new_password']) || !empty($_POST['confirm_password'])) {
        if (empty($_POST['current_password'])) {
            $errors[] = "Current password is required to change password.";
        } elseif (!password_verify($_POST['current_password'], $user['password'])) {
            $errors[] = "Current password is incorrect.";
        } elseif (empty($_POST['new_password']) || empty($_POST['confirm_password'])) {
            $errors[] = "Both new password and confirmation are required.";
        } elseif ($_POST['new_password'] !== $_POST['confirm_password']) {
            $errors[] = "New passwords do not match.";
        } else {
            $password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            // Update password in the database
            $query = "UPDATE users SET password = ? WHERE id = ?";
            $stmt = mysqli_prepare($connect, $query);
            mysqli_stmt_bind_param($stmt, 'si', $password, $user_id);
            mysqli_stmt_execute($stmt);
        }
    }
    
    // Update other user info if no errors
    if (empty($errors)) {
        $query = "UPDATE users SET name = ?, username = ?, email = ?, phone = ?, address = ?, image = ? WHERE id = ?";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, 'ssssssi', $name, $username, $email, $phone, $address, $image, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = true;
            // Refresh user data
            $query = "SELECT * FROM users WHERE id = ?";
            $stmt = mysqli_prepare($connect, $query);
            mysqli_stmt_bind_param($stmt, 'i', $user_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);
        } else {
            $errors[] = "Failed to update profile: " . mysqli_error($connect);
        }
    }
}
?>

<style>
    /* Main container styling */
    .update-profile-container {
        max-width: 900px;
        margin: 2rem auto;
    }
    
    /* Card styling */
    .profile-card {
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        border: none;
        overflow: hidden;
    }
    
    .card-body {
        padding: 2.5rem;
    }
    
    /* Profile image styling */
    .profile-image-container {
        position: relative;
        margin: 0 auto 1.5rem;
        width: fit-content;
    }
    
    .profile-image {
        width: 160px;
        height: 160px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #4e73df;
        box-shadow: 0 4px 10px rgba(78, 115, 223, 0.3);
        transition: all 0.3s ease;
    }
    
    .profile-image:hover {
        transform: scale(1.03);
        box-shadow: 0 6px 15px rgba(78, 115, 223, 0.4);
    }
    
    /* Form elements styling */
    .form-label {
        font-weight: 600;
        color: #4a4a4a;
        margin-bottom: 0.5rem;
    }
    
    .form-control {
        border-radius: 8px;
        padding: 0.75rem 1rem;
        border: 1px solid #e0e0e0;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
    }
    
    textarea.form-control {
        min-height: 100px;
    }
    
    /* Section dividers */
    .section-divider {
        margin: 2rem 0;
        border: 0;
        height: 1px;
        background: linear-gradient(to right, transparent, #e0e0e0, transparent);
    }
    
    /* Password section */
    .password-section h5 {
        color: #4a4a4a;
        margin-bottom: 1.5rem;
        font-weight: 600;
    }
    
    /* Buttons */
    .btn-primary {
        background-color: #4e73df;
        border-color: #4e73df;
        padding: 0.6rem 1.75rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        background-color: #3a5bc7;
        border-color: #3a5bc7;
        transform: translateY(-1px);
    }
    
    .btn-outline-secondary {
        padding: 0.6rem 1.75rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-outline-secondary:hover {
        transform: translateY(-1px);
    }
    
    /* Alerts */
    .alert {
        border-radius: 8px;
        padding: 1rem 1.25rem;
    }
    
    .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }
    
    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }
    
    /* File upload styling */
    .file-upload-wrapper {
        margin: 1.5rem auto;
        max-width: 250px;
    }
    
    .file-upload-label {
        display: block;
        margin-bottom: 0.5rem;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem;
        }
        
        .profile-image {
            width: 120px;
            height: 120px;
        }
    }
</style>

<main class="container update-profile-container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card profile-card">
                <div class="card-body">
                    <h3 class="text-center mb-4" style="color: #4e73df; font-weight: 700;">Update Your Profile</h3>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success text-center">Profile updated successfully!</div>
                    <?php endif; ?>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <h6 class="alert-heading">Please fix these errors:</h6>
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="profile-image-container text-center">
                            <img id="imagePreview" src="<?= base_url('admin/app/users/uploads/' . $user['image']) ?>" class="profile-image" alt="Profile Image">
                        </div>
                        
                        <div class="file-upload-wrapper text-center">
                            <label for="image" class="file-upload-label">Change Profile Picture</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="text-muted d-block mt-1">JPG, PNG or GIF (Max 2MB)</small>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
                                </div>
                                
                                <div class="mb-4">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="3"><?= htmlspecialchars($user['address']) ?></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="section-divider">
                        
                        <div class="password-section">
                            <h5 class="text-center">Change Password</h5>
                            <p class="text-muted text-center mb-4">Leave blank if you don't want to change your password</p>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Current Password</label>
                                        <input type="password" class="form-control" id="current_password" name="current_password">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">New Password</label>
                                        <input type="password" class="form-control" id="new_password" name="new_password">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-primary me-3">
                                </i>Save Changes
                            </button>
                            <a href="profile.php" class="btn btn-outline-secondary">
                                </i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    // Enhanced image preview functionality
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        
        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                alert('File size exceeds 2MB limit');
                this.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.add('animate__animated', 'animate__pulse');
                setTimeout(() => {
                    preview.classList.remove('animate__animated', 'animate__pulse');
                }, 1000);
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>