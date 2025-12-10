<?php
session_start();
include_once('includes/config.php');

// Check if 'id' is set in the URL
if (isset($_GET['id'])) {
    $scid = $_GET['id'];

    // Get the details from 'registrationform' table
    $query = mysqli_query($con, "SELECT * FROM tblvolregister WHERE ID = '$scid'");
    $row = mysqli_fetch_array($query);

    if ($row) {
        // Insert the confirmed details into 'tblvolunteer'
        $name = $row['Name'];
        $dob = $row['DOB'];
        $gender = $row['Gender'];
        $email = $row['Email'];
        $phone = $row['Phone'];
        $address = $row['Address'];
        $zipCode = $row['ZipCode'];
        $school = $row['School'];
        $department = $row['Department'];
        $interest = $row['Interest']; // Convert selected interests to a comma-separated string
        $available = $row['Available']; // Convert selected days to a comma-separated string
        $schedule = $row['Schedule'];
        $reason = $row['Reason'];
        $experience = $row['Experience'];

        $insertQuery = mysqli_query($con, "INSERT INTO tblvolunteer (Name, DOB, Gender, Email, Phone, Address, ZipCode, School, Department, Interest, Available, Schedule, Reason, Experience)
         VALUES ('$name', '$dob', '$gender', '$email', '$phone', '$address', '$zipCode', '$school', '$department', '$interest', '$available', '$schedule', '$reason', '$experience')");

        if ($insertQuery) {
            // Delete the record from the 'registrationform' after confirmation
            mysqli_query($con, "DELETE FROM tblvolregister WHERE ID = '$scid'");
            echo "<script>alert('User Confirmed and Data Moved');</script>";
            echo "<script>window.location.href='manage-volsdetails.php'</script>";
        } else {
            echo "<script>alert('Error while confirming user');</script>";
        }
    }
}
?>
