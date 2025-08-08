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

// Check if the shelterID parameter is set
if (!isset($_GET['shelterID'])) {
    // Redirect or handle the missing shelterID parameter case
    header("Location: ../Company/ShelterList.php");
    exit();
}

// Retrieve the shelter ID from the parameter
$shelterID = $_GET['shelterID'];


// Prepare the delete statement
$stmt = $conn->prepare("DELETE FROM shelters WHERE id = ?");
$stmt->bind_param("i", $shelterID);

// Execute the delete statement
if ($stmt->execute()) {
    // Shelter deleted successfully
    // Redirect to the shelter list page or any other appropriate action
    echo "<script>alert('Successfully deleted shelter'); window.location.href = '../Company/Shelter/ShelterList.php';</script>";
} else {
    // Error occurred while deleting the shelter
    // Handle the error or redirect to an error page
    echo "<script>alert('Error deleting shelter!'); window.location.href = '../Company/Shelter/ShelterList.php';</script>";
}

// Close the statement and database connection
$stmt->close();
$conn->close();
?>
