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
                    <h1>Subject Info</h1>
                    <div class="col-12">
                            <a href="add_subjects.php" class="btn btn-primary">Add Subject</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Simple Post -->
            <!--delete operation-->
            <section class="simple-post">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-md-12">
                  <?php
                     if(isset($_GET["id"]))
                     {
                      $id = $_GET["id"];
                      //image deleting
                    
                      //image deleting


                      $result = mysqli_query($conn,"delete from tbl_subjects where subject_id='$id'") or die(mysqli_error($conn));
                      if($result)
                        { 

                          echo '<div class="alert alert-success" role="alert">Subject Details deleted Successfully!<div>';
                          echo "<script>window.location='subjects.php';</script>";
                        }
                        else
                        {
                          echo '<div class="alert alert-danger" role="alert">Error</div>';
                        }
                     }
                  ?>
                    <table class="table">
                    <thead>
                      <tr>
                      <th scope="col">Subject_id</th>
                      <th scope="col">Subject_name</th>
                      <th scope="col">Degree</th>
                      <th scope="col">Semester</th>
                      <th scope="col">Subject_Description</th>
                      <th scope="col">Teacher</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $result = mysqli_query($conn,"select*from tbl_subjects") or die(mysqli_error($conn));
                        while($row=mysqli_fetch_assoc($result))
                          { ?>
                            <tr>
                              <td><?php echo $row["subject_id"];?></td>
                              <td><?php echo $row["subject_name"];?></td>
                              <td><?php echo $row["degree"];?></td>
                              <td><?php echo $row["sem"];?></td>
                              <td><?php echo $row["subject_description"];?></td>
                              <td><?php echo $row["teacher"];?></td> 
                              
                              <td>
                                <a href="edit_subjects.php?id=<?php echo $row["subject_id"];?>" class="btn btn-primary btn-sm">Edit</a>
                              </td>
                              
                              <td>
                                <a href="?id=<?php echo $row["subject_id"];?>" class="btn btn-danger">Delete</a>
                              </td>
                            </tr>
                          <?php
                          }
                          ?>
                    </tbody>
                  </table>
                  </div>
                </div>
                
               
                
              </div>
            </section>
           
                  
            

            <!-- Contact Form -->
            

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
</html>
