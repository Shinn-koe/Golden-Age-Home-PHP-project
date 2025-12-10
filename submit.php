<?php
// Example data (you can replace these with dynamic data from your database or form)
$position = "Software Engineer";
$companyName = "Tech Corp";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted</title>
    <style>
      /* styles.css */
      body {
          background-color: #f0f4f8;
          font-family: Arial, sans-serif;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          margin: 0;
      }

      .container {
          display: flex;
          justify-content: center;
          align-items: center;
          background-color: #fff;
          box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
          border-radius: 8px;
          overflow: hidden;
          width: 60%;
          max-width: 700px;
      }

      .card {
          text-align: center;
          padding: 20px;
          flex: 1;
      }

      .illustration {
          margin-bottom: 20px;
      }

      .illustration img {
          width: 100px;
          height: auto;
      }

      h1 {
          font-size: 24px;
          color: #333;
          margin-bottom: 10px;
      }

      p {
          font-size: 16px;
          color: #666;
          margin-bottom: 20px;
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
    <div class="container">
        <div class="card">
            <div class="illustration">
                <img src="useforsubmit.jpg" alt="Illustration"> <!-- Replace with your image source -->
            </div>
            <h1>Application Submitted Successfully!</h1>
            <p>
                Thank you for registration at our GOLDEN AGE HOME. Our admin team is  reviewing your application and will contact you in a few days.
            </p>
            <p>
                Let stay healthy and meet you at our GOLDEN AGE HOME soon.
            </p>
            <div class="buttons">
                <a href="ksk.php" class="button">Go back to HOME page</a>
                <a href="realregistration.php" class="button">Fill again</a>
            </div>
        </div>
    </div>
</body>
</html>
