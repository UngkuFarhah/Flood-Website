<?php
// Include database connection
include '../database/connect.php';

// Retrieve form data
$userEmail = $_POST['userEmail'];
$userPassword = $_POST['userPassword'];

// Prepare and execute the SQL query
$stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $storedPassword = $row['password'];

    // Verify the password
    if ($userPassword == $storedPassword) {
        // Successful login
        // Start a session and store user information if necessary
        session_start();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['user_name'] = $row['username'];

        // Redirect to the dashboard or any other page
        header("Location: ../user/supplies_list.php");
        exit();
    } else {
        // Invalid password
        echo "<script>alert('Wrong password.'); window.location.href = '../user/user_login.php';</script>";
        exit();
    }
} else {
    // Invalid email
    echo "<script>alert('Invalid email.'); window.location.href = '../user/user_login.php';</script>";
    exit();
}

// Close the database connection
$stmt->close();
$conn->close();
?>