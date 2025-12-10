<?php
session_start();
include_once('includes/config.php');

// Check if 'id' is set in the URL
if (isset($_GET['id'])) {
    $scid = $_GET['id'];

    // Get the details from 'registrationform' table
    $query = mysqli_query($con, "SELECT * FROM registrationform WHERE ID = '$scid'");
    $row = mysqli_fetch_array($query);

    if ($row) {
        // Insert the confirmed details into 'tblregistration'
        $lastName = $row['name'];
        $dob = $row['dob'];
        $gender=$row['gender'];
        $address = $row['address'];
        $phone=$row['phone'];
        $email=$row['email'];
        $familyhistory=$row['family_history'];
        $dateSubmitted = $row['created_at'];

        $insertQuery = mysqli_query($con, "INSERT INTO tblregistration (LastName, DOB,Gender, Address, Phone,Email,FamilyHistory, DateSubmitted)
         VALUES ('$lastName', '$dob', '$gender','$address', '$phone','$email','$familyhistory','$dateSubmitted')");

        if ($insertQuery) {
            // Delete the record from the 'registrationform' after confirmation
            mysqli_query($con, "DELETE FROM registrationform WHERE ID = '$scid'");
            echo "<script>alert('User Confirmed and Data Moved');</script>";
            echo "<script>window.location.href='manage-scdetails.php'</script>";
        } else {
            echo "<script>alert('Error while confirming user');</script>";
        }
    }
}
?>
