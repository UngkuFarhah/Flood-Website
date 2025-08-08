<?php
include("connect.php");

// Retrieve form data
$compEmail = $_POST['compEmail'];
$compPassword = $_POST['compPassword'];

// Prepare and execute the SQL query
$stmt = $conn->prepare("SELECT * FROM admin WHERE compEmail = ?");
$stmt->bind_param("s", $compEmail);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $storedPassword = $row['compPassword'];

    // Verify the password
    if ($compPassword == $storedPassword) {
        // Successful login
        // Start a session and store user information if necessary
        session_start();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_email'] = $row['compEmail'];
        $_SESSION['user_name'] = $row['compName'];

        // Redirect to the dashboard or any other page
        header("Location: ../Company/Supply/SupplyList.php");
        exit();
    } else {
        // Invalid password
        echo "<script>alert('Wrong password.'); window.location.href = '../auth/login.php';</script>";
        exit();
    }
} else {
    // Invalid email
    echo "<script>alert('Invalid email.'); window.location.href = '../auth/login.php';</script>";
    exit();
}

// Close the database connection
$stmt->close();
$conn->close();
?>
