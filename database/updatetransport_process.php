<?php
include("connect.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: ../auth/login.php");
    exit();
}


$transportID = $_GET['transportID']; // Ensure this matches your form action parameter

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transportName = $_POST['transport-name'];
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
        echo "<script>alert('Invalid image format. Please upload a JPEG, PNG, or GIF image.'); window.location.href = '../Company/NewSupplyList.php';</script>";
        exit();
    }

    // Specify the directory where the image will be stored
    $uploadDirectory = '../../images/';

    // Generate a unique filename for the image
    $fileuploadName = uniqid() . '_' . $fileupload;

    // Move the uploaded image to the specified directory
    $targetFilePath = $uploadDirectory . basename($fileupload);
    move_uploaded_file($fileuploadTmp, $targetFilePath);
    // Update the transport data in the database
    if ($fileupload) {
        $stmt = $conn->prepare("UPDATE transport SET vehicle_type=?, deployment_status=?, date=?, time=?, capacity=?, area_cover=?, maintenance_record=?, filephoto=? WHERE id=?");
        $stmt->bind_param("sissssssi", $transportName, $status, $date, $time, $capacity, $location, $facilities, $targetFilePath, $transportID);
    } else {
        $stmt = $conn->prepare("UPDATE transport SET vehicle_type=?, deployment_status=?, date=?, time=?, capacity=?, area_cover=?, maintenance_record=? WHERE id=?");
        $stmt->bind_param("sisssssi", $transportName, $status, $date, $time, $capacity, $location, $facilities, $transportID);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Successfully updated transport'); window.location.href = '../Company/Transport/TransportList.php';</script>";
    } else {
        echo "<script>alert('Error updating transport!'); window.location.href = '../Company/Transport/TransportList.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
