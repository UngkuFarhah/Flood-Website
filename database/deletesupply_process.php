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

// Check if the supplyID parameter is set
if (!isset($_GET['supplyID'])) {
    // Redirect or handle the missing supplyID parameter case
    header("Location: ../Company/SupplyList.php");
    exit();
}

// Retrieve the supply ID from the parameter
$supplyID = $_GET['supplyID'];

// Prepare the delete statement
$stmt = $conn->prepare("DELETE FROM supply WHERE id = ?");
$stmt->bind_param("i", $supplyID);

// Execute the delete statement
if ($stmt->execute()) {
    // Supply deleted successfully
    // Redirect to the supply list page or any other appropriate action
    echo "<script>alert('Successfully deleted supply'); window.location.href = '../Company/Supply/SupplyList.php';</script>";
} else {
    // Error occurred while deleting the supply
    // Handle the error or redirect to an error page
    echo "<script>alert('Error deleting supply!'); window.location.href = '../Company/Supply/SupplyList.php';</script>";
}

// Close the statement and database connection
$stmt->close();
$conn->close();
?>
