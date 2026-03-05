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

    <title>Edit Teacher Info</title>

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
                    <h1>Edit Teacher Info</h1>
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
              $password=$_POST["txtPassWord"];
              $id=$_GET["id"];

              $data = mysqli_query($conn,"select*from tbl_teachers where teacher_id='$id'") or die(mysqli_error($conn));
              $row=mysqli_fetch_assoc($data);

              $photo = $row["photo"];
               
              if(!empty($_FILES["txtPhoto"]["name"]))
              {
                $ext = pathinfo($_FILES["txtPhoto"]["name"], PATHINFO_EXTENSION);
                $mainimage = time().rand(1111,9999).".".$ext;
                move_uploaded_file($_FILES["txtPhoto"]["tmp_name"],"uploads/teacher/". $mainimage);
              }
              
              
              $result = mysqli_query($conn,"update tbl_teachers set teacher_name='$teachername',qualification=' $qualification',about='$about',username='$userName',password='$password',photo='$photo' where teacher_id='$id'") or die(mysqli_error($conn));

              if($result==true)
              {
                echo "<script>window.location='teacher.php';</script>";
              }
              else
              {
                echo '<div class="alert alert-danger" role="alert">Error</div>';
              }
            }
            ?>

            <?php 
              if(isset($_GET["id"]))
              {
                $id = $_GET["id"];
                $result = mysqli_query($conn,"select * from tbl_teachers where teacher_id='$id'"); 
                $row = mysqli_fetch_assoc($result);
              }
            ?>

            <div class="row">
              <div class="col-md-12">
              <form method="POST" enctype="multipart/form-data">

                  <div class="row">
                    <div class="col-6">
                    <div class="mb-3">
                      <label for="txtTeacherName" class="form-label">Teacher Name</label>
                      <input value="<?php echo $row["teacher_name"] ?>" type="text" class="form-control" id="txtTeacherName" name="txtTeacherName">
                    </div>
                    </div> 
              
                    <div class="col-6">
                    <div class="mb-3">
                    <label for="txtQualification" class="form-label">Qualification</label>
                    <input value="<?php echo $row["qualification"]?>" type="text" class="form-control" id="txtQualification" name="txtQualification">
                    </div>
                    </div>
                  </div>
                
                <div class="mb-3">
                  <label for="txtAbout" class="form-label">About</label>
                  <textarea class="form-control" id="txtAbout" name="txtAbout" rows="3"><?php echo $row["about"] ?></textarea>
                </div>


                <div class="row">
                  <div class="col-6">
                    <div class="mb-3">
                    <label for="txtusername" class="form-label">UserName</label>
                    <input value="<?php echo $row["username"]?>" type="text" class="form-control" id="txtusername" name="txtusername">
                    </div>
                  </div>

 
                  <div class="col-6">
                    <div class="mb-3">
                    <label for="txtPassWord" class="form-label">PassWord</label>
                    <input value="<?php echo $row["password"]?>" type="text" class="form-control" id="txtPassWord" name="txtPassWord">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-12">
                  <div class="mb-3">
                    <label for="txtPhoto" class="form-label">Photo</label>
                    <input type="file" class="form-control" id="txtPhoto" name="txtPhoto">
                    <img src="uploads/teacher/<?php echo $row["photo"]; ?>" width="100px" height="100px">
                  </div>
                  </div>
                </div>
 
                <button type="submit" name="btnSubmit" class="btn btn-primary">Update</button>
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
</body>


  </body>

</html>
