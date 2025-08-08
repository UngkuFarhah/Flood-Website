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

// Retrieve user's data from the database
$userId = $_SESSION['user_id'];
$query = "SELECT * FROM user WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $name = $row['name'];
    $phone = $row['phone'];
    $username = $row['username'];
    $email = $row['email'];
    $password = $row['password'];
}

// Close the database connection
$stmt->close();
$conn->close();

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
    <title>Settings Page</title>
    <link rel="stylesheet" type="text/css" href="../css/settings.css">
    <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
    /* Sidebar styles */
    .sidebar {
        width: 200px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #fff;
        /* changed from #000 to #fff for white background */
        color: #000;
        /* changed from #fff to #000 for dark text color */
        /* padding: 20px; */
    }

    .sidebar p.user-info {
        color: #000;
        /* changed from #fff to #000 for dark text color */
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
        color: #000;
        /* changed from #fff to #000 for dark text color */
        text-decoration: none;
        padding: 10px 0;
        display: block;
    }

    .sidebar a:hover {
        color: #fff;
        /* changed from #fff to a contrasting color for hover effect */
        background-color: #17469A;
        /* changed to match the selected tab color */
        padding-left: 10px;
    }

    .sidebar a.active {
        /* added new rule for active tab */
        color: #fff;
        /* changed from #fff to white text for active tab */
        background-color: #17469A;
        /* set background color to match selected tab color */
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

        <div class="all-notification-container">
                <div class="page-label">UPDATE PROFILE</div>
            <div class="settings-section">
                <center>
                    <form action="../user_database/userprofile_process.php" method="post" enctype="multipart/form-data">
                        <div class="labelrow" style="margin-top: 20px">
                            <label>Name :</label>
                        </div>

                        <div class="inputrow">
                            <input type="text" name="volunteername" value="<?php echo $name ?>" required>
                        </div>

                        <div class="labelrow">
                            <label>Phone Number : </label>
                        </div>

                        <div class="inputrow">
                            <input type="tel" name="volunteerphone" placeholder="Phone Number" pattern="[0-9]{10,14}" title="Please enter a valid phone number (10-14 digits)." value="<?php echo $phone ?>" required>
                        </div>


                        <div class="labelrow">
                            <label>Username : </label>
                        </div>

                        <div class="inputrow">
                            <input type="text" name="volunteerusername" placeholder="Username" value="<?php echo $username ?>" required>
                        </div>

                        <div class="labelrow">
                            <label>Email : </label>
                        </div>

                        <div class="inputrow">
                            <input type="email" name="volunteeremail" placeholder="Email" value="<?php echo $email ?>" required>
                        </div>

                        <div class="labelrow">
                            <label>New Password : </label>
                        </div>

                        <div class="inputrow">
                            <input type="password" name="volunteerpassword" placeholder="Password" minlength="6" required>
                        </div>

                        <div class="labelrow">
                            <label>Confirm Password : </label>
                        </div>

                        <div class="inputrow">
                            <input type="password" name="volunteerConfirmPassword" placeholder="Password" minlength="6" required>
                        </div>

                        <button type="submit">Update</button>
                    </form>
            </div>
        </div>
    </div>

    <script>
        var showOldPasswordBtn = document.getElementById('showOldPassword');
        var oldPasswordInput = document.getElementById('oldPassword');

        showOldPasswordBtn.addEventListener('click', function() {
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