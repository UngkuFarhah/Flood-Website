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

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the form data
    $compName = $_POST['compName'];
    $compPhoneNumber = $_POST['compPhoneNumber'];

    // Retrieve user's company ID
    $userId = $_SESSION['user_id'];

    // Update the company data without changing the image in the database
    $stmt = $conn->prepare("UPDATE admin SET compName = ?, compPhoneNumber = ? WHERE id = ?");
    $stmt->bind_param("ssi", $compName, $compPhoneNumber, $userId);

    $stmt->execute();

    // Check if the update was successful
    if ($stmt->affected_rows > 0) {
        // Close the database connection
        $stmt->close();
        $conn->close();

        // Redirect to the settings page with a success message
        echo "<script>alert('Successfully update profile'); window.location.href = '../Company/Settings.php';</script>";
        exit();
    } else {    
        // Close the database connection
        $stmt->close();
        $conn->close();

        // Redirect to the settings page with an error message
        echo "<script>alert('Error Updating Profile!'); window.location.href = '../Company/Settings.php';</script>";
        exit();
    }
} else {
    // Redirect to the settings page with an error message
    echo "<script>alert('Error!!'); window.location.href = '../Company/Settings.php';</script>";
    exit();
}
?>
