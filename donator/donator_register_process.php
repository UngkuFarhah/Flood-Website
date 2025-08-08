<?php
// Connect to database (adjust credentials)
$conn = new mysqli("localhost", "root", "", "webdb");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get values from POST
$donatorName = $_POST['donatorName'];
$donatorEmail = $_POST['donatorEmail'];
$donatorPhone = $_POST['donatorPhone'];
$donationType = $_POST['donationType'];
$donationDetails = $_POST['donationDetails'];
$donatorPassword = $_POST['donatorPassword'];
$donatorConfirmPassword = $_POST['donatorConfirmPassword'];

// Check if passwords match
if ($donatorPassword !== $donatorConfirmPassword) {
    header("Location: ../auth/donator.php?error=Passwords+do+not+match");
    exit();
}

// Check if the email already exists
$sql_check_email = "SELECT * FROM donators WHERE donatorEmail = ?";
$stmt_check_email = $conn->prepare($sql_check_email);
if (!$stmt_check_email) {
    die("SQL prepare failed: " . $conn->error); // Show the real error here
}

$stmt_check_email->bind_param("s", $donatorEmail);
$stmt_check_email->execute();
$result_check_email = $stmt_check_email->get_result();

// If email already exists, redirect with an error
if ($result_check_email->num_rows > 0) {
    header("Location: ../auth/donator.php?");
    exit();
}

// Hash the password
$hashedPassword = password_hash($donatorPassword, PASSWORD_DEFAULT);

// Insert into database
$sql = "INSERT INTO donators (donatorName, donatorEmail, donatorPhone, donationType, donationDetails, donatorPassword)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL prepare failed: " . $conn->error); // Show the real error here
}

// Bind parameters
$stmt->bind_param("ssssss", $donatorName, $donatorEmail, $donatorPhone, $donationType, $donationDetails, $hashedPassword);

if ($stmt->execute()) {
    header("Location: ../auth/landingpage.php");
    exit();
} else {
    // Get the error message from SQL execution
    $error = urlencode("Registration failed: " . $stmt->error);
    header("Location: ../auth/donator.php?error=$error");
    exit();
}

$stmt->close();
$conn->close();
?>
