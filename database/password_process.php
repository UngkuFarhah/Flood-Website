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
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];


    // Retrieve user's company ID
    $userId = $_SESSION['user_id'];

    // Check if the new password and confirm password match
    if ($newPassword === $confirmPassword) {
        // Update the password in the database
        $updateStmt = $conn->prepare("UPDATE admin SET compPassword = ? WHERE id = ?");
        $updateStmt->bind_param("si", $newPassword, $userId);
        $updateStmt->execute();
        $updateStmt->close();

        // Redirect to the settings page with a success message
        echo "<script>alert('Successfully update password'); window.location.href = '../Company/Settings.php';</script>";
        exit();
    } else {
        // Redirect to the settings page with an error message
        echo "<script>alert('Error updating password'); window.location.href = '../Company/Settings.php';</script>";
        exit();
    }

    // Close the database connection
    $conn->close();
} else {
    // Redirect to the settings page with an error message
    echo "<script>alert('Error!!'); window.location.href = '../Company/Settings.php';</script>";
    exit();
}
?>
