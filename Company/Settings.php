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

// Retrieve the company image from the database

// Retrieve user's compImage, compName, and compPassword from the database
// Retrieve user's compName, compPhoneNumber, and compPassword from the database
$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT compName, compPhoneNumber, compPassword FROM admin WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $compName = $row['compName'];
    $compPhoneNumber = $row['compPhoneNumber'];
    $compPassword = $row['compPassword'];
}

// Close the database connection
$stmt->close();
$conn->close();


// Function to check the current page
function isActivePage($page) {
    return basename($_SERVER['PHP_SELF']) == $page;
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="icon" href="../auth/favicon.png" type="image/x-icon">
    <title>Settings Page</title>
    <link rel="stylesheet" type="text/css" href="../css/settings.css">
    <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
</head>
<style>
    /* Sidebar styles */
    .sidebar {
        width: 200px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #fff; /* changed from #000 to #fff for white background */
        color: #000; /* changed from #fff to #000 for dark text color */
        /* padding: 20px; */
    }

    .sidebar p.user-info {
        color: #000; /* changed from #fff to #000 for dark text color */
        margin-bottom: 20px;
        padding: 10px;
    }

    .sidebar .bar {
        background-color: grey;
        border-radius: 5px;
        padding: 1px;
        margin-bottom: 15px;
    }

    .sidebar a {
        color: #000; /* changed from #fff to #000 for dark text color */
        text-decoration: none;
        padding: 10px 0;
        display: block;
    }

    .sidebar a:hover {
        color: #fff; /* changed from #fff to a contrasting color for hover effect */
        background-color: #17469A; /* changed to match the selected tab color */
        padding-left: 10px;
    }

    .sidebar a.active {  /* added new rule for active tab */
        color: #fff; /* changed from #fff to white text for active tab */
        background-color: #17469A; /* set background color to match selected tab color */
    }

    .sidebar a i {
        margin-right: 10px;
    }
</style>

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
    <div class="sidebar" >
            <div class="user-profile">
                <img src="../auth/logo.png" alt="Image">
                <p class="username"><?php echo $_SESSION['user_name']?></p>
            </div>
        
        <a href="../Company/Supply/SupplyList.php" class="<?php echo isActivePage('SupplyList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Supply List</a>
        <a href="../Company/Shelter/ShelterList.php" class="<?php echo isActivePage('ShelterList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Shelter List</a>
        <a href="../Company/Transport/TransportList.php" class="<?php echo isActivePage('TransportList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Transport List</a>
        <a href="../Company/Recovery/RecoveryList.php" class="<?php echo isActivePage('RecoveryList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Recovery List</a>
        <a href="../Company/ResourceRequestList.php" class="<?php echo isActivePage('ResourceRequestList.php') ? 'active' : ''; ?>"><i class="fas fa-users"></i>Request Status</a>
        <a href="../Company/Settings.php" class="<?php echo isActivePage('Settings.php') ? 'active' : ''; ?>"><i class="fas fa-cog"></i>Settings</a>
        <a href="../auth/logout.php" class="<?php echo isActivePage('logout.php') ? 'active' : ''; ?>"><i class="fas fa-sign-in-alt"></i>Sign Out</a>
    </div>

    
    <div class="content">
    <center>
        <div class = "page-label">UPDATE PROFILE</div>
        <div class="settings-section">
            <div class="profile-settings">
                <h1>Profile</h1>
                <form action="../database/profile_process.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="compName">Company Name:</label>
                        <input type="text" id="compName" name="compName" value="<?php echo $compName; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="compPhoneNumber">Phone Number:</label>
                        <input type="text" id="compPhoneNumber" name="compPhoneNumber" value="<?php echo $compPhoneNumber; ?>" required>
                    </div>
                    <button type="submit">Update Profile</button>
                </form>
            </div>

            <div class="email-password-settings">
                <h1>Email &amp; Password</h1>
                <form action="../database/password_process.php" method="post">
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="<?php echo $_SESSION['user_email']; ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="oldPassword">Old Password:</label>
                        <input type="password" id="oldPassword" name="oldPassword" value="<?php echo $compPassword; ?>" required>
                        <button type="button" id="showOldPassword">Show</button>
                    </div>
                    <div class="form-group">
                        <label for="newPassword">New Password:</label>
                        <input type="password" id="newPassword" name="newPassword" required>
                    </div>
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password:</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" required>
                    </div>
                    <button type="submit">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    var showOldPasswordBtn = document.getElementById('showOldPassword');
    var oldPasswordInput = document.getElementById('oldPassword');

    showOldPasswordBtn.addEventListener('click', function () {
        if (oldPasswordInput.type === 'password') {
            oldPasswordInput.type = 'text';
            showOldPasswordBtn.textContent = 'Hide';
        } else {
            oldPasswordInput.type = 'password';
            showOldPasswordBtn.textContent = 'Show';
        }
    });
</script>

</body>
</html>
