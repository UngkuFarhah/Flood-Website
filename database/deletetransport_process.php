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

// Check if the transportID parameter is set
if (!isset($_GET['transportID'])) {
    // Redirect or handle the missing transportID parameter case
    header("Location: ../Company/Transport/TransportList.php");
    exit();
}

// Retrieve the transport ID from the parameter
$transportID = $_GET['transportID'];

// Prepare the delete statement
$stmt = $conn->prepare("DELETE FROM transport WHERE id = ?");
$stmt->bind_param("i", $transportID);

// Execute the delete statement
if ($stmt->execute()) {
    // Transport deleted successfully
    // Redirect to the transport list page or any other appropriate action
    echo "<script>alert('Successfully deleted transport'); window.location.href = '../Company/Transport/TransportList.php';</script>";
} else {
    // Error occurred while deleting the transport
    // Handle the error or redirect to an error page
    echo "<script>alert('Error deleting transport!'); window.location.href = '../Company/Transport/TransportList.php';</script>";
}

// Close the statement and database connection
$stmt->close();
$conn->close();
?>
