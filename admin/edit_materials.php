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

    <title>Edit Material</title>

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
                    <h1>Edit Material</h1>
                    <div class="col-12">
                        <a href="materials.php" class="btn btn-primary">View</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!--Form -->
            
            <?php
            if(isset($_POST["btnSubmit"]))
            {
              $material_name = $_POST["txtMaterialName"];
              $subject = $_POST["txtSubject"];
              $description = $_POST["txtDescription"];
              $id = $_GET["id"];

              $zipfile = "test.jpg";

              $data = mysqli_query($conn,"select*from tbl_materials where material_id='$id'") or die(mysqli_error($conn));
              $row=mysqli_fetch_assoc($data);

              if(!empty($_FILES["txtZipFile"]["name"]))
              {
                $ext = pathinfo($_FILES["txtZipFile"]["name"], PATHINFO_EXTENSION);
                $mainimage = time().rand(1111,9999).".".$ext;
                move_uploaded_file($_FILES["txtZipFile"]["tmp_name"],"uploads/material/". $mainimage);
              }

              $result = mysqli_query($conn,"update tbl_matreials set material_name='$material_name',subject_id=' $subject',description='$description',zipfile='$zipfile' where material_id='$id'") or die(mysqli_error($conn));

              if($result==true)
              {
                echo "<script>window.location='materials.php';</script>";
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
                $result = mysqli_query($conn,"select * from tbl_materials where material_id='$id'"); 
                $row = mysqli_fetch_assoc($result);
              }
            ?>

            <div class="row">
              <div class="col-md-12">
              <form method="POST" enctype="multipart/form-data">

                  <div class="row">
                    <div class="col-6">
                    <div class="mb-3">
                      <label for="txtMaterialName" class="form-label">Material Name</label>
                      <input value="<?php echo $row["material_name"] ?>" type="text" class="form-control" id="txtMaterialName" name="txtMaterialName">
                    </div>
                    </div> 
              
                    <div class="col-6">
                    <div class="mb-3">
                    <label for="txtSubject" class="form-label">Subject</label>
                    <select class="form-control" id="txtSubject" name="txtSubject">
                      <option>Please select subject</option>
                      <?php 
                      $result1 = mysqli_query($conn,"select * from tbl_subjects");
                      while($row1=mysqli_fetch_assoc($result1))
                      {
                      ?>
                        <option <?php if($row["subject_id"] == $row1["subject_id"])  { ?> selected <?php } ?> value="<?php echo $row1["subject_id"]; ?>"><?php echo $row1["subject_name"]; ?></option>
                      <?php } ?>
                    </select>
                    </div>
                    </div>
                  </div>
                
                <div class="mb-3">
                  <label for="txtDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="txtDescription" name="txtDescription" rows="3"><?php echo $row["description"] ?></textarea>
                </div>

                <div class="row">
                  <div class="col-12">
                  <div class="mb-3">
                    <label for="txtZipFile" class="form-label">Zipfile</label>
                    <input type="file" class="form-control" id="txtZipFile" name="txtZipFile">
                    <img src="uploads/material/<?php echo $row["zipfile"]; ?>" width="100px" height="100px">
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
