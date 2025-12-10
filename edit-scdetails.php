<?php session_start();
error_reporting(0);
include_once('includes/config.php');

if (strlen($_SESSION['aid']==0)) {
  header('location:logout.php');
  } else{
if(isset($_POST['submit']))
{
  $lastName = $_POST['lastName'];
  $dob = $_POST['dob'];
  $gender = $_POST['gender'];
  $address = $_POST['address'];
  $contactNumber = $_POST['contactNumber'];
  $email = $_POST['email'];
  $familyhistory=$_POST['familyhistory'];

$id=intval($_GET['id']);

$sql=mysqli_query($con,"update tblregistration set LastName='$lastName',DOB='$dob', Gender='$gender',Address='$address',Phone='$contactNumber',FamilyHistory='$familyhistory' where ID='$id'");
echo "<script>alert('Senior citizen detail has been updated successfully');</script>";
echo "<script>window.location.href='manage-scdetails.php'</script>";

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  
  <title>Old Age Home Management System || Update Services</title>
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
                  <h4 class="card-title">Update Senior Citizen Details</h4>
                  <p class="card-description">
                    Update Senior Citizen Details of old age home!!!
                  </p>
                  <form class="forms-sample" method="post">
                    <?php
                    $id=intval($_GET['id']);
                         $query=mysqli_query($con,"select * from tblregistration where tblregistration.ID='$id'");

while($row=mysqli_fetch_array($query))
{
?>
                    <div class="form-group">
                       <label for="exampleInputUsername1">Name</label>
                       <input id="lastName" name="lastName" type="text" class="form-control" required value="<?php echo htmlentities($row['LastName']);?>">
                       </div>
                  <div class="form-group">
                      <label for="exampleInputEmail1">Date of Birth</label>
                     <input id="dob" name="dob" type="date" class="form-control" required value="<?php echo htmlentities($row['DOB']);?>">
                  </div>
                  <div class="form-group">
                      <label for="gender">Gender</label>
                      <select name="gender" class="form-control" style="border: 1px solid black;" required>
                          <option value="Male" <?php if($row['Gender'] == 'Male') echo 'selected'; ?>>Male</option>
                          <option value="Female" <?php if($row['Gender'] == 'Female') echo 'selected'; ?>>Female</option>
                          <option value="Other" <?php if($row['Gender'] == 'Other') echo 'selected'; ?>>Other</option>
                      </select>
                  </div>
                  <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="5"><?php echo htmlentities($row['Address']);?></textarea>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputEmail1">Contact Number</label>
                    <input id="contactNumber" name="contactNumber" type="text" pattern="[0-9]+" maxlength="10" class="form-control" required="true" value="<?php echo htmlentities($row['Phone']);?>">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">E-MAIL</label>
                    <input id="email" name="email" type="email" class="form-control"  value="<?php echo htmlentities($row['Email']);?>">
                    </div>
                  
                  
                    
                    
                    <div class="form-group">
                      <label for="exampleInputEmail1">Name and Contact details of family members</label>
                     <input id="allergies" name="allergies"  type="text" class="form-control" value="<?php echo htmlentities($row['FamilyHistory']);?>">
                    </div>
                   
                    <button type="submit" class="btn btn-primary mr-2" name="submit">Submit</button>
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
<?php } ?>