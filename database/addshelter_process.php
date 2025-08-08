<?php
include("connect.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: ../../auth/login.php");
    exit();
}
// Retrieve the company ID from the session
$companyId = $_SESSION['user_id'];

// Retrieve the shelter data from the form
$shelterName = $_POST['shelter_name'];
$shelterStatus = '1';  // Default to '1' Ongoing
$capacity = $_POST['capacity'];
$date = $_POST['date'];
$time = $_POST['time'];
$location = $_POST['location'];
$facilitiesProvided = $_POST['facilities_provided'];

// Upload and save the image
$fileupload = $_FILES['fileupload']['name'];
$fileuploadTmp = $_FILES['fileupload']['tmp_name'];
$fileuploadType = $_FILES['fileupload']['type'];

// Check if the uploaded file is an image
if (!in_array($fileuploadType, ['image/jpeg', 'image/png', 'image/gif'])) {
    // Invalid image format, display error popup
    echo "<script>alert('Invalid image format. Please upload a JPEG, PNG, or GIF image.'); window.location.href = '../Company/NewShelterList.php';</script>";
    exit();
}

// Specify the directory where the image will be stored
$uploadDirectory = '../../images/';

// Generate a unique filename for the image
$fileuploadName = uniqid() . '_' . $fileupload;

// Move the uploaded image to the specified directory
$targetFilePath = $uploadDirectory . basename($fileupload);
move_uploaded_file($fileuploadTmp, $targetFilePath);

// Prepare and execute the SQL query
$sql = "INSERT INTO shelters (name, status, capacity, date, time, location, facilities, image, compID) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssisssssi", $shelterName, $shelterStatus, $capacity, $date, $time, $location, $facilitiesProvided, $targetFilePath, $_SESSION['user_id']);

if ($stmt->execute() === TRUE) {
    echo "<script>alert('Shelter registration successful!'); window.location.href = '../Company/Shelter/ShelterList.php';</script>";
} else {
    echo "<script>alert('Shelter registration failed. Please try again.'); window.location.href = '../Company/Shelter/NewShelterList.php';</script>";
}

// Close the database connection
$stmt->close();
$conn->close();
?>
