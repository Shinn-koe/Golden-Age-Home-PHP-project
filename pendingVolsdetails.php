<?php session_start();
error_reporting(0);
include('includes/config.php');

if(isset($_POST['submit'])){
    echo "<script>window.location.href='pendingVolunteer.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  
  <title>Old Age Home Management System || Update Volunteer</title>
  <!-- base:css -->
  <link rel="stylesheet" href="vendors/typicons/typicons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <link rel="stylesheet" href="vendors/select2/select2.min.css">
  <link rel="stylesheet" href="vendors/select2-bootstrap-theme/select2-bootstrap.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  
  <script src="http://js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
  <script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>
  <style>
    p.box {
        border-style: solid;
        border-width: 1.5px;
        padding: 10px;
    }
  </style>
</head>

<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->

    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
          <a class="navbar-brand brand-logo" href="index.html"><img src="images/logo.svg" alt="logo"/></a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="images/logo-mini.svg" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>
      </div>
      <?php include_once('includes/header.php');?>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
     
    <?php include_once('includes/sidebar.php');?>
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
  
      <!-- partial -->
      <div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Pending Volunteer Details</h4>
                  <p class="card-description">
                    Pending Volunteer Details of Golden Age Home!!!
                  </p>
                  <form class="forms-sample" method="post">
                    <?php
                    $id=intval($_GET['id']);
                         $query=mysqli_query($con,"select * from tblvolregister where tblvolregister.ID='$id'");

while($row=mysqli_fetch_array($query))
{
?>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <p class="box"><?php echo htmlentities($row['Name']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="dob">Date of Birth</label>
                        <p class="box"><?php echo htmlentities($row['DOB']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <p class="box"><?php echo htmlentities($row['Gender']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="email">E-MAIL</label>
                        <p class="box"><?php echo htmlentities($row['Email']);?></p>
                    </div>               
                    <div class="form-group">
                        <label for="phone">Phone No.</label>
                        <p class="box"><?php echo htmlentities($row['Phone']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="address">Street</label>
                        <p class="box"><?php echo htmlentities($row['Street']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="address">City</label>
                        <p class="box"><?php echo htmlentities($row['City']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="address">State/Province</label>
                        <p class="box"><?php echo htmlentities($row['State']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="ZipCode">ZipCode</label>
                        <p class="box"><?php echo htmlentities($row['ZipCode']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="educational">Educational Level</label>
                        <p class="box"><?php echo htmlentities($row['Educational']);?></p>
                    </div>
                    <div class="form-group">
                        <label for=interest>Specific Interests</label>
                        <p class="box"><?php echo htmlentities($row['Interest']);?></p>
                    </div>
                    <div class="form-group">
                        <label for=available_day>Available Days</label>
                        <p class="box"><?php echo htmlentities($row['Available']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="reason">Reason</label>
                        <p class="box"><?php echo htmlentities($row['Reason']);?></p>
                    </div>
                    <div class="form-group">
                        <label for="experience">Experience</label>
                        <p class="box"><?php echo htmlentities($row['Experience']);?></p>
                    </div>
                    <button type="submit" class="btn btn-primary mr-2" name="submit">Exit</button>
                    <?php } ?>
                    
                  </form>
                </div>
              </div>
            </div>
     
          </div>
        </div>
        <!-- content-wrapper ends -->
       <?php include_once('includes/footer.php');?>
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- base:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
  <!-- plugin js for this page -->
  <script src="vendors/typeahead.js/typeahead.bundle.min.js"></script>
  <script src="vendors/select2/select2.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- Custom js for this page-->
  <script src="js/file-upload.js"></script>
  <script src="js/typeahead.js"></script>
  <script src="js/select2.js"></script>
  <!-- End custom js for this page-->
</body>

</html>