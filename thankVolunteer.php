<?php session_start();
error_reporting(0);
include('includes/config.php');


?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <style>
            body {
                background: linear-gradient(to bottom, rgba(92, 77, 66, 0.8) 0%, rgba(92, 77, 66, 0.8) 100%), url("assets/img/m1.jpg");
            }
            
            .center {
                background-color: #fff;
                padding: 10px;
                border: 2px solid #61c295;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                max-width: 600px;
                margin: 130px;
            }

            .buttons {
                display: flex;
                justify-content: center;
                gap: 10px;
            }

            .button {
                text-decoration: none;
                color: white;
                background-color: #007bff;
                padding: 10px 20px;
                border-radius: 5px;
                transition: background-color 0.3s;
            }

            .button:hover {
                background-color: #0056b3;
            }

        </style>
    </head>
    <body>
        <div class="center" style="background-color:white; color:black; padding:20px;">
            <h1>Thank You for Registering as a Volunteer!</h1>
            <p>We are thrilled to have you join our team! Your registration has been received, and we will be in touch soon with more information about how you can get involved. Together, we can make a real difference.</p>
            <div class="buttons">
                <a href="ksk.php" class="button">Go back to HOME page</a>
                <a href="volunteerForm.php" class="button">Fill again</a>
            </div>
        </div>
    </body>
</html>