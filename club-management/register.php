<?php
// Add error reporting at the top
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once './admin/vendor/env.php';
include_once './admin/vendor/functions.php';

global $connect;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Check if email or username already exists
    $checkUser = "SELECT id FROM users WHERE email = ? OR username = ?";
    $stmt = mysqli_prepare($connect, $checkUser);
    mysqli_stmt_bind_param($stmt, 'ss', $email, $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "<script>alert('Email or Username already exists!');</script>";
        mysqli_stmt_close($stmt);
    } else {
        mysqli_stmt_close($stmt);

        // Handle file upload
        $image = 'user.png';  // Default image if upload fails
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
            $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/club-management/admin/app/users/uploads/";
            $image = time() . '_' . basename($_FILES['image']['name']);
            $target_file = $target_dir . $image;

            // Move the uploaded file to the target directory
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image = 'user.png';  // Default if upload fails
            }
        }

        // Insert user as a Guest by default
        $role = 'Guest';
        $insertUser = "INSERT INTO users (name, email, role, username, password, phone, address, image, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = mysqli_prepare($connect, $insertUser);
        mysqli_stmt_bind_param($stmt, 'ssssssss', $name, $email, $role, $username, $password, $phone, $address, $image);
        mysqli_stmt_execute($stmt);
        $user_id = mysqli_insert_id($connect);
        mysqli_stmt_close($stmt);
        
        // Register as a Guest
        $register_date = date('Y-m-d');
        $insertGuest = "INSERT INTO guests (user_id, register_date) VALUES (?, ?)";
        $stmt = mysqli_prepare($connect, $insertGuest);
        mysqli_stmt_bind_param($stmt, 'is', $user_id, $register_date);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        echo "<script>alert('Registration successful! Please login.'); window.location.href='login.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link href="../admin/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #333300;
            background: linear-gradient(135deg, #333300 0%, #1a1a00 50%, #000000 100%);
            color: #fff;
            font-family: 'Montserrat', sans-serif;
        }
        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background-color: #121212;
            border-radius: 15px;
            border: 1px solid #ffcc00;
            padding: 35px 40px;
            box-shadow: 0 8px 30px rgba(255, 204, 0, 0.2);
            width: 500px;
            max-width: 500px;
        }
        .card-title {
            color: #ffcc00;
            font-weight: 700;
            font-size: 28px;
            text-align: center;
            margin-bottom: 25px;
        }
        .form-control, select.form-control, textarea.form-control {
            background-color: #242424;
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #333;
            margin-bottom: 18px;
            color: #fff;
            width: 100%;
            box-sizing: border-box;
        }
        .form-control:focus, select.form-control:focus, textarea.form-control:focus {
            background-color: #242424;
            border-color: #ffcc00;
            box-shadow: 0 0 0 0.2rem rgba(255, 204, 0, 0.25);
            color: #fff;
        }
        label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #ffcc00;
            display: block;
        }
        .btn-custom {
            cursor: pointer;
            display: block;
            padding: 12px 24px;
            font-size: 18px;
            color: #000;
            background-color: #ffcc00;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        .btn-custom:hover {
            background-color: #e6b800;
        }
        .text-center {
            text-align: center;
            margin-top: 20px;
        }
        /* Status and duration styling */
        .status-duration-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            width: 100%;
        }
        .status-duration-row > div {
            width: 48%;
        }
        /* Improve spacing in wider card */
        .mb-3 {
            margin-bottom: 18px;
        }
        /* Allow textarea to be taller since we have more space */
        textarea.form-control {
            resize: vertical;
            min-height: 80px;
            max-height: 150px;
        }
        a {
            color: #ffcc00;
            text-decoration: none;
        }
        a:hover {
            color: #e6b800;
            text-decoration: underline;
        }
        select option {
            background-color: #242424;
            color: #fff;
        }
        input[type="file"].form-control {
            padding: 8px 12px;
        }
        /* Add custom styles for the membership prefix */
        .membership-input-container {
            position: relative;
            display: flex;
            align-items: center;
            background-color: #242424;
            border-radius: 8px;
            border: 1px solid #333;
            margin-bottom: 18px;
        }
        .membership-input-container:focus-within {
            border-color: #ffcc00;
            box-shadow: 0 0 0 0.2rem rgba(255, 204, 0, 0.25);
        }
        .membership-input {
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            margin-bottom: 0 !important;
            padding-left: 15px !important;
        }
        .membership-input:focus {
            outline: none !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow">
        <h3 class="card-title">Register</h3>
        
        <!-- Register Form -->
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>Phone</label>
                <input type="tel" name="phone" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control" rows="2" required></textarea>
            </div>
            
            <div class="mb-3">
                <label>Profile Image</label>
                <input type="file" name="image" class="form-control">
            </div>
            
            <button type="submit" class="btn-custom">Register</button>
        </form>
        
        <div class="text-center">
            <span style="color: #fff;">Already have an account?</span> <a href="login.php">Login here</a>
        </div>
    </div>
</div>

<script src="../admin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
