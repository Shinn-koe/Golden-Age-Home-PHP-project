<?php
session_start();
include("includes/config.php"); // Ensure that db.php contains the connection to your MySQL database

$totalPrice = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form_submitted'])) {
    // Collect data from session for insertion
    $username = $_SESSION['username'] ?? '';
    $email = $_SESSION['email'] ?? '';
    $phone = $_SESSION['phone'] ?? '';
    $address = $_SESSION['address'] ?? '';
    $remark = $_SESSION['remark'] ?? '';
    $donationNum = time();  // Unique donation ID (e.g., timestamp)

    // Prepare SQL statement for insertion into consumables table
    $stmt = $con->prepare("INSERT INTO consumables (title, quantity, price, username, email, phone, address, remark, donationNum) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die('Prepare failed: ' . $con->error);  // Handle prepare error
    }

    $itemsPresent = false;  // Flag to track if any items are added

    // Insert each item into the database if quantity is greater than 0
    for ($i = 1; $i <= 22; $i++) {
        $item_name = $_SESSION["item{$i}-name"] ?? '';  // Get item name
        $quantity = $_SESSION["item{$i}-quantity"] ?? 0;  // Get quantity
        $price = $_SESSION["item{$i}-price"] ?? 0;  // Get price

        if ($quantity > 0 && !empty($item_name)) {
            $stmt->bind_param("sisssssss", $item_name, $quantity, $price, $username, $email, $phone, $address, $remark, $donationNum);
            if (!$stmt->execute()) {
                die('Execute failed: ' . $stmt->error);  // Handle execute error
            }
            echo "<script>
            alert('Thank You for donation');
            window.location.href = 'donate_supplies.php'; // Replace with your desired page
        </script>";
            $totalPrice += $quantity * $price;  // Calculate total price
            $itemsPresent = true;  // Mark that at least one item was inserted
        }
        else{
            echo "<script>
            alert('Please Choose the items which you want to doante');
             window.location.href = 'donate_supplies.php'; // Replace with your desired page
        </script>";
        }
    }

    $stmt->close();  // Close statement
    $con->close();  // Close database connection

    // Clear session after submission
    $_SESSION = array();
    session_destroy();
    
    // Display JavaScript alert and redirect

    exit();
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Store form data into session (this is the POST from the previous page)
    $_SESSION['username'] = $_POST['username'] ?? '';
    $_SESSION['email'] = $_POST['email'] ?? '';
    $_SESSION['phone'] = $_POST['phone'] ?? '';
    $_SESSION['address'] = $_POST['address'] ?? '';
    $_SESSION['remark'] = $_POST['remark'] ?? '';
    
    // Store items data from previous page into session
    $totalPrice = 0;  // Reset total price
    for ($i = 1; $i <= 22; $i++) {
        $_SESSION["item{$i}-name"] = $_POST["item{$i}-name"] ?? '';
        $_SESSION["item{$i}-quantity"] = $_POST["item{$i}-quantity"] ?? 0;
        $_SESSION["item{$i}-price"] = $_POST["item{$i}-price"] ?? 0; 

        // Calculate total price for each item
        $totalPrice += $_SESSION["item{$i}-quantity"] * $_SESSION["item{$i}-price"];
    }
    $_SESSION['totalPrice'] = $totalPrice;  // Store total price in session

    // Redirect to the same page to display the data
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
} else {
    // Retrieve form data from session (on page load)
    $username = $_SESSION['username'] ?? '';
    $email = $_SESSION['email'] ?? '';
    $phone = $_SESSION['phone'] ?? '';
    $address = $_SESSION['address'] ?? '';
    $remark = $_SESSION['remark'] ?? '';
    $totalPrice = $_SESSION['totalPrice'] ?? 0;  // Retrieve total price from session
    
    // Retrieve item data from session
    for ($i = 1; $i <= 22; $i++) {
        $item_names[$i] = $_SESSION["item{$i}-name"] ?? '';
        $quantities[$i] = $_SESSION["item{$i}-quantity"] ?? 0;
        $prices[$i] = $_SESSION["item{$i}-price"] ?? 0;
    }
}
?>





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
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                 <input type="hidden" name="form_submitted" value="1"> 
                    <div class="form-group">
                        <label for="username">Name</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" readonly>
                    </div>  
                    <div class="form-group">
                        <label for="totalPrice">Total Price</label>
                        <input type="text" class="form-control" id="totalPrice" name="totalPrice" value="<?php echo htmlspecialchars($totalPrice); ?>" readonly>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button onclick="goback(event)"  class="btn btn-secondary">Back</button>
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

    <script>
    function goback(event){
        event.preventDefault(); // Prevents the form or any default action
        window.history.back();
    }
</script>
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

