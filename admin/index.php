<?php
session_start();
include "includes/connection.php" ?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700" rel="stylesheet">

  <title>Login Page</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!--
Ramayana CSS Template
https://templatemo.com/tm-529-ramayana
-->

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-style.css">
  <link rel="stylesheet" href="assets/css/owl.css">

</head>

<body>
<?php 
  if(isset($_POST["btnlogin"]))
  {
    $username = $_POST["txtusername"];
    $password = $_POST["txtpassword"];

    $result = mysqli_query($conn,"select * from login WHERE username='$username' and password='$password'") or die(mysqli_error($conn));

    if(mysqli_num_rows(result : $result) <= 0)
    {
      echo "username or password not found";
    }
    else
    {
      $_SESSION["islogin"]="yes";
      echo"<script>window.location='dashboard.php'</script>";
    }
  }
?>
  <form method="POST">
  <section class="vh-100" style="background-color: #9575cd;">
    <div class="container py-5 h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
          <div class="card shadow-2-strong" style="border-radius: 1rem;">
            <div class="card-body p-5 text-center">

              <h3 class="mb-5">Sign in</h3>

              <div data-mdb-input-init class="form-outline mb-4">
                <label class="form-label" for="txtusername">Username</label>
                <input type="text" id="txtusername" name="txtusername" class="form-control form-control-lg" />
              </div>

              <div data-mdb-input-init class="form-outline mb-4">
                <label class="form-label" for="txtpassword">Password</label>
                <input type="password" id="txtpassword" name ="txtpassword" class="form-control form-control-lg" />
              </div>


              <button name="btnlogin" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg btn-block"
                type="submit">Login</button>

              <hr class="my-4">

            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  </form>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <script src="assets/js/browser.min.js"></script>
  <script src="assets/js/breakpoints.min.js"></script>
  <script src="assets/js/transition.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/custom.js"></script>
</body>

</html>