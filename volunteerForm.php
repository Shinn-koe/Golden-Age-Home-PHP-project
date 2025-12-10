<?php
include('includes/config.php');

error_reporting(E_ALL); // Enable all error reporting
ini_set('display_errors', 1); // Display errors

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $street = $_POST['street'];
    $zipCode = $_POST['zipCode'];
    $school = $_POST['school'];
    $department = $_POST['department'];
    $interest = implode(", ", $_POST['interest']); // Convert selected interests to a comma-separated string
    $available_day = implode(", ", $_POST['available_day']); // Convert selected days to a comma-separated string
    $schedule = $_POST['schedule'];
    $reason = $_POST['reason'];
    $experience = $_POST['experience'];

    
    // Prepare the SQL statement
    $stmt = $con->prepare("INSERT INTO tblvolregister (Name, DOB, Gender, Email, Phone, Address, ZipCode, School, Department, Interest, Available, Schedule, Reason, Experience) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Check if prepare() was successful
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($con->error));
    }

    // Bind parameters
    $stmt->bind_param("ssssssssssssss",$name, $dob, $gender, $email, $phone, $street, $zipCode, $school, $department, $interest, $available_day, $schedule, $reason, $experience);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>window.location.href ='thankVolunteer.php'</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again');</script>";
        echo "Error: " . htmlspecialchars($stmt->error); // Show the SQL error
    }
    
    // Close statement
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Home</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap Icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css" />
        <!-- SimpleLightbox plugin CSS-->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/volunteerForm.css" rel="stylesheet" />   
    </head>
    <body id="page-top">

        <button onclick="topFunction()" id="myBtn" title="Go to top">Top</button>

        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="ksk.php">Home</a>
                <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto my-2 my-lg-0">
                        <li class="nav-item"><a class="nav-link" href="ksk.php#about">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="ksk.php#rule">Rule</a></li>
                        <li class="nav-item"><a class="nav-link" href="ksk.php#eligibility">Eligibility</a></li>
                        <li class="nav-item"><a class="nav-link" href="ksk.php#services">Services</a></li>
                        <li class="nav-item"><a class="nav-link" href="ksk.php#gallery">Gallery</a></li>
                       
                        <!-- Register Dropdown Menu -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#register" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Register
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="realregistration.php">Senior Citizen</a></li>
                                <li><a class="dropdown-item" href="volunteerForm.php">Volunteer</a></li>
                            </ul>
                        </li>
                        <!-- Donate Dropdown Menu -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#register" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Donate
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="main_test.php">All</a></li>
                                <li><a class="dropdown-item" href="donate_amount.php">Cash Donation</a></li>
                                <li><a class="dropdown-item" href="donate_meal.php">Meal Donation</a></li>
                                <li><a class="dropdown-item" href="donate_supplies.php">Supplies Donation</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="login.php">Admin</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="volunteerWhole" style="font-size: 20px; margin-top: 90px;">
            <div class="header">
                <h2 class="volunteer-h2">Volunteer Registeration Form</h2>
                <img src="images/Elderly_care.jpg" alt="Holding Hands" class="header-image">
            </div>

            <!-- Title -->
            <div class="intro">
                <h3>Join Us in Making a Difference!</h3>
                <p class="paragraph-intro">Thank you for your interest in volunteering at our old age home. Your time and compassion can bring joy, comfort, and support to our elderly residents, many of whom are in need of companionship and assistance. By volunteering, you'll be contributing to a meaningful cause, helping to enhance the quality of life for our elders, and building connections that make a lasting impact.</p>
                <p class="paragraph-intro">Please fill out the form below to get started on this rewarding journey. We appreciate your willingness to share your time and kindness with those who need it most.</p>
            </div>

            <hr class="dashed">
            

            <!-- Volunteer Form -->
            <form class="volunteer-form" method="POST">
                <h3>Personal Information</h3>
                
                <label class="form-title">Name<span style="color:red">*</span></label>
                <div class="name">
                    <input type="text" id="name" name="name" placeholder="Name" onkeydown="return /[a-zA-Z ]/i.test(event.key)" required>
                </div>
                
                <label class="form-title">Date of Birth<span style="color:red">*</span></label>
                <div class="birth-date">  
                    <input type="date" id="dob" name="dob" placeholder="Enter birth date" required>
                </div>

                <label class="form-title">Gender</label>
                <div class="gender-divide">
                    <label class="gender"><input type="radio" id="male" name="gender" value="Male" required> Male</label>
                    <label class="gender"><input type="radio" id="female" name="gender" value="Female"> Female</label>
                    <label class="gender"><input type="radio" id="other" name="gender" value="Other"> Other</label>
                </div>
                
                <label class="form-title">Email<span style="color:red">*</span></label>
                <div class="email">  
                    <input type="email" name="email" placeholder="example@example.com" required>
                </div>

                <label class="form-title">Phone Number<span style="color:red">*</span></label>
                <div class="phone">
                    <input type="tel" name="phone" pattern="[0-9]+" maxlength="11" minlength="7" required>
                </div>

                <label class="form-title">Address<span style="color:red">*</span></label>
                <div class="street">  
                    <input type="text" name="street" placeholder="Address" required>
                </div>

                <label class="form-title">Postal/Zip Code</label>
                <div class="postal">
                    <input type="text" name="zipCode" pattern="[0-9]{5}" placeholder="NNNNN">
                </div>

                <hr class="dashed">

                <h3>Educational Background</h3>
                <div class="educational">
                    <input type="text"  name="school" placeholder="College/School">
                    <input type="text" name="department" placeholder="Department/Field">
                </div>

                <hr class="dashed">

                <h3>Skills and Interests</h3>
                <label class="form-title">Specific Interests in Volunteering</label>
                <div class="skills">
                    <select name="interest[]" size="3" multiple="multiple">
                        <option value="Reading books">Reading books</option>
                        <option value="Exercise programs">Exercise programs</option>
                        <option value="Tidying rooms/Laundry">Tidying rooms/Laundry</option>
                        <option value="Gardening">Gardening</option>
                        <option value="Meal preparation">Meal preparation</option>
                    </select>
                </div>

                <hr class="dashed">

                <h3>Availability</h3>
                <label class="form-title">Select your available days</label>
                <div class="adding-day-schedule">
                    <div class="days-container">
                        <label class="day"><input type="checkbox" id="monday" name="available_day[]" value="Monday">Monday</label>
                        <label class="day"><input type="checkbox" id="tuesday" name="available_day[]" value="Tuesday">Tuesday</label>
                        <label class="day"><input type="checkbox" id="wednesday" name="available_day[]" value="Wednesday">Wednesday</label>
                        <label class="day"><input type="checkbox" id="thursday" name="available_day[]" value="Thursday">Thursday</label>
                        <label class="day"><input type="checkbox" id="friday" name="available_day[]" value="Friday">Friday</label>
                        <label class="day"><input type="checkbox" id="saturday" name="available_day[]" value="Saturday">Saturday</label>
                        <label class="day"><input type="checkbox" id="sunday" name="available_day[]" value="Sunday">Sunday</label>
                    </div>
                    <div class="note-additional">
                        <label>Additional notes about your schedule</label>
                        <textarea rows="3" cols="35" name="schedule"></textarea>
                    </div>
                </div>

                <hr class="dashed">

                <div class="form-title">
                    <label>Why do you want to volunteer?</label>
                    <textarea rows="3" cols="50" name="reason"></textarea>
                </div>

                <div class="form-title">
                    <label>Do you have any volunteering experience? If yes, please describe.</label>
                    <textarea rows="3" cols="50" name="experience"></textarea>
                </div>

                <br><hr class="solid"><br>

                <div class="volunteerSubmit">
                    <button class="button button101" name="submit" type="submit">VOLUNTEER!</button>
                </div>

            </form>
        </div>


        <!-- Footer -->
        <footer style="background-color:rgba(16, 15, 15, 0.726); color: white; padding: 20px 0;font-family: Times New Roman; font-size: 20px;">
            <div class="container" style="max-width: 1100px; margin: 0 auto;">
                <div class="row" style="display: flex; justify-content: space-between;">
                    <!-- Address Section -->
                    <div class="col-md-4">
                        <h5>Contact Us</h5>
                        <p><i class="fa-solid fa-location-dot"></i> 1234 Main Street, Anytown, Myanmar</p>
                        <p><i class="fa-solid fa-phone"></i> Phone: +95 987654321</p>
                        <p><i class="fa-regular fa-envelope"></i> Email: goldenagehome@gmail.com</p>
                    </div>

                    <!-- Social Media Icons -->
                    <div class="col-md-4">
                        <h5>Follow Us</h5>
                        <a href="https://facebook.com" target="_blank" style="color: white; text-decoration: none; margin-right: 10px;font-size: 40px;">
                            <i class="fa-brands fa-square-facebook"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" style="color: white; text-decoration: none; margin-right: 10px;font-size: 40px;">
                            <i class="fa-brands fa-square-instagram"></i>
                        </a>
                        <a href="https://twitter.com" target="_blank" style="color: white; text-decoration: none;font-size: 40px;">
                            <i class="fa-brands fa-square-twitter"></i>
                        </a>
                    </div>
                    <div class="small text-center" style="color: white;">Copyright &copy; 2023 - Golden Age Home</div>
                </div>
            </div>
        </footer>
        
        <!-- Include Font Awesome for icons -->
        <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- SimpleLightbox plugin JS-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- SB Forms JS-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>

        <script>
            let mybutton = document.getElementById("myBtn");
            window.onscroll = function() {scrollFunction()};

            function scrollFunction() {
                if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                    mybutton.style.display = "block";
                } else {
                    mybutton.style.display = "none";
                }
            }

            function topFunction() {
                document.body.scrollTop = 0;
                document.documentElement.scrollTop = 0;
            }
        </script>
    </body>
</html>
