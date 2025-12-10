<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'navigation.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golden Years</title>
     <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-image: url('donate_images/background1.jpg'); /* Path to your background image */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width:100vw;
            height: auto;
            color: #fff; /* White text for better contrast on background */
        }
        .logo-container {
            display: flex;
            align-items: center;
            padding: 20px;
        }
        .logo-container h1{
            font-size: 1.5rem;
            color:black;
            font-weight: 800;
        }

        .button-container {
            margin: 15px auto;
            max-width: 650px;
        }
                    .donation-button {
                background-color: rgba(0, 0, 0, 0.7); /* Semi-transparent black background */
                border: none;
                padding: 15px;
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                color: #fff;
                text-align: left;
                width: 100%;
                border-radius: 10px;
                transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
            }

            .donation-button:hover {
                color:black;
                background-color: rgba(255, 255, 255, 0.1); /* Slightly transparent white */
                transform: scale(1.05); /* Slightly increase size */
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5); /* Add a shadow */
            }



        .donation-button img {
            max-width: 100px;
            margin-right: 15px;
        }
        .donation-button h1 {
            font-size: 1.2rem;
        }
        .donation-button p {
            font-size: 14px;
        }
        .back-button {
            width:70px;
            height:50px;
            position: absolute;
            bottom: 300px;
            left: 20px;
            color: rgba(0, 0, 0, 0.7); /* Dark blue color */
            font-size: 50px; /* Size of the icon */
            transition: color 0.3s ease-in-out, transform 0.3s ease-in-out;
        }
        .back-button:hover {
            color: rgba(0, 0, 0, 0.9); /* Lighter blue on hover */
            transform: scale(1.1); /* Slightly enlarge on hover */
        }
    </style>
</head>
<body>

    <a href="main_test.php" class="back-button">
        <i class="bi bi-arrow-left-circle-fill"></i>
    </a>
    <!-- Top Left Corner: Logo and Text -->
    <div class="logo-container">
        <h1>Golden Years</h1>
    </div>

    <!-- Button Container -->   
    <div class="container button-container">
        <!-- Button 1: Random Amount -->
        <button class="donation-button" onclick="window.location.href='donate_amount.php';">
            <img src="donate_images/cash.png" alt="Random Amount"> <!-- Path to your image -->
            <div>
                <h1>Random Amount</h1>
                <p>Donate any amount to support our cause.</p>
            </div>
        </button>

        <!-- Button 2: Meals -->
        <button class="donation-button" onclick="window.location.href='donate_meal.php';">
            <img src="donate_images/two-meals.webp" alt="Meals"> <!-- Path to your image -->
            <div>
                <h1>Meals</h1>
                <p>Provide meals for those in need.</p>
            </div>
        </button>


        <!-- Button 4: Supplies -->
        <button class="donation-button" onclick="window.location.href='donate_supplies.php';">
            <img src="donate_images/supplies.png" alt="Supplies"> <!-- Path to your image -->
            <div>
                <h1>Supplies</h1>
                <p>Provide essential supplies to those in need.</p>
            </div>
        </button>
    </div>
    

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <div class="footer-container" style="width: 100%; margin-top: 100px;">
        <footer style="background-color: rgba(255, 255, 255, 0.4); color: black; padding: 20px 0; font-family: 'Times New Roman'; box-shadow: 4px -4px 8px rgba(0, 0, 0, 0.2);">
            <div class="container" style="max-width: 100%; margin: 0 auto;">
                <div class="row" style="display: flex; justify-content: space-between;">
                    <!-- Address Section -->
                    <div class="col-md-4" style="margin-left: 150px;">
                        <h5>Contact Us</h5>
                        <p><i class="fa-solid fa-location-dot"></i> 1234 Main Street, Anytown, Myanmar</p>
                        <p><i class="fa-solid fa-phone"></i> Phone: +95 987654321</p>
                        <p><i class="fa-regular fa-envelope"></i> Email: goldenyear@gmail.com</p>
                    </div>

                    <!-- Social Media Icons -->
                    <div class="col-md-4">
                        <h5>Follow Us</h5>
                        <a href="https://facebook.com" target="_blank" style="color: black; text-decoration: none; margin-right: 10px; font-size: 40px;">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" style="color: black; text-decoration: none; margin-right: 10px; font-size: 40px;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://twitter.com" target="_blank" style="color: black; text-decoration: none; font-size: 40px;">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>

                    <!-- Copyright Section -->
                    <div class="col-md-12 text-center" style="color: black; margin-top: 20px;">
                        <small>Copyright &copy; 2023 Golden Age Home</small>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
