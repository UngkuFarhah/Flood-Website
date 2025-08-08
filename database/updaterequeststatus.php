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

// Retrieve the resource request ID and new status from the query parameters
$requestId = $_GET['requestId'];
$status = $_GET['status'];

// Update the status in the resource_requests table
$stmt = $conn->prepare("UPDATE resource_requests SET request_status = ? WHERE id = ?");
$stmt->bind_param("ii", $status, $requestId);

if ($stmt->execute()) {
    // Redirect back to the ResourceRequestsList.php page with a success message
     echo "<script>alert('Successfully Update Application'); window.location.href = '../Company/ResourceRequestList.php';</script>";
    exit();
} else {
    // Redirect back to the ResourceRequestsList.php page with an error message
    echo "<script>alert('Error Updating Request Status!'); window.location.href = '../Company/ResourceRequestList.php';</script>";
    exit();
}

// Close the database connection
$stmt->close();
$conn->close();
?>
