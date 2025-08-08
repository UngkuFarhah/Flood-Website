<?php
include("connect.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: ../auth/login.php");
    exit();
}

$recoveryID = $_GET['recoveryID']; // Ensure this matches your form action parameter

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectName = $_POST['project-name'];
    $status = $_POST['status'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $areaCover = $_POST['area-cover'];
    $equipmentProvided = $_POST['equipment-provided'];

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

    // Update the recovery data in the database
    if ($fileupload) {
        $stmt = $conn->prepare("UPDATE recovery SET project_name=?, status=?, date=?, time=?, area_cover=?, equipment_provided=?, filephoto=? WHERE id=?");
        $stmt->bind_param("sssssssi", $projectName, $status, $date, $time, $areaCover, $equipmentProvided, $targetFilePath, $recoveryID);
    } else {
        $stmt = $conn->prepare("UPDATE recovery SET project_name=?, status=?, date=?, time=?, area_cover=?, equipment_provided=? WHERE id=?");
        $stmt->bind_param("ssssssi", $projectName, $status, $date, $time, $areaCover, $equipmentProvided, $recoveryID);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Successfully updated recovery'); window.location.href = '../Company/Recovery/RecoveryList.php';</script>";
    } else {
        echo "<script>alert('Error updating recovery!'); window.location.href = '../Company/Recovery/RecoveryList.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
