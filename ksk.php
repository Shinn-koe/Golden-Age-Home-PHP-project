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
        <link href="css/styles.css" rel="stylesheet" />
        <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }
        .header {
            background-color: #34495e;
            color: white;
            padding: 50px 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .header h1 {
            margin: 0;
            font-size: 2.8em;
            letter-spacing: 2px;
        }
        .header p {
            font-size: 1.3em;
            margin-top: 15px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        .main {
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .services {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .service {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }
        .service:hover {
            transform: translateY(-8px);
        }
        .service h2 {
            color: #34495e;
            font-size: 2em;
            margin-bottom: 20px;
        }
        .service p {
            font-size: 1.15em;
            line-height: 1.8;
            color: #555;
        }
        .contact-form {
            background-color: #ecf0f1;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
            grid-column: span 2;
        }
        .contact-form h2 {
            font-size: 2em;
            margin-bottom: 25px;
            color: #34495e;
        }
        .contact-form label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #333;
        }
        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 18px;
            margin-bottom: 20px;
            border: 1px solid #bdc3c7;
            border-radius: 8px;
            font-size: 1.05em;
        }
        .contact-form button {
            background-color: #2980b9;
            color: white;
            padding: 15px 35px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.2em;
            transition: background-color 0.3s ease;
        }
        .contact-form button:hover {
            background-color: #1c638d;
        }
    </style>
    
    </head>
    <body id="page-top">
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="#page-top">Home</a>
                <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto my-2 my-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="#rule">Rule</a></li>
                        <li class="nav-item"><a class="nav-link" href="#eligibility">Eligibility</a></li>
                        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                         <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                       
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
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
        <!-- Masthead-->
        <header class="masthead">
            <div class="container px-4 px-lg-5 h-100">
                <div class="row gx-4 gx-lg-5 h-100 align-items-center justify-content-center text-center">
                    <div class="col-lg-8 align-self-end">
                        <h1 class="text-white font-weight-bold">Golden Age Home</h1>
                        <hr class="divider" />
                    </div>
                    <div class="col-lg-8 align-self-baseline">
                        <p class="text-white-75 mb-5">What can we do to help?</p>
                        <a class="btn btn-primary btn-xl" href="#about">Find Out More</a>
                    </div>
                </div>
            </div>
        </header>
        <!-- About-->
        <section class="page-section bg-primary" id="about">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-8">
                        <div class="text-center">
                           <h2 class="text-white mt-0">About us</h2>
                        </div>
                        <hr class="divider divider-light" />
                        <p class="text-white-75 mb-4">We care of our elders.That is why we are here to help you and your loved ones facing difficulty in going about their daily routines. The elderly of the house need constant attention and care post-surgery or during the recuperating period. You cannot stay by their side every day, and there is nowhere else they would rather be than in the comforts of their home.</p>
                        
                    </div>
                </div>
            </div>
        </section>
        <!--Rule-->
        <section class="page-section" id="rule">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-8 ">
                      <h2 class="text-center mt-0">Rule</h2>
                       <hr class="divider" />
                        <div>
                            <ul>
                                <li class="text-muted mb-1">Firearms and weapons are not allowed in premises.</li>
                                <li class="text-muted mb-1">Keeping pets are not allowed in premises. </li>
                                <li class="text-muted mb-1">Non Vegetarian Food is Prohibited.</li>
                                <li class="text-muted mb-1">All residents shall maintain discipline and ensure that other residents are not disturbed by their any act.</li>
                                <li class="text-muted mb-1">our minimum lock in period is six month and after six month if discharge require than minimum two month notice require for refund of security.</li> 
                            </ul>
                            <h5 style="color:#63bed0">Rules for visitor</h5>
                            <ul>
                                <li class="text-muted mb-1">Visiting hours for the guest will be from 10am to 6pm , Only identified guests are allowed inside the home..</li>
                                <li class="text-muted mb-1">Guests are not allowed to stay overnight in their residentâ€™s without the permission from the management.</li>
                            </ul>
                            <h5 style="color:#63bed0">In case of Emergency / Mishappening</h5>
                            <ul>
                            <li class="text-muted mb-1">In case of any mishappening or any emergency situation with any resident, the management shall take steps to intimate the relatives/ next of kin immediately. We will also take the necessary steps as per the protocol to control the situation in safe and respected manner.</li>
                        </ul>
                        </div>
                    </div>
                </div>
            </div>
         </section>
         <!-- Eligibility-->
        <section class="page-section bg-primary" id="eligibility">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-8 ">
                        <div class="text-center">
                             <h2 class="text-white mt-0">Eligibility</h2>
                        </div>
                        <hr class="divider divider-light" />
                        <ul>
                            <li class="text-white-75 mb-1">Minimum Age Required is 50 years.</li>
                            <li class="text-white-75 mb-1">Person should not be suffering from any infectious disease.</li>
                            <li class="text-white-75 mb-1">The Person should be free from addiction of any kind.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
         <!-- Services-->
         <section class="page-section" id="services">
            <div class="container px-4 px-lg-5">
                <h2 class="text-center mt-0">Services</h2>
                <hr class="divider" />
                <div class="main">
    <div class="services">
        <div class="service">
            <h2 style="color:#5fb8c2;">Accommodation and Facilities</h2>
            <p>Our facility provides comfortable, safe, and well-maintained living spaces, featuring fully furnished rooms that offer privacy and a homely atmosphere. Residents can enjoy communal dining areas where they can socialize and share meals with others. Our recreational facilities include lounges, gardens, and activity rooms designed to create an engaging and vibrant environment, promoting both relaxation and social interaction among residents.</p>
        </div>

        <div class="service">
            <h2 style="color:#5fb8c2;">Medical and Healthcare Services</h2>
            <p>We provide comprehensive medical and healthcare services tailored to the needs of the elderly. Regular medical check-ups and access to healthcare professionals ensure that residents receive timely and appropriate care. Our facility is equipped to handle emergency medical situations, offering peace of mind to residents and their families. Additionally, we offer medication management, physical therapy, and mental health support to address the full spectrum of our residents' health needs.</p>
        </div>

        <div class="service">
            <h2 style="color:#5fb8c2;">Personal Care Services</h2>
            <p>Our personal care services are designed to assist residents with daily living activities, ensuring their comfort and dignity. This includes help with bathing, dressing, grooming, and mobility. Each resident receives a personalized care plan tailored to their unique needs and preferences, allowing them to maintain as much independence as possible while receiving the support they require.</p>
        </div>

        <div class="service">
            <h2 style="color:#5fb8c2;">Recreational Activities</h2>
            <p>We believe in the importance of keeping the mind and body active, which is why we offer a variety of recreational activities to our residents. These include yoga, meditation, arts and crafts, games, and social events. Our programs are designed to cater to different interests and abilities, providing opportunities for residents to engage in hobbies, learn new skills, and build lasting friendships.</p>
    </div>
    </div>
                
            </div>
        </section>
        <!-- Gallery-->
        <div id="gallery">
            <div class="container-fluid p-0">
                <div class="row g-0">
                    <div class="col-lg-4 col-sm-6">
                            <img class="img-fluid" src="assets/img/portfolio/thumbnails/11.jpg" alt="..." />
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        
                            <img class="img-fluid" src="assets/img/portfolio/thumbnails/22.jpg" alt="..." />
                            
                    </div>
                    <div class="col-lg-4 col-sm-6">
                   
                            <img class="img-fluid" src="assets/img/portfolio/thumbnails/33.jpg" alt="..." />
                            
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        
                            <img class="img-fluid" src="assets/img/portfolio/thumbnails/44.jpg" alt="..." />
                            
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        
                            <img class="img-fluid" src="assets/img/portfolio/thumbnails/55.jpg" alt="..." />
                            
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        
                            <img class="img-fluid" src="assets/img/portfolio/thumbnails/66.jpg" alt="..." />
                            
                </div>
            </div>
        </div>
        
    
    

    <!-- Footer Code -->
    <footer style="background-color:rgba(16, 15, 15, 0.726); color: white; padding: 20px 0;font-family:Times New Roman;">
        <div class="container" style="max-width: 1100px; margin: 0 auto;">
            <div class="row" style="display: flex; justify-content: space-between;">
                <!-- Address Section -->
                <div class="col-md-4">
                    <h5>Contact Us</h5></i>
                    <p><i class="fa-solid fa-location-dot"></i>   1234 Main Street, Anytown,Myanmar</p>
                    <p><i class="fa-solid fa-phone"></i>   Phone: +95 987654321</p>
                    <p><i class="fa-regular fa-envelope"></i>   Email: goldenyear@gmail.com</p>
                </div>

                <!-- Social Media Icons -->
                <div class="col-md-4">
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
                <div class="small text-center" style="color: white;">Copyright &copy; 2024 -Golden Age Home</div>

                
            </div>
        </div>
    </footer>
</body>
</html>

        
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
