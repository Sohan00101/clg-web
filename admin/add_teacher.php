<?php 
session_start();
if(!isset($_SESSION["islogin"]))
{
  echo"<script>window.location='index.php'</script>";
}
?>
<?php include 'includes/connection.php' ?>

<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700" rel="stylesheet">

    <title>Teacher Info</title>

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

<body class="is-preload">

    <!-- Wrapper -->
    <div id="wrapper">

      <!-- Main -->
        <div id="main">
          <div class="inner">

            <!-- Header -->
            <?php include 'includes/header.php' ?>

            <!-- Page Heading -->
            <div class="page-heading">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-md-12">
                    <h1>Add Teacher</h1>
                    <div class="col-12">
                            <a href="teacher.php" class="btn btn-primary">View</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!--Form -->
            
            <?php
            if(isset($_POST["btnSubmit"]))
            {
              $teachername=$_POST["txtTeacherName"];
              $qualification=$_POST["txtQualification"];
              $about=$_POST["txtAbout"];
              $username=$_POST["txtusername"];
              $password=$_POST["txtpassword"];

              $photo = "test.jpg";
              
              if(!empty($_FILES["txtPhoto"]["name"]))
              {
                $ext = pathinfo($_FILES["txtPhoto"]["name"], PATHINFO_EXTENSION);
                $photo = time().rand(1111,9999).".".$ext;
                move_uploaded_file($_FILES["txtPhoto"]["tmp_name"],"uploads/teacher/". $photo);
              }

              $result = mysqli_query($conn,"insert into tbl_teachers (teacher_name,qualification,about,username,password,photo) values ('$teachername','$qualification','$about','$username','$password','$photo')") or die(mysqli_error($conn));

              if($result==true)
              {
                echo '<div class="alert alert-success" role="alert">Teacher Info Inserted Successfully!<div>';
              }
              else
              {
                echo '<div class="alert alert-danger" role="alert">Error</div>';
              }
            }
            ?>


            <div class="row">
              <div class="col-md-12">
              <form id="form1" method="POST" enctype="multipart/form-data">

                  <div class="row">
                    <div class="col-6">
                    <div class="mb-3">
                      <label for="txtTeacherName" class="form-label">Teacher Name<span class="star">*</span></label>
                      <input type="text" class="form-control" id="txtTeacherName" name="txtTeacherName">
                    </div>
                    </div> 
              
                    <div class="col-6">
                    <div class="mb-3">
                    <label for="txtQualification" class="form-label">Qualification<span class="star">*</span></label>
                    <input type="text" class="form-control" id="txtQualification" name="txtQualification">
                    </div>
                    </div>
                  </div>
                
                <div class="mb-3">
                  <label for="txtAbout" class="form-label">About<span class="star">*</span></label>
                  <textarea class="form-control" id="txtAbout" name="txtAbout" rows="3"></textarea>
                </div>


                <div class="row">
                  <div class="col-6">
                    <div class="mb-3">
                    <label for="txtusername" class="form-label">Username<span class="star">*</span></label>
                    <input type="text" class="form-control" id="txtusername" name="txtusername">
                    </div>
                  </div>


                  <div class="col-6">
                  <div class="mb-3">
                    <label for="txtpassword" class="form-label">Password<span class="star">*</span></label>
                    <input type="password" class="form-control" id="txtpassword" name="txtpassword">
                  </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-12">
                  <div class="mb-3">
                    <label for="txtPhoto" class="form-label">Photo<span class="star">*</span></label>
                    <input type="file" class="form-control" id="txtPhoto" name="txtPhoto">
                  </div>
                  </div>
                </div>

                   
                <button type="submit" name="btnSubmit" class="btn btn-primary">Submit</button>
              </form>
              </div>
            </div>
            <!--Form -->
            

          </div>
        </div>

      <!-- Sidebar -->
        <?php include 'includes/sidebar.php'?>

    </div>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/transition.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>
    <script>
      $("#form1").validate({
        rules:
        {
          txtTeacherName:
          {
            required:true
          },
          txtQualification:
          {
            required:true
          },
          txtAbout:
          {
            required:true
          },
          txtusername:
          {
            required:true
          },
          txtpassword:
          {
            required:true
          }
        },
        messages:
        {
          txtTeacherName:
          {
            required:"this feild is mandatory."
          },
          txtQualification:
          {
            required:"this feild is mandatory."
          },
          txtAbout:
          {
            required:"this feild is mandatory."
          },
          txtusername:
          {
            required:"this feild is mandatory."
          },
          txtpassword:
          {
            required:"this feild is mandatory."
          }
        }
      });

    </script>
</body>


  </body>

</html>
