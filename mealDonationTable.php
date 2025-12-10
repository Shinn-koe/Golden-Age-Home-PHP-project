<?php session_start();
error_reporting(0);
include_once('includes/config.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
  
  <title>Old Age Home Management System|| Manage Volunteer Details</title>
  <!-- base:css -->
  <link rel="stylesheet" href="vendors/typicons/typicons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  
</head>
<body>
  
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <?php include_once('includes/header.php');?>
    <!-- partial -->
    <nav class="navbar-breadcrumb col-xl-12 col-12 d-flex flex-row p-0" style="background-color:#63bed0;">
            <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
            <ul class="navbar-nav mr-lg-2">
                    <li class="nav-item ml-0">
                        <h4 class="mb-0">Fund</h4>
                    </li>
                    <li class="nav-item">
                        <div class="d-flex align-items-baseline">
                            <p class="mb-0">Home</p>
                            <i class="typcn typcn-chevron-right"></i>
                            <p class="mb-0">Meal Donation</p>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    <div class="container-fluid page-body-wrapper">
  
      <!-- partial:partials/_sidebar.html -->
     <?php include_once('includes/sidebar.php');?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <h4 class="card-title" style="padding-left: 20px; padding-top: 20px;">Meal Donation Table</h4>
                <div class="table-responsive pt-3">
                  
                  <table class="table table-striped project-orders-table">
                    <thead>
                      <tr>
                        <th class="ml-5">#</th>
                        <th>Date</th>
                        <th>Meal_Type</th>
                        <th>Donor's Name</th>
                        <th>Donor's Email</th>
                        <th>Donor's Address</th>
                        <th>Donor's Phone</th>
                        <th>Donation_Time</th>
                      </tr>
                    </thead>
                    <tbody>
                        <?php
                            $query=mysqli_query($con,"select * from donation_form");
                            while($row=mysqli_fetch_array($query))
                            {
                        ?>
                      <tr>
                        <td><?php echo htmlentities($row['id']);?> </td>
                        <td><?php echo htmlentities($row['day'].'/'.$row['month'].'/'.$row['year']);?> </td>
                        <td><?php echo htmlentities($row['meal_type']);?> </td>
                        <td><?php echo htmlentities($row['name']);?> </td>
                        <td><?php echo htmlentities($row['email']);?> </td>
                        <td><?php echo htmlentities($row['address']);?> </td>
                        <td><?php echo htmlentities($row['phone']);?> </td>
                        <td><?php echo htmlentities($row['donation_time']);?> </td>

                      </tr>
                      <?php } ?>
                    </tbody>
                  </table>


                </div>
                
              </div>
            </div>
          </div>

        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <?php include_once('includes/footer.php');?>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- base:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <script src="vendors/chart.js/Chart.min.js"></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="js/dashboard.js"></script>
  <!-- End custom js for this page-->
</body>

</html>
