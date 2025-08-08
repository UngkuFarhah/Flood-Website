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

// Retrieve the recovery data from the form
$projectName = $_POST['project_name'];
$areaCover = $_POST['area_cover'];
$date = $_POST['date'];
$time = $_POST['time'];
$equipmentProvided = $_POST['equipment_provided'];
$status = 1; // Default status

// Upload and save the image
$fileupload = $_FILES['fileupload']['name'];
$fileuploadTmp = $_FILES['fileupload']['tmp_name'];
$fileuploadType = $_FILES['fileupload']['type'];

// Check if the uploaded file is an image
if (!in_array($fileuploadType, ['image/jpeg', 'image/png', 'image/gif'])) {
    // Invalid image format, display error popup
    echo "<script>alert('Invalid image format. Please upload a JPEG, PNG, or GIF image.'); window.location.href = '../Company/NewRecoveryList.php';</script>";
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
$sql = "INSERT INTO recovery (project_name, area_cover, date, time, equipment_provided, filephoto, compID, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssii", $projectName, $areaCover, $date, $time, $equipmentProvided, $targetFilePath, $companyId, $status);

if ($stmt->execute() === TRUE) {
    echo "<script>alert('Recovery registration successful!'); window.location.href = '../Company/Recovery/RecoveryList.php';</script>";
} else {
    echo "<script>alert('Recovery registration failed. Please try again.'); window.location.href = '../Company/Recovery/NewRecoveryList.php';</script>";
}

// Close the database connection
$stmt->close();
$conn->close();
?>
