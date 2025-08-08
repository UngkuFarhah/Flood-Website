<?php
include("connect.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: ../auth/login.php");
    exit();
}

$shelterID = $_GET['shelterID']; // Ensure this matches your form action parameter

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['shelter-name'];
    $status = $_POST['status'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $capacity = $_POST['capacity'];
    $location = $_POST['location'];
    $facilities = $_POST['facilities-provided'];

   // Upload and save the image
    $fileupload = $_FILES['fileupload']['name'];
    $fileuploadTmp = $_FILES['fileupload']['tmp_name'];
    $fileuploadType = $_FILES['fileupload']['type'];

    // Check if the uploaded file is an image
    if (!in_array($fileuploadType, ['image/jpeg', 'image/png', 'image/gif'])) {
        // Invalid image format, display error popup
        echo "<script>alert('Invalid image format. Please upload a JPEG, PNG, or GIF image.'); window.location.href = '../Company/Supply/SupplyList.php';</script>";
        exit();
    }

    // Specify the directory where the image will be stored
    $uploadDirectory = '../../images/';

    // Generate a unique filename for the image
    $fileuploadName = uniqid() . '_' . $fileupload;

    // Move the uploaded image to the specified directory
    $targetFilePath = $uploadDirectory . basename($fileupload);
    move_uploaded_file($fileuploadTmp, $targetFilePath);

    // Update the shelter data in the database
    if ($fileupload) {
        $stmt = $conn->prepare("UPDATE shelters SET name=?, status=?, date=?, time=?, capacity=?, location=?, facilities=?, image=? WHERE id=?");
        $stmt->bind_param("sissssssi", $name, $status, $date, $time, $capacity, $location, $facilities, $targetFilePath, $shelterID);
    } else {
        $stmt = $conn->prepare("UPDATE shelters SET name=?, status=?, date=?, time=?, capacity=?, location=?, facilities=? WHERE id=?");
        $stmt->bind_param("sisssssi", $name, $status, $date, $time, $capacity, $location, $facilities, $shelterID);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Successfully updated shelter'); window.location.href = '../Company/Shelter/ShelterList.php';</script>";
    } else {
        echo "<script>alert('Error updating shelter!'); window.location.href = '../Company/Shelter/ShelterList.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
