<!DOCTYPE html>
<html lang="en">
<head>
<div style="margin-bottom: 100px;">
<?php include 'navigation.php'; ?></div>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Form Layout</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-image: url('donate_images/form6.webp');
            background-size: cover;
            background-position: center;
            height: 100%;
            background-repeat: no-repeat;
        }
        .main {
            background: rgba(255, 255, 255, 0.4); /* White glass effect */
            border-radius: 10px;
            padding: 20px;
            max-width: 900px;
            margin: 20px auto;
        }
        .custom-p{
            margin:75px 10px;    
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="main row">
            <!-- Left Div: Form -->
            <div class="col-md-6">
                <h2>Donation Form</h2>
                <form action="summit.php" method="POST">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" onkeydown="return /[a-zA-Z ]/i.test(event.key)" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email"   required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" class="form-control" id="address" name="address" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]+" maxlength="11" minlength="7" required>
                    </div>
                    <div class="form-group">
                        <label for="amount">Amount</label>
                        <input type="number" class="form-control" id="amount" name="amount" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="donate.php" class="btn btn-secondary">Back</a>
                </form>
            </div>

            <!-- Right Div: Images and Info -->
            <div class="col-md-6">
                <div class="d-flex justify-content-around mb-3">
                    <img src="donate_images/kpay2.jpg" alt="Image 1" class="img-fluid" style="max-width: 40%;">
                    <img src="donate_images/wave2.jpg" alt="Image 2" class="img-fluid" style="max-width: 40%;">
                </div>
                <p class="custom-p">
                    Bank account name: GOLDEN YEARS Old Age Home <br><br>
                    Bank Name: OCBC <br><br>
                    Bank code: 7339 <br><br>
                    Branch code: 641 <br><br>   
                    Bank account number: 641794870001
                </p>
            </div>
        </div>

        
    </div>
    

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
    function lettersOnly(input) {
                var regex = /[^a-z] /gi;
                input.value = input.value.replace(regex, "");
            }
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

