<?php
include("includes/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $amount = $_POST['amount'];

    $stmt = $con->prepare("INSERT INTO donation_table (name, email, address, phone, amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $name, $email, $address, $phone, $amount);
    if ($stmt->execute()) {
        echo "<script>
                alert('Thank you for your donation');
                window.location.href = 'donate.php';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
    $con->close();
    
    
}

?>

   