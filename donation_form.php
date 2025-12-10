<?php
// Database connection settings
include("includes/config.php");

$day = $_GET['day'];
$month = $_GET['month'];
$year = $_GET['year'];
$meal = $_GET['meal'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $day=$_POST['day'];
    $month=$_POST['month'];
    $year=$_POST['year'];
    $meal=$_POST['meal'];

    $sql = "INSERT INTO donation_form (day, month, year, meal_type, name, email, address, phone, status) 
            VALUES ('$day', '$month', '$year', '$meal', '$name', '$email', '$address', '$phone', 'taken')";

    if ($con->query($sql) === TRUE) {
        echo "<script>
                alert('Thank you for your donation!');
                window.location.href = 'nextpage.php?day=$day&month=$month&year=$year';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }

    $con->close();
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
     <div >
    <?php  include 'navigation.php'; ?></div>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
                .navbar {
            padding: 0.5rem 1rem; 
            font-size: 0.875rem; 
        }


        .navbar .container {
            max-width: 100%; 
            padding: 0;
            border-radius: 5px;
            margin-bottom: 1px;
            margin-top: 0px;
        }


        .navbar-brand {
            font-size: 1.25rem; 
            padding: 0.5rem;
        }


        .nav-link {
            font-size: 0.875rem; 
            padding: 0.5rem 0.75rem; 
        }

        .dropdown-menu {
            font-size: 0.875rem; 
            padding: 0.5rem;
        }
        body {
            background: linear-gradient(to right, #f7f7f7, #ffffff);
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            padding-top: 60px; /* Adjust based on the height of the navigation bar */
              
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        .form-group label {
            font-weight: bold;
        }
        .form-control {
            border-radius: 10px;
        }
        .btn-primary {
            background-color: #00008B;
            border-color: #007bff;
            border-radius: 20px;
            padding: 10px 20px;
            font-size: 18px;
            transition: all 0.3s ease-in-out;
        }
        .btn-primary:hover {
            background-color: blue;
            border-color: #004085;
        }
        .card-header {
            background-color: white;
            color: black;
            font-size: 24px;
            font-weight: bold;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            text-align: center;
        }
        .card-body {
            padding: 20px;
        }
        .card {
            margin: 10px;
            background-color: whitesmoke;
            box-shadow: 10px 10px 20px 10px rgba(0, 0, 0, 0.1);
        }

    .back-button {
    position: absolute;
    top: 350px; /* Adjust as needed */
    left: 100px;
    color: rgba(0, 0, 0, 0.7); /* Dark blue color */
    font-size: 50px; /* Size of the icon */
    transition: color 0.3s ease-in-out, transform 0.3s ease-in-out;
    z-index: 1001; /* Ensure it's above other content */
}

.back-button:hover {
    color: rgba(0, 0, 0, 0.9); /* Lighter blue on hover */
    transform: scale(1.1); /* Slightly enlarge on hover */
}
    </style>
</head>
<body>
    <a href="donate_meal.php" class="back-button">
        <i class="bi bi-arrow-left-circle-fill"></i>
    </a>



    <div class="container">
</head>
        <h3 id="date-info" class="text-center">Date:</h3>
        <div class="card">
            <div class="card-body">
                <form action="donation_form.php" method="post">
                    <input type="hidden" name="day" id="day" value="">
                    <input type="hidden" name="month" id="month" value="">
                    <input type="hidden" name="year" id="year" value="">
                    <input type="hidden" name="meal" id="meal" value="">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" class="form-control" id="name" name="name" onkeydown="return /[a-zA-Z ]/i.test(event.key)" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address:</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]+" maxlength="11" minlength="7" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Donate</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function getQueryParams() {
            const params = new URLSearchParams(window.location.search);
            return {
                day: params.get('day'),
                month: params.get('month'),
                year: params.get('year'),
                meal: params.get('meal')
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            const { day, month, year, meal } = getQueryParams();
            const dateInfo = document.getElementById('date-info');
            dateInfo.textContent = `Date: ${day}-${month}-${year} ${meal}`;
            document.getElementById('day').value = day;
            document.getElementById('month').value = month;
            document.getElementById('year').value = year;
            document.getElementById('meal').value = meal;
        });
    </script>
    
</body>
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
</html>
