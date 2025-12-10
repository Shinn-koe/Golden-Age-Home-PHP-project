<?php
include("includes/config.php");

$day = $_GET['day'];
$month = $_GET['month'];
$year = $_GET['year'];

function isSlotTaken($day, $month, $year, $meal, $con) {
    $stmt = $con->prepare("SELECT status FROM donation_form WHERE day = ? AND month = ? AND year = ? AND meal_type = ?");
    $stmt->bind_param("iiss", $day, $month, $year, $meal);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['status'] === 'taken';
    }
    return false;
}

// Check each meal slot and set a flag to disable the button if taken
$breakfast_taken = isSlotTaken($day, $month, $year, 'Breakfast', $con);
$lunch_taken = isSlotTaken($day, $month, $year, 'Lunch', $con);
$dinner_taken = isSlotTaken($day, $month, $year, 'Dinner', $con);
$whole_day_taken = isSlotTaken($day, $month, $year, 'Wholeday', $con);

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<div style="margin-bottom: 70px;">
<?php include 'navigation.php'; ?></div>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Page</title>
 <!-- Bootstrap CSS -->
 <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: whitesmoke;
        }
        h1 {
            font-size: 1.5rem; /* Smaller header size */
        }
        .donation-button {
            background-color: rgba(255, 255, 255, 0.1);
            height: 200px; /* Set fixed height for all divs */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            border: 1px solid #ddd;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: black;
        }
        .donation-button h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .donation-button p {
            font-size: 16px;
        }
        .donation-button:hover {
            transform: scale(1.05); /* Slight zoom effect on hover */
            box-shadow: 4px 4px 15px rgba(0, 0, 0, 0.5);
        }
        .disabled-button {
            background-color: gray;
            pointer-events: none;
        }
        .back-button {
            width:70px;
            height:50px;
            position: absolute;
            bottom: 15px;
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
    <a href="donate_meal.php" class="back-button">
        <i class="bi bi-arrow-left-circle-fill"></i>
    </a>
    <div class="container mt-5">
        <h1 id="date-info"></h1>
        <div class="row mt-4">
            <div class="col-md-6 mb-4">
                <div class="donation-button <?= $breakfast_taken ? 'disabled-button' : '' ?>" id="breakfast-button" onclick="<?= !$breakfast_taken ? "navigateToDonationPage('Breakfast')" : '' ?>"> 
                    <h2>Breakfast</h2>
                    <p>Donate to provide a nutritious breakfast for the residents.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="donation-button <?= $lunch_taken ? 'disabled-button' : '' ?>" id="lunch-button" onclick="<?= !$lunch_taken ? "navigateToDonationPage('Lunch')" : '' ?>">
                    <h2>Lunch</h2>
                    <p>Support a wholesome lunch for the elderly residents of the home.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="donation-button <?= $dinner_taken ? 'disabled-button' : '' ?>" id="dinner-button" onclick="<?= !$dinner_taken ? "navigateToDonationPage('Dinner')" : '' ?>">
                    <h2>Dinner</h2>
                    <p>Contribute to a warm and comforting dinner for the residents.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="donation-button <?= $whole_day_taken ? 'disabled-button' : '' ?>" id="whole-day-button" onclick="<?= !$whole_day_taken ? "navigateToDonationPage('Wholeday')" : '' ?>">
                    <h2>Wholeday</h2>
                    <p>Make a difference by supporting meals for the entire day.</p>
                </div>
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
                year: params.get('year')
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            const { day, month, year } = getQueryParams();
            const dateInfo = document.getElementById('date-info');
            dateInfo.textContent = `Date: ${day},${month},${year}`;
            function isButtonDisabled(buttonId) {
                return document.getElementById(buttonId).classList.contains('disabled-button');
            }

            // Check if all meal buttons are disabled
            const breakfastDisabled = isButtonDisabled('breakfast-button');
            const lunchDisabled = isButtonDisabled('lunch-button');
            const dinnerDisabled = isButtonDisabled('dinner-button');
            const wholedayDisabled = isButtonDisabled('whole-day-button');
            
            // If all are disabled, disable the Wholeday button
            if (breakfastDisabled || lunchDisabled || dinnerDisabled) {
                document.getElementById('whole-day-button').classList.add('disabled-button');
            }
            if (wholedayDisabled){
                document.getElementById('breakfast-button').classList.add('disabled-button');
                document.getElementById('lunch-button').classList.add('disabled-button');
                document.getElementById('dinner-button').classList.add('disabled-button');
            }
        });
        function navigateToDonationPage(meal) {
            const { day, month, year } = getQueryParams();
            parent.location.href = `donation_form.php?day=${day}&month=${month}&year=${year}&meal=${meal}`;
        }
              
    </script>

    </script>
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
