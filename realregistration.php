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
        <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css" />
        <!-- SimpleLightbox plugin CSS-->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/volunteerForm.css" rel="stylesheet" /> 
        <style>
            .welcomesection{
                height: 900px;
            }
            body {
                background-color: lightblue;
            }
        </style>
    </head>
    <body id="page-top">
    
        <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="ksk.php#page-top">Home</a>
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
                            <li><a class="dropdown-item" href="donate_supplies.php">Supply Donation</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Admin</a></li>
                    </ul>
                </div>
            
            </div>
        </nav>

    <section class="welcomeSection" style="margin-left:120px;">
        <!-- Content of the home section -->
        <h3 style="color:black;margin-left: 450px;margin-top: 110px;font-size: 30px;">Welcome to Registration Page!</h3>
        <h6 style="color: black;margin-left: 280px;margin-right: 80px;font-size: 20px;">Thank you for choosing us for your care and support.
        To begin the registration process, 
        </h6>
        <h6 style="color: black;margin-left: 400px;margin-right: 150px;font-size: 20px">
        please provide the following information so we can best accommodate </h6>
        <h6 style="color: black;margin-left: 550px;margin-right: 150px;font-size: 20px">your needs and preferences.</h6>
    </section>

    
    <section id="about">
        <!-- Content of the about section -->
        <?php include_once('registration.php'); ?>
    </section>

     

    
    
    <script>
        window.addEventListener('scroll', function() {
            var header = document.getElementById('main-header');
            
            // Toggle the 'scrolled' class based on the scroll position
            if (window.scrollY > 0) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        document.getElementById('showContentLink').addEventListener('click', function(e) {
            e.preventDefault(); // Prevent the default action of the link
            var content = document.getElementById('content');
            if (content.style.display === 'none' || content.style.display === '') {
                content.style.display = 'block'; // Show the content
            } else {
                content.style.display = 'none'; // Hide the content
            }
        });

        
        
    </script>

<footer style="background-color:rgba(16, 15, 15, 0.726); color: white; padding: 20px 0;font-family:Times New Roman;margin-top: 50px;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <div class="row" style="display: flex; justify-content: space-between;">
                <!-- Address Section -->
                <div class="col-md-4">
                    <h5>Contact Us</h5></i>
                    <p><i class="fa-solid fa-location-dot"></i>1234 Main Street, Anytown,Myanmar</p>
                    <p><i class="fa-solid fa-phone"></i>   Phone: +95 987654321</p>
                    <p><i class="fa-regular fa-envelope"></i>   Email: goldenyear@gmail.com</p>
                </div>

                <!-- Social Media Icons -->
                <div class="col-md-4" style="padding-left: 100px;">
                    <h5>Follow Us</h5>
                    <a href="https://facebook.com" target="_blank" style="color: white; text-decoration: none; margin-right: 10px;font-size: 40px;">
                        <i class="fa-brands fa-square-facebook"></i>
                    </a>
                    <a href="https://instagram.com" target="_blank" style="color: white; text-decoration: none; margin-right: 10px;font-size: 40px">
                        <i class="fa-brands fa-square-instagram"></i>
                    </a>
                    <a href="https://twitter.com" target="_blank" style="color: white; text-decoration: none;font-size: 40px">
                        <i class="fa-brands fa-square-twitter"></i>
                    </a>
                
                </div>
                <div class="small text-center" style="color: white;">Copyright &copy; 2023 -Golden Year</div>

                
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
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
</body>
</html>
