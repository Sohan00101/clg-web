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

    <title>Subject Info</title>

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
                    <h1>Edit Subject</h1>
                    <div class="col-12">
                            <a href="subjects.php" class="btn btn-primary">View</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!--Form -->
            
            <?php
            if(isset($_POST["btnSubmit"]))
            {
              $subject_name=$_POST["txtSubjectName"];
              $degree=$_POST["txtDegree"];
              $sem=$_POST["txtSemester"];
              $subject_description=$_POST["txtSubjectDescription"];
              $teacher=$_POST["txtTeacher"];

              
              
              

              $result = mysqli_query($conn,"update tbl_subjects set subject_name='$subjectname',degree=' $degree',sem='$sem',subject_description='$subject_description',teacher='$teacher' where subject_id='$id'") or die(mysqli_error($conn));

              if($result==true)
              {
                echo "<script>window.location='subjects.php';</script>";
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
                $result = mysqli_query($conn,"select * from tbl_subjects where subject_id='$id'"); 
                $row = mysqli_fetch_assoc($result);
              }
            ?>

            <div class="row">
              <div class="col-md-12">
              <form method="POST" enctype="multipart/form-data">

                  <div class="row">
                    <div class="col-6">
                    <div class="mb-3">
                      <label for="txtSubjectName" class="form-label">Subject name</label>
                      <input type="text" value="<?php echo $row["subject_name"]?>" class="form-control" id="txtSubjectName" name="txtSubjectName">
                    </div>
                    </div> 
              
                    <div class="col-6">
                    <div class="mb-3">
                    <label for="txtDegree" class="form-label">Degree</label>
                    <input type="text" value="<?php echo $row["degree"]?>" class="form-control" id="txtDegree" name="txtDegree">
                    </div>
                    </div>
                  </div>
                
                <div class="mb-3">
                  <label for="txtSubjectDescription" class="form-label">Subject description</label>
                  <textarea class="form-control" id="txtSubjectDescription" name="txtSubjectDescription" rows="3"><?php echo $row["subject_description"]?></textarea>
                </div>


                <div class="row">
                  <div class="col-6">
                    <div class="mb-3">
                    <label for="txtSemester" class="form-label">Semester</label>
                    <input type="text" value="<?php echo $row["sem"]?>" class="form-control" id="txtSemester" name="txtSemester">
                    </div>
                  </div>


                  <div class="col-6">
                  <div class="mb-3">
                    <label for="txtTeacher" class="form-label">Teacher</label>
                    <input type="text" value="<?php echo $row["teacher"]?>" class="form-control" id="txtTeacher" name="txtTeacher">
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
</body>


  </body>

</html>
