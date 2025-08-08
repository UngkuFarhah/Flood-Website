<?php
// Start the session
session_start();

// Include database connection file
include("../database/connect.php");

// Clear any previous session error message
$_SESSION['error'] = "";

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get the form inputs and sanitize them
    $email = trim($_POST['donatorEmail']);
    $password = trim($_POST['donatorPassword']);

    // Prepare SQL query to get the user data
    $stmt = $conn->prepare("SELECT id, donatorName, donatorEmail, donatorPassword FROM donators WHERE donatorEmail = ?");
    if ($stmt === false) {
        // Query preparation failed
        die('MySQL prepare error: ' . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the email exists in the database
    if ($result->num_rows === 1) {
        // Fetch user data
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['donatorPassword'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['donatorName'];
            $_SESSION['user_email'] = $user['donatorEmail'];

            // Redirect to the donator supply page after successful login
            header("Location: ../donator/donator_supply.php");
            exit();
        } else {
            // Invalid password
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: ../auth/donator.php");
            exit();
        }
    } else {
        // User not found
        $_SESSION['error'] = "No user found with that email address.";
        header("Location: ../auth/donator.php");
        exit();
    }

    // Close the database connection
    $stmt->close();
    $conn->close();
} else {
    // If the request method is not POST, redirect to the login page
    header("Location: ../auth/donator.php");
    exit();
}
?>
