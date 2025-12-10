<?php
include('includes/config.php');

error_reporting(E_ALL); // Enable all error reporting
ini_set('display_errors', 1); // Display errors

if (isset($_POST['submit'])) {
    
    $lname = $_POST['lname'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $family_contact= $_POST['family_history'];
    

    // Prepare the SQL statement
    $stmt = $con->prepare("INSERT INTO registrationform (name, dob, gender, address, phone, email,family_history) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    // Check if prepare() was successful
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($con->error));
    }
    
    // Bind parameters
    $stmt->bind_param("sssssss", $lname, $dob, $gender, $address, $phone, $email,$family_contact);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>window.location.href ='submit.php'</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again');</script>";
        echo "Error: " . htmlspecialchars($stmt->error); // Show the SQL error
    }
    
    // Close statement
    $stmt->close();
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Old Age Home Management System || Registration Form</title>
    <link rel="stylesheet" href="css/bootstrap.css" type="text/css" />
    <link rel="stylesheet" href="css/style.css" type="text/css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container {
            display: flex;
            flex-direction: row;
            padding: 20px;
            margin: 0 auto;
            max-width: 1200px;
        }

        .left-column, .right-column {
            padding: 20px;
        }

        .left-column {
            flex: 1;
            text-align: center;
            padding-top: 100px;
        }

        .right-column {
            flex: 2;
            border: 2px solid gray;
            background-color: white;
            margin-left: 20px;
        }

        .right-column h2 {
            text-align: center;
            padding-top: 20px;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding: 0 20px;
        }

        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #135e69;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid gray;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .form-group textarea {
            resize: vertical;
        }

        .button10 {
            border-radius: 12px; 
            padding: 11px 26px;
            background-color: white; 
            color: black; 
            border: 2px solid white;
            transition-duration: 0.3s;
            cursor: pointer;
            display: block;
            margin: 20px auto;
        }

        .button10:hover {
            background-color: #63bed0;
            color: white;
        }

        @media (min-width: 768px) {
            .container {
                flex-direction: row;
            }

            .left-column {
                text-align: left;
            }

            .right-column {
                margin-left: 40px;
            }
        }

        @media (max-width: 767px) {
            .container {
                flex-direction: column;
            }

            .right-column {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-column">
            <h2>Message us <span style="color: purple;">___________</span></h2>
            <h1 style="font-weight: bold; color: #135e69;">Get in Touch and Let us Care</h1>
            <h1 style="font-weight: bold; color: #135e69;">for your Loved Ones.</h1>
        </div>  

        <div class="right-column">
            <h2>Registration Form</h2>
            <form method="post">
                
                <div class="form-group">
                    <label for="lname">Name<span style="color: red;">*</span></label>
                    <input id="lname" name="lname" type="text" required>
                </div>
                <div class="form-group">
                    <label for="dob">Date of Birth<span style="color: red;">*</span></label>
                    <input id="dob" name="dob" type="date" required>
                </div>
                <div class="form-group">
                    <label for="gender">Gender<span style="color: red;">*</span></label>
                    <select id="gender" name="gender" required>
                        
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="address">Address(optional)</label>
                    <textarea id="address" name="address"></textarea>
                </div>
                <div class="form-group">
                    <label for="phone">Contact Number<span style="color: red;">*</span></label>
                    <input id="phone" name="phone" type="text" pattern="[0-9]+" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label for="email">E-mail(optional)</label>
                    <input id="email" name="email" type="email">
                </div>
                
                <div class="form-group">
                    <label for="family_history">Name and Contact Number of family members(optional)</label>
                    <textarea id="family_history" name="family_history"></textarea>
                </div>
                
                <div class="form-group">
                    <input type="submit" value="Submit" name="submit" class="button10">
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $().UItoTop({ easingType: 'easeOutQuart' });
        });
    </script>
    <a href="#home" id="toTop" class="scroll" style="display: block;"> <span id="toTopHover" style="opacity: 1;"> </span></a>
</body>
</html>
