<?php
include("includes/config.php");

$sql = "SELECT day, month, year, meal_type FROM donation_form";
$result = $con->query($sql);



$bookedDays = [];

if ($result->num_rows > 0) {
    // Create an associative array to track meal types per day
    $daysMeals = [];

    while($row = $result->fetch_assoc()) {
        $day = $row['day'];
        $month = $row['month'];
        $year = $row['year'];
        $mealType = $row['meal_type'];

        // Create a unique key for each day
        $dayKey = "$day-$month-$year";

        // Initialize the array for the day if not already set
        if (!isset($daysMeals[$dayKey])) {
            $daysMeals[$dayKey] = [
                'Breakfast' => false,
                'Lunch' => false,
                'Dinner' => false,
                'Wholeday' => false,
            ];
        }

        // Mark the meal type as taken
        $daysMeals[$dayKey][$mealType] = true;
    }

    // Check each day to see if it should be marked as booked
    foreach ($daysMeals as $dayKey => $meals) {
        if ($meals['Wholeday'] || ($meals['Breakfast'] && $meals['Lunch'] && $meals['Dinner'])) {
            $bookedDays[] = $dayKey;
        }
    }
    
}else{
    echo "No Booked Days";
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'navigation.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar</title>
     <!-- Bootstrap CSS -->
 <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .calendar-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;   
        }
        .main {
            background-color: whitesmoke;
            width: 100%;
            max-width: 600px;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 10px 10px 10px rgba(0,0,0,0.1);
        }
        .days-of-month {
            display: grid;
            grid-template-columns: repeat(7, 1fr); /* 7 columns for the week */
            gap: 10px;
        }
        .days-of-month button {
            width: 100%;
        }
        .btn-past {
            background-color: tomato;
            color: white;
        }
        .btn-future {
            background-color: #228B22;
            color: white;
        }
        .input-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .form-control-sm {
            width: 50px;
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
    <a href="donate.php" class="back-button">
        <i class="bi bi-arrow-left-circle-fill"></i>
    </a>
    <div class="calendar-container">
        <div class="main">
            <div class="d-flex justify-content-center align-items-center mb-3">
                <div class="text-center">
                    <div class="input-group">
                        <label for="month-select">Month:</label>
                        <select class="form-control form-control-sm" id="month-select">
                            <option value="1">January</option>
                            <option value="2">February</option>
                            <option value="3">March</option>
                            <option value="4">April</option>
                            <option value="5">May</option>
                            <option value="6">June</option>
                            <option value="7">July</option>
                            <option value="8">August</option>
                            <option value="9">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                        <label for="year-input">Year:</label>
                        <input type="number" class="form-control form-control-sm" id="year-input" min="1900" max="2100" value="2024">
                    </div>
                </div>
            </div>
            <div class="days-of-month">
               <!-- Days will be dynamically generated here -->
            </div>
        </div>
    </div>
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

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        const bookedDays = <?php echo json_encode($bookedDays); ?>;
        console.log(bookedDays);
        function generateCalendarDays() {
            const month = parseInt(document.getElementById('month-select').value);
            const year = parseInt(document.getElementById('year-input').value);
            const daysContainer = document.querySelector('.days-of-month');
            
            daysContainer.innerHTML = '';

            const daysInMonth = new Date(year, month, 0).getDate();
            const currentDate = new Date();
            const currentDay = currentDate.getDate();
            const currentMonth = currentDate.getMonth() + 1; // Months are 0-based
            const currentYear = currentDate.getFullYear();

            for (let day = 1; day <= daysInMonth; day++) {
                const button = document.createElement('button');
                button.className = 'btn m-1';
                button.textContent = day;

                const dayKey = `${day}-${month}-${year}`;

                if (year < currentYear || (year === currentYear && month < currentMonth) || (year === currentYear && month === currentMonth && day < currentDay)) {
                    button.classList.add('btn-past');
                    button.addEventListener('click', () => {
                        alert("Sorry, today can't donate.");
                    });
                } else if (bookedDays.includes(dayKey)) {
                    button.classList.add('btn-past');
                    button.addEventListener('click', () => {
                        alert("Sorry, this date is fully booked.");
                    });
                } else {
                    button.classList.add('btn-future');
                    button.addEventListener('click', () => {
                        // Redirect to the next page with the day, month, and year as parameters
                        const day = button.textContent;
                        const month = document.getElementById('month-select').value;
                        const year = document.getElementById('year-input').value;
                        parent.location.href = `nextpage.php?day=${day}&month=${month}&year=${year}`;
                    });
                }

                daysContainer.appendChild(button);
            }
        }

        document.getElementById('month-select').addEventListener('change', generateCalendarDays);
        document.getElementById('year-input').addEventListener('change', generateCalendarDays);

        generateCalendarDays();
    </script>

</body>
</html>
