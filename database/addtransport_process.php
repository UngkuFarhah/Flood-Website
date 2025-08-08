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

// Retrieve the transport data from the form
$vehicleType = $_POST['vehicle_type'];
$deploymentStatus = '1'; // Default to '1' Ongoing
$capacity = $_POST['capacity'];
$date = $_POST['date'];
$time = $_POST['time'];
$areaCover = $_POST['area_cover'];
$maintenanceRecord = $_POST['maintenance_record'];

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

// Prepare and execute the SQL query
$sql = "INSERT INTO transport (vehicle_type, deployment_status, capacity, date, time, area_cover, maintenance_record, filephoto, compID) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssisssssi", $vehicleType, $deploymentStatus, $capacity, $date, $time, $areaCover, $maintenanceRecord, $targetFilePath, $companyId);

if ($stmt->execute() === TRUE) {
    echo "<script>alert('Transport registration successful!'); window.location.href = '../Company/Transport/TransportList.php';</script>";
} else {
    echo "<script>alert('Transport registration failed. Please try again.'); window.location.href = '../Company/Transport/NewTransportList.php';</script>";
}

// Close the database connection
$stmt->close();
$conn->close();
?>
