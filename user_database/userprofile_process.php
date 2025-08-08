<?php
// Include database connection
include '../database/connect.php';

// Retrieve form data
$volunteername = $_POST['volunteername'];
$volunteerphone = $_POST['volunteerphone'];
$volunteerusername = $_POST['volunteerusername'];
$volunteeremail = $_POST['volunteeremail'];
$volunteerpassword = $_POST['volunteerpassword'];
$volunteerConfirmPassword = $_POST['volunteerConfirmPassword'];


// Check if passwords match
if($volunteerConfirmPassword != null)
{
    if ($volunteerpassword != $volunteerConfirmPassword) {
    // Passwords do not match, display error popup
    echo "<script>alert('Passwords do not match. Please re-enter the passwords.'); window.location.href = '../user/user_profile.php';</script>";
    exit();
    }
}


// Check if email already exists
$checkEmailQuery = "SELECT * FROM user WHERE  id != '$userid'  AND email = '$volunteeremail'  ";
$checkEmailResult = $conn->query($checkEmailQuery);

if ($checkEmailResult->num_rows > 0) {
    // Email already exists, display error popup
    echo "<script>alert('Email already exists. Please choose a different email.'); window.location.href = '../user/user_profile.php';</script>";
    exit();
}


// Prepare and execute the SQL query
$sql = "UPDATE user SET name = '$volunteername', phone_number = '$volunteerphone' , username= '$volunteerusername', email = '$volunteeremail', password = '$volunteerpassword' WHERE id =  '$userid' ";

if ($conn->query($sql) === TRUE) {
    // Registration successful, display success popup
    echo "<script>alert('Update profile successful!');window.location.href = '../user/user_profile.php';</script>";
} else {
    // Registration failed, display failure popup
    echo "<script>alert('Update profile failed. Please try again.'); window.location.href = '../user/user_profile.php';</script>";
}

// Close the database connection
$conn->close();
?>
