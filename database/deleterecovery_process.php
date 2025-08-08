<?php
include("connect.php");
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    // Redirect to the login page or any other appropriate action
    header("Location: ../auth/login.php");
    exit();
}

// Check if the recoveryID parameter is set
if (!isset($_GET['recoveryID'])) {
    // Redirect or handle the missing recoveryID parameter case
    header("Location: ../Company/Recovery/RecoveryList.php");
    exit();
}

// Retrieve the recovery ID from the parameter
$recoveryID = $_GET['recoveryID'];

// Prepare the delete statement
$stmt = $conn->prepare("DELETE FROM recovery WHERE id = ?");
$stmt->bind_param("i", $recoveryID);

// Execute the delete statement
if ($stmt->execute()) {
    // Recovery deleted successfully
    // Redirect to the recovery list page or any other appropriate action
    echo "<script>alert('Successfully deleted recovery'); window.location.href = '../Company/Recovery/RecoveryList.php';</script>";
} else {
    // Error occurred while deleting the recovery
    // Handle the error or redirect to an error page
    echo "<script>alert('Error deleting recovery!'); window.location.href = '../Company/Recovery/RecoveryList.php';</script>";
}

// Close the statement and database connection
$stmt->close();
$conn->close();
?>
