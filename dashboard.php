
<?php session_start();
// Database Connection
include('includes/config.php');
//Validating Session
if(strlen($_SESSION['aid'])==0)
  { 
header('location:index.php');
}
else{ ?>
<!DOCTYPE html>
<html lang="en">

<head>
  
  <title>Old Age Home Management System|| Dashboard</title>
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
    <nav class="navbar-breadcrumb col-xl-12 col-12 d-flex flex-row p-0"style="background-color:#63bed0;">
&nbsp;
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end" align="right">
        <ul class="navbar-nav mr-lg-2"> 
          <li class="nav-item ml-0">
            <h4 class="mb-0">Dashboard</h4>
          </li>
          <li class="nav-item">
            <div class="d-flex align-items-baseline">
              <p class="mb-0">Home</p>
              <i class="typcn typcn-chevron-right"></i>
              <p class="mb-0">Main Dahboard</p>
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
            
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                       <?php $query2=mysqli_query($con,"select ID from tblregistration");
$totsccount=mysqli_num_rows($query2);
?>
                      <h5 class="mb-0" style="color: blue;">Senior Citizen</h5>
                      <h1 class="mb-0"><?php echo $totsccount;?></h1>
                    </div>
                    <i class="typcn typcn-user icon-xl text-secondary"></i>
                  </div>
                  <a href="manage-scdetails.php" class="small-box-footer">More info <i class="fas fa-users-circle-right"></i></a>
                </div>
              </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                       <?php $query3=mysqli_query($con,"select ID from registrationform");
$totunreadenq=mysqli_num_rows($query3);
?>
                      <h5 class="mb-0" style="color: blue;">Pending SC</h5>
                      <h1 class="mb-0"><?php echo $totunreadenq;?></h1>
                    </div>
                    <i class="typcn typcn-user icon-xl text-secondary"></i>
                  </div>
                  <a href="pendinguser.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
              </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <?php $query4=mysqli_query($con,"select ID from tblvolunteer");
$totreadenq=mysqli_num_rows($query4);
?>
                      <h5 class="mb-0" style="color: blue;">Volunteer</h5>
                      <h1 class="mb-0"><?php echo $totreadenq;?></h1>
                    </div>
<i class="typcn typcn-user icon-xl text-secondary"></i>
                  </div>
                   <a href="manage-volsdetails.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
              </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                       <?php $query3=mysqli_query($con,"select ID from tblvolregister");
$totunreadenq=mysqli_num_rows($query3);
?>
                      <h5 class="mb-0" style="color: blue;">Pending Volunteer</h5>
                      <h1 class="mb-0"><?php echo $totunreadenq;?></h1>
                    </div>
                    <i class="typcn typcn-user icon-xl text-secondary"></i>
                  </div>
                  <a href="pendingVolunteer.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
              </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <?php $query1=mysqli_query($con,"select id from donation_table");
                        $NumOfcashdonation=mysqli_num_rows($query1);
                      ?>
                      <h5 class="mb-0" style="color: blue;">Cash Donation</h5>
                      <h1 class="mb-0"><?php echo $NumOfcashdonation;?></h1>
                    </div>
                    <i class="typcn typcn-shopping-bag icon-xl text-secondary"></i>
                  </div>
                  <a href="cashDonationTable.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
              </div>
            </div>

            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <?php $query1=mysqli_query($con,"select id from donation_form");
                        $NumOfmealdonation=mysqli_num_rows($query1);
                      ?>
                      <h5 class="mb-0" style="color: blue;">Meal Donation</h5>
                      <h1 class="mb-0"><?php echo $NumOfmealdonation;?></h1>
                    </div>
                    <i class="typcn typcn-shopping-bag icon-xl text-secondary"></i>
                  </div>
                  <a href="mealDonationTable.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
              </div>
            </div>

            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <?php $query1=mysqli_query($con,"select id from consumables");
                        $NumOfsupplydonation=mysqli_num_rows($query1);
                      ?>
                      <h5 class="mb-0" style="color: blue;">Supplies Donation</h5>
                      <h1 class="mb-0"><?php echo $NumOfsupplydonation;?></h1>
                    </div>
                    <i class="typcn typcn-shopping-bag icon-xl text-secondary"></i>
                  </div>
                  <a href="suppliesDonationTable.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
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
<?php } ?>