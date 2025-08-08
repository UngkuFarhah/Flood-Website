<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    // Redirect to the login page or any other appropriate action
    header("Location: ../auth/login.php");
    exit();
}

// Include database connection
include '../database/connect.php';

// Get user email from session
$userEmail = $_SESSION['user_email']; // Assuming user email is stored in the session

// Get resource details from POST request
$resourceType = $_POST['resource_type']; // 'supply' or other resource types
$resourceID = $_POST['resource_id']; // The ID of the resource
$compID = $_POST['comp_id']; // The compID associated with the resource

// Set request status (assuming '1' means the request is active)
$requestStatus = 1; // Modify as necessary if the request status needs to be different

// Set request date (current timestamp)
$requestDate = date("Y-m-d H:i:s"); // Use the current date and time

// Prepare SQL query to insert request details into the database
$insertQuery = "INSERT INTO resource_requests (resource_type, resource_id, user_email, request_status, compID, request_date) 
                VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($insertQuery);
$stmt->bind_param("sisiss", $resourceType, $resourceID, $userEmail, $requestStatus, $compID, $requestDate);

// Execute the query and check if it was successful
if ($stmt->execute()) {
    // Redirect to the request status page after successful submission
    echo "<script>alert('Resource request submitted successfully.'); window.location.href = '../user/reqeuest_status.php';</script>";
} else {
    // Display an error message if something went wrong
    echo '<script>alert("An error occurred while submitting the resource request."); window.location.href = "../user/supplies_list.php";</script>';
}

$stmt->close();
$conn->close();
?>
