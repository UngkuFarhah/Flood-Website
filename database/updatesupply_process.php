<?php
include("connect.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: ../auth/login.php");
    exit();
}


$supplyID = $_GET['supplyID']; // Ensure this matches your form action parameter

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplyType = $_POST['supply-type'];
    $date = $_POST['date'];
    $expiryDate = $_POST['expiry-date'];
    $time = $_POST['time'];
    $areaCover = $_POST['area-cover'];
    $amountNeeded = $_POST['amount-needed'];
    $status = $_POST['status'];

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
    $uploadDirectory = '../images/';

    // Generate a unique filename for the image
    $fileuploadName = uniqid() . '_' . $fileupload;

    // Move the uploaded image to the specified directory
    $targetFilePath = $uploadDirectory . basename($fileupload);
    move_uploaded_file($fileuploadTmp, $targetFilePath);

    // Update the supply data in the database
    if ($fileupload) {
        $stmt = $conn->prepare("UPDATE supply SET supply_type_id=?, date=?, expiry_date=?, time=?, area_cover=?, amount_needed=?, distribution_status=?, fileupload=? WHERE id=?");
        $stmt->bind_param("issssissi", $supplyType, $date, $expiryDate, $time, $areaCover, $amountNeeded, $status, $targetFilePath, $supplyID);
    } else {
        $stmt = $conn->prepare("UPDATE supply SET supply_type_id=?, date=?, expiry_date=?, time=?, area_cover=?, amount_needed=?, distribution_status=? WHERE id=?");
        $stmt->bind_param("issssisi", $supplyType, $date, $expiryDate, $time, $areaCover, $amountNeeded, $status, $supplyID);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Successfully updated supply'); window.location.href = '../Company/Supply/SupplyList.php';</script>";
    } else {
        echo "<script>alert('Error updating supply!'); window.location.href = '../Company/Supply/SupplyList.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
