<?php
include("../../database/connect.php");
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

// Retrieve recovery details for the current company
$stmt = $conn->prepare("SELECT recovery.id, recovery.project_name, recovery.date, recovery.time, recovery.status 
                        FROM recovery 
                        WHERE recovery.compID = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$recoveryResult = $stmt->get_result();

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
<link rel="icon" href="../../auth/favicon.png" type="image/x-icon">
    <title>Recovery List Page</title>
    <link rel="stylesheet" type="text/css" href="../../css/resourcelist.css">
    <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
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
            <img src="../../auth/logo.png" alt="Image">
            <p class="username"><?php echo $_SESSION['user_name'] ?></p>
        </div>
        
      <a href="../../Company/Supply/SupplyList.php" class="<?php echo isActivePage('SupplyList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Supply List</a>        
        <a href="../../Company/Shelter/ShelterList.php" class="<?php echo isActivePage('ShelterList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Shelter List</a>
        <a href="../../Company/Transport/TransportList.php" class="<?php echo isActivePage('TransportList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Transport List</a>
        <a href="../../Company/Recovery/RecoveryList.php" class="<?php echo isActivePage('RecoveryList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Recovery List</a>
        <a href="../../Company/ResourceRequestList.php" class="<?php echo isActivePage('ResourceRequestList.php') ? 'active' : ''; ?>"><i class="fas fa-users"></i>Request Status</a>
        <a href="../../Company/Settings.php" class="<?php echo isActivePage('Settings.php') ? 'active' : ''; ?>"><i class="fas fa-cog"></i>Settings</a>
        <a href="../../auth/logout.php" class="<?php echo isActivePage('logout.php') ? 'active' : ''; ?>"><i class="fas fa-sign-in-alt"></i>Sign Out</a>
    </div>

    <div class="content">
            <center>
                <div class="page-label"> ADMIN RECOVERY LIST PAGE</div>
            </center>
            <center>
                <div style="margin-top: 20px; margin-bottom: 20px;">
                    <form action="RecoveryList.php" method="get" style="display: inline;">
                        <button type="submit" class="nav-button-outline">ALL RECOVERY</button>
                    </form>
                    <form action="NewRecoveryList.php" method="get" style="display: inline;">
                        <button type="submit" class="nav-button-outline">NEW RECOVERY</button>
                    </form>
                </div>
            </center>

        <table>
            <tr>
                <th>NAME</th>
                <th>DATE</th>
                <th>TIME</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
            <?php
            while ($recovery = $recoveryResult->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $recovery['project_name'] . "</td>";
                echo "<td>" . $recovery['date'] . "</td>";
                echo "<td>" . $recovery['time'] . "</td>";
                echo "<td>" . $recovery['status'] . "</td>";

                echo '<td>
                        <div class="dropdown">
                            <button class="dropbtn"><i class="fa fa-bars"></i></button>
                            <div class="dropdown-content">
                                <form id="" action="UpdateRecovery.php" method="POST">
                                    <input type="hidden" name="value" value="' . $recovery['id'] . '">
                                    <button type="submit">Update/Delete</button>
                                </form>
                            </div>
                        </div>
                    </td>';
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var dropdowns = document.getElementsByClassName('dropdown');

        // Add click event listener to each dropdown
        for (var i = 0; i < dropdowns.length; i++) {
            dropdowns[i].addEventListener('click', function(event) {
                event.stopPropagation();

                // Close all active dropdowns except the clicked one
                var activeDropdowns = document.getElementsByClassName('active');
                for (var j = 0; j < activeDropdowns.length; j++) {
                    if (activeDropdowns[j] !== this) {
                        activeDropdowns[j].classList.remove('active');
                    }
                }

                // Toggle active class for the clicked dropdown
                this.classList.toggle('active');
            });
        }

        // Close dropdowns when clicking outside
        window.addEventListener('click', function(event) {
            if (!event.target.matches('.dropbtn')) {
                var dropdowns = document.getElementsByClassName('dropdown');
                for (var i = 0; i < dropdowns.length; i++) {
                    dropdowns[i].classList.remove('active');
                }
            }
        });

    });
</script>
</body>
</html>
