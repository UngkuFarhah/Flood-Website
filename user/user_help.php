<?php
include("../database/connect.php");
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    // Redirect to the login page or any other appropriate action
    header("Location: ../auth/login.php");
    exit();
}

// Retrieve the username from the session
$username = $_SESSION['user_name'];

// Retrieve user's compName from the database
$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT compName FROM admin WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $compName = $row['compName'];
}

// Retrieve user's email based on user ID
$stmt = $conn->prepare("SELECT email FROM user WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$emailResult = $stmt->get_result();

if ($emailResult->num_rows === 1) {
    $emailRow = $emailResult->fetch_assoc();
    $userEmail = $emailRow['email'];

    // Retrieve resource requests details for the current user
    $stmt = $conn->prepare("SELECT rr.id, rr.resource_type, rr.resource_id, s.name as status_name, rr.request_date 
                            FROM resource_requests rr
                            JOIN status s ON rr.request_status = s.id
                            WHERE rr.user_email = ?");
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $requestsResult = $stmt->get_result();

    // Close the database connection
    $stmt->close();
    $conn->close();
}

// Function to check the current page
function isActivePage($page)
{
    return basename($_SERVER['PHP_SELF']) == $page;
}
?>

<!DOCTYPE html>
<html>

<head>
<link rel="icon" href="../auth/favicon.png" type="image/x-icon">
    <title>User Help Page</title>
    <link rel="stylesheet" type="text/css" href="../user/user_help.css">
    <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="rain-container">
  <!-- Multiple raindrops -->
  <div class="raindrop"></div>
  <div class="raindrop"></div>
  <div class="raindrop"></div>
  <div class="raindrop"></div>
  <div class="raindrop"></div>
  <div class="raindrop"></div>
  <div class="raindrop"></div>
  <div class="raindrop"></div>
  <div class="raindrop"></div>
  <div class="raindrop"></div>
</div>

    <div class="container">
        <div class="sidebar">
            <div class="user-profile">
                <img src="../auth/logo.png" alt="Image">
                <p class="username"><?php echo $_SESSION['user_name'] ?></p>
            </div>
            <a href="../user/supplies_list.php" class="<?php echo isActivePage('supplies_list.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Request</a>
            <a href="../user/reqeuest_status.php" class="<?php echo isActivePage('reqeuest_status.php') ? 'active' : ''; ?>"><i class="fas fa-tasks"></i>Request Status</a>
            <a href="../user/user_help.php" class="<?php echo isActivePage('user_help.php') ? 'active' : ''; ?>"><i class="fas fa-circle-info"></i> Help</a>
            <a href="../user/user_profile.php" class="<?php echo isActivePage('volunteer_profile.php') ? 'active' : ''; ?>"><i class="fas fa-user"></i>Settings</a>
            <a href="../user_database/userlogout_process.php" class="<?php echo isActivePage('volunteerLogout.php') ? 'active' : ''; ?>"><i class="fas fa-sign-out-alt"></i>Sign Out</a>
        </div>

        <div class="content">
            <center>
                <div class="page-label">USER HELP PAGE</div>
            </center>

            <center>
                <br>
                <div class="video-container">
                    <div class="video-box">
                        <iframe width="400" height="225" src="https://www.youtube.com/embed/pi_nUPcQz_A" frameborder="0" allowfullscreen></iframe>
                        <p class="video-caption">How To Survive Floods? | Preparing For A Flood</p>
                    </div>
                    <div class="video-box">
                        <iframe width="400" height="225" src="https://www.youtube.com/embed/udRNUBHbE0o" frameborder="0" allowfullscreen></iframe>
                        <p class="video-caption">Flooding Explanation - Learn about Flood</p>
                    </div>
                    <div class="video-box">
                        <iframe width="400" height="225" src="https://www.youtube.com/embed/MvcId4_UJuU" frameborder="0" allowfullscreen></iframe>
                        <p class="video-caption">Everything You Need to Know During a Flash Flood</p>
                    </div>
                    </br>
            </center>

            <center>
                <br>
                <div class="video-container">
                    <div class="video-box">
                        <iframe width="400" height="225" src="https://www.youtube.com/embed/WtUYQZuZ4tU" frameborder="0" allowfullscreen></iframe>
                        <p class="video-caption">Flood Safety Tips: Top Do’s & Don’ts During Floods</p>
                    </div>
                    <div class="video-box">
                        <iframe width="400" height="225" src="https://www.youtube.com/embed/DhU7soQ-L-4" frameborder="0" allowfullscreen></iframe>
                        <p class="video-caption">Essential Flood Survival Guide</p>
                    </div>
                    <div class="video-box">
                        <iframe width="400" height="225" src="https://www.youtube.com/embed/7kWkmblakT8" frameborder="0" allowfullscreen></iframe>
                        <p class="video-caption">What can you do before, during and after a flood?</p>
                    </div>
                    </br>
            </center>

</html>