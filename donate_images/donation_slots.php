<?php
$pdo = new PDO('mysql:host=localhost;dbname=donation_slots', 'root', '');
$date = new DateTime('first day of this month');
$end_date = new DateTime('last day of this month');

while ($date <= $end_date) {
    $query = "INSERT INTO slots (date) VALUES (:date)";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['date' => $date->format('Y-m-d')]);
    $date->modify('+1 day');
}

echo "Dates populated successfully.";
?>
