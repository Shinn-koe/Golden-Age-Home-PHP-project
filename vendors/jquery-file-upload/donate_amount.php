<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Form Layout</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('img/form6.webp');
            background-size: cover;
            background-position: center;
            height: 100vh;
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
                        <input type="text" class="form-control" id="name" name="name" required>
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
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="amount">Amount</label>
                        <input type="text" class="form-control" id="amount" name="amount" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="donate.php" class="btn btn-secondary">Back</a>
                </form>
            </div>

            <!-- Right Div: Images and Info -->
            <div class="col-md-6">
                <div class="d-flex justify-content-around mb-3">
                    <img src="img/kpay2.jpg" alt="Image 1" class="img-fluid" style="max-width: 40%;">
                    <img src="img/wave2.jpg" alt="Image 2" class="img-fluid" style="max-width: 40%;">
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
</body>
</html>

