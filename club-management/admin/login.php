<?php
include_once './vendor/env.php';
include_once './vendor/functions.php';
include_once './shared/head.php';


if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $select = "SELECT * FROM `admins` WHERE `email` = '$email'";
  $data = mysqli_query($connect, $select);
  $userdata = mysqli_fetch_assoc($data);

  if ($userdata && password_verify($password, $userdata['password'])) {

    $_SESSION['auth'] = [
      "user_id" => $userdata['id'],
      "name" => $userdata['name'],
      "email" => $userdata['email'],
      "phone" => $userdata['phone'],
      "image" => $userdata['image'],
      "login_at" => time()  // Store login timestamp in session
    ];

    redirect('index.php');
  } else {
    echo "Wrong email or password";
  }
}

if (isset($_GET['logout'])) {
  session_unset();
  session_destroy();
  redirect('login.php');
}

?>
<!DOCTYPE html>
<html lang="en">



<body>

  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.html" class="logo d-flex align-items-center w-auto">
                  <img src="assets/img/logo.png" alt="">
                  <span class="d-none d-lg-block">Login</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                    <p class="text-center small">Enter your username & password to login</p>
                  </div>

                  <form class="row g-3 needs-validation" method="post">

                    <div class="col-12">
                      <label for="email" class="form-label">Email</label>
                      <div class="input-group has-validation">
                        <input type="email" name="email" class="form-control" id="email" required>
                        <div class="invalid-feedback">Please enter your email.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback">Please enter your password!</div>
                    </div>


                    <div class="col-12">
                      <button class="btn btn-primary w-100" name="login" type="submit">Login</button>
                    </div>
                    <!-- <div class="col-12">
                      <p class="small mb-0">Don't have account? <a href="<?= admin_url("register.php") ?>">Create an account</a></p>
                    </div> -->
                  </form>

                </div>
              </div>

              <div class="credits">

                Designed by <a href="<?= admin_url("login.php") ?>">Club Hub</a>
              </div>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->


  <?php

  include_once './shared/script.php';
  ?>

</body>

</html>