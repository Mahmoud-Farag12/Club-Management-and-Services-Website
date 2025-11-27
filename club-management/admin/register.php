<?php
include_once './vendor/env.php';
include_once './shared/head.php';


$message = null;
if (isset($_POST['register'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $password = $_POST['password'];

  $select = "SELECT * FROM `admins` where `email` = '$email' ";
  $data = mysqli_query($connect , $select);
  $numRows = mysqli_num_rows($data);
  if($numRows > 0){
    echo "Email Already Exist";
  }else{
    $hashed_password = password_hash($password,PASSWORD_DEFAULT);
    $image_name = rand(0, 1000) . $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $location = "app/users/uploads/$image_name";
    $full_path =$location;
    $result = move_uploaded_file($tmp_name, $location);
  
    $insert = "INSERT INTO admins (name, phone, password, email, role, image) VALUES ('$name', '$phone', '$hashed_password', '$email', 'admin', '$full_path')";
    $i = mysqli_query($connect, $insert);
    redirect("login.php");
  }


}
?>
<!DOCTYPE html>
<html lang="en">



<body>
  <?php
  include_once './shared/header.php';
  include_once './shared/aside.php';
  ?>
  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-6 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.html" class="logo d-flex align-items-center w-auto">
                  <img src="assets/img/logo.png" alt="">
                  <span class="d-none d-lg-block">Registration</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Create an Account</h5>
                    <p class="text-center small">Enter your personal details to create account</p>
                  </div>

                  <form class="row g-3 needs-validation" method="post" enctype="multipart/form-data">
                    <div class="col-12">
                      <label for="yourName" class="form-label">Full Name</label>
                      <input type="text" name="name" class="form-control" id="yourName" required placeholder="Enter your name">
                      <div class="invalid-feedback">Please, enter your name!</div>
                    </div>

                    <div class="col-12">
                      <label for="yourEmail" class="form-label">Your Email</label>
                      <input type="email" name="email" class="form-control" id="yourEmail" required placeholder="Enter your email">
                      <div class="invalid-feedback">Please enter a valid Email adddress!</div>
                    </div>

                    <div class="col-12">
                      <label for="phone" class="form-label">Phone</label>
                      <input type="number" name="phone" class="form-control" id="phone" required placeholder="Enter your number">
                      <div class="invalid-feedback">Please enter your phone number.</div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" required placeholder="Enter your password">
                      <div class="invalid-feedback">Please enter your password!</div>
                    </div>
                    <div class="col-12">
                      <label for="image" class="form-label">Image </label>
                      <input type="file" name="image" class="form-control" id="image" required>
                      <div class="invalid-feedback">Please enter your password!</div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-primary w-100" name="register" type="submit">Create Account</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Already have an account? <a href="<?= admin_url("login.php") ?>">Log in</a></p>
                    </div>
                  </form>

                </div>
              </div>

              <div class="credits">

                Designed by <a href="<?= admin_url("register.php") ?>">Club Hub</a>
              </div>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->
  <?php
include_once './shared/footer.php';
  include_once './shared/script.php';
  ?>

</body>

</html>