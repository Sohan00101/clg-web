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
                    <h1>Teacher Info</h1>
                    <div class="col-12">
                        <a href="teacher.php" class="btn btn-primary">View</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            

            <div class="row">
              <div class="col-md-12">

              <?php 
              $id=$_GET["id"];
                $data = mysqli_query($conn,"select*from tbl_teachers where teacher_id='$id'") or die(mysqli_error($conn));
              $row=mysqli_fetch_assoc($data);
              ?>
                <table>
                    <tr>
                        <th>Teacher Name</th>
                        <td><?php echo $row["teacher_name"] ?></td>
                    </tr>
                    <tr>
                        <th>Qualification</th>
                        <td><?php echo $row["qualification"] ?></td>
                    </tr>
                    <tr>
                        <th>About</th>
                        <td><?php echo $row["about"] ?></td>
                    </tr>
                    <tr>
                        <th>username</th>
                        <td><?php echo $row["username"] ?></td>
                    </tr>
                    <tr>
                        <th>password</th>
                        <td><?php echo $row["password"] ?></td>
                    </tr>
                    <tr>
                        <th>Photo</th>
                        <td>
                            <img src="uploads/teacher/<?php echo $row["photo"]; ?>" width="100px" height="100px">
                        </td>
                    </tr>

                </table>

                  
            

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
