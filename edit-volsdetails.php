<?php session_start();
error_reporting(0);
include_once('includes/config.php');

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $zipCode = $_POST['zipCode'];
    $school = $_POST['school'];
    $department = $_POST['department'];
    $interest = implode(", ", $_POST['interest']); // Convert selected interests to a comma-separated string
    $available = implode(", ", $_POST['available']); // Convert selected days to a comma-separated string
    $schedule = $_POST['schedule'];
    $reason = $_POST['reason'];
    $experience = $_POST['experience'];

    $id=intval($_GET['id']);

    $sql=mysqli_query($con,"update tblvolunteer set Name='$name',DOB='$dob',Gender='$gender',Email='$email',Phone='$phone', Address='$address', ZipCode='$zipCode', School='$school', Department='$department', Interest='$interest', Available='$available', Schedule='$schedule', Reason='$reason', Experience='$experience' where ID='$id'");
    echo "<script>alert('Volunteer detail has been updated successfully');</script>";
    echo "<script>window.location.href='manage-volsdetails.php'</script>";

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
                         $query=mysqli_query($con,"select * from tblvolunteer where tblvolunteer.ID='$id'");

while($row=mysqli_fetch_array($query))
{
?>
                    <div class="form-group">
                        <label for="Name">Name</label>
                        <input id="name" name="name" type="text" class="form-control" onkeydown="return /[a-zA-Z ]/i.test(event.key)" required value="<?php echo htmlentities($row['Name']);?>">
                    </div>
                    <div class="form-group">
                        <label for="dob">Date of Birth</label>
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
                        <label for="email">E-MAIL</label>
                        <input id="email" name="email" type="email" class="form-control" required value="<?php echo htmlentities($row['Email']);?>">
                    </div>               
                    <div class="form-group">
                        <label for="phone">Phone No.</label>
                        <input id="phone" name="phone" pattern="[0-9]+" maxlength="11" minlength="7" type="tel" class="form-control" required value="<?php echo htmlentities($row['Phone']);?>">
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="5" required><?php echo htmlentities($row['Address']);?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="ZipCode">ZipCode</label>
                        <input id="zipCode" name="zipCode" type="text" class="form-control" pattern="[0-9]{5}" value="<?php echo htmlentities($row['ZipCode']);?>"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="school">School</label>
                        <input id="school" name="school" class="form-control"><?php echo htmlentities($row['School']);?></input>
                    </div>
                    <div class="form-group">
                        <label for="department">Department</label>
                        <input id="department" name="department" class="form-control"><?php echo htmlentities($row['Department']);?></input>
                    </div>
                    <div class="form-group">
                        <label for=interest>Specific Interests</label>
                        <select name="interest[]" class="form-control" size="3" multiple="multiple" style="border: 1px solid black;" required>
                            <option value="Reading books" <?php if(in_array('Reading books', explode(', ', $row['Interest']))) echo 'selected'; ?>>Reading books</option>
                            <option value="Exercise programs" <?php if(in_array('Exercise programs', explode(', ', $row['Interest']))) echo 'selected'; ?>>Exercise programs</option>
                            <option value="Tidying rooms/Laundry" <?php if(in_array('Tidying rooms/Laundry', explode(', ', $row['Interest']))) echo 'selected'; ?>>Tidying rooms/Laundry</option>
                            <option value="Gardening" <?php if(in_array('Gardening', explode(', ', $row['Interest']))) echo 'selected'; ?>>Gardening</option>
                            <option value="Meal preparation" <?php if(in_array('Meal preparation', explode(', ', $row['Interest']))) echo 'selected'; ?>>Meal preparation</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for=available>Available Days</label>
                        <select name="available[]" class="form-control" size="3" multiple="multiple" style="border: 1px solid black;" required value="<?php echo htmlentities($row['Available']);?>">
                            <option value="Monday" <?php if(in_array('Monday', explode(', ', $row['Available']))) echo 'selected'; ?>>Monday</option>
                            <option value="Tuesday" <?php if(in_array('Tuesday', explode(', ', $row['Available']))) echo 'selected'; ?>>Tuesday</option>
                            <option value="Wednesday" <?php if(in_array('Wednesday', explode(', ', $row['Available']))) echo 'selected'; ?>>Wednesday</option>
                            <option value="Thursday" <?php if(in_array('Thursday', explode(', ', $row['Available']))) echo 'selected'; ?>>Thursday</option>
                            <option value="Friday" <?php if(in_array('Friday', explode(', ', $row['Available']))) echo 'selected'; ?>>Friday</option>
                            <option value="Saturday" <?php if(in_array('Saturday', explode(', ', $row['Available']))) echo 'selected'; ?>>Saturday</option>
                            <option value="Sunday" <?php if(in_array('Sunday', explode(', ', $row['Available']))) echo 'selected'; ?>>Sunday</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="reason">Reason</label>
                        <textarea id="reason" name="reason" class="form-control" rows="5"><?php echo htmlentities($row['Reason']);?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="experience">Experience</label>
                        <textarea id="experience" name="experience" class="form-control" rows="5"><?php echo htmlentities($row['Experience']);?></textarea>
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