<?php
include("connect.php");


// Retrieve form data
$compName = $_POST['compName'];
$compPhoneNumber = $_POST['compPhoneNumber'];
$compEmail = $_POST['compEmail'];
$compPassword = $_POST['compPassword'];
$compConfirmPassword = $_POST['compConfirmPassword'];

// Check if passwords match
if ($compPassword !== $compConfirmPassword) {
    // Passwords do not match, display error popup
    echo "<script>alert('Passwords do not match. Please re-enter the passwords.'); window.location.href = '../auth/register.php';</script>";
    exit();
}

// Check if email already exists
$checkEmailQuery = "SELECT * FROM admin WHERE compEmail = '$compEmail'";
$checkEmailResult = $conn->query($checkEmailQuery);

if ($checkEmailResult->num_rows > 0) {
    // Email already exists, display error popup
    echo "<script>alert('Email already exists. Please choose a different email.'); window.location.href = '../auth/register.php';</script>";
    exit();
}


// Prepare and execute the SQL query
$sql = "INSERT INTO admin (compName, compPhoneNumber, compEmail, compPassword) VALUES ('$compName', '$compPhoneNumber', '$compEmail', '$compPassword')";

if ($conn->query($sql) === TRUE) {
    // Registration successful, display success popup
    echo "<script>alert('Registration successful!'); window.location.href = '../auth/login.php';</script>";
} else {
    // Registration failed, display failure popup
    echo "<script>alert('Registration failed. Please try again.'); window.location.href = '../auth/register.php';</script>";
}

// Close the database connection
$conn->close();
?>
