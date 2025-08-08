<?php
include("connect.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    // Redirect to the login page or any other appropriate action
    header("Location: ../auth/login.php");
    exit();
}

// Retrieve the company ID from the session
$companyId = $_SESSION['user_id'];

// Retrieve supply type ID based on supply type name
$supplyType = $_POST['supply_type'];
$stmt = $conn->prepare("SELECT id FROM supply_type WHERE type_name = ?");
$stmt->bind_param("s", $supplyType);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $supplyTypeId = $row['id'];
} else {
    // Supply type not found, handle the error
    exit("Error: Supply type not found");
}

// Retrieve the supply data from the form
$date = $_POST['date'];
$expiryDate = $_POST['expiry_date'];
$time = $_POST['time'];
$areaCover = $_POST['area_cover'];
$amountNeeded = $_POST['amount_needed'];
$distributionStatus = '1'; // Default to '1' Ongoing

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
$uploadDirectory = '../images/';

// Generate a unique filename for the image
$fileuploadName = uniqid() . '_' . $fileupload;

// Move the uploaded image to the specified directory
$targetFilePath = $uploadDirectory . basename($fileupload);
move_uploaded_file($fileuploadTmp, $targetFilePath);

// Prepare and execute the SQL query
$sql = "INSERT INTO supply (supply_type_id, date, expiry_date, time, area_cover, amount_needed, distribution_status, fileupload, compID) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("issssissi", $supplyTypeId, $date, $expiryDate, $time, $areaCover, $amountNeeded, $distributionStatus, $targetFilePath, $companyId);

if ($stmt->execute() === TRUE) {
    // Registration successful, display success popup
    echo "<script>alert('Supply registration successful!'); window.location.href = 'C:\xampp\htdocs\floodly\donator\donator_supply.php';</script>";
} else {
    // Registration failed, display failure popup
    echo "<script>alert('Supply registration failed. Please try again.'); window.location.href = 'C:\xampp\htdocs\floodly\donator\donator_new_supply.php';</script>";
}

// Close the database connection
$stmt->close();
$conn->close();
?>
