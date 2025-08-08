<?php
include("../database/connect.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: ../volunteerController/volunteerLogin.php");
    exit();
}

// Retrieve the username from the session
$username = $_SESSION['user_name'];


// Fetch shelter data from the database
$query = "SELECT s.*, st.name as status_name 
          FROM shelters s 
          JOIN status st ON s.status = st.id";
$results = $conn->query($query);

// Function to check the current page
function isActivePage($page) {
    return basename($_SERVER['PHP_SELF']) == $page;
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="icon" href="../auth/favicon.png" type="image/x-icon">
    <title>User Shelter List Page</title>
    <link rel="stylesheet" type="text/css" href="../user_css/resourcelist.css">
    <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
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
            <p class="username"><?php echo $_SESSION['user_name']?></p>
        </div>
        <a href="../user/supplies_list.php" class="active"><i class="fas fa-calendar"></i>Request</a>
            <a href="../user/reqeuest_status.php" class="<?php echo isActivePage('reqeuest_status.php') ? 'active' : ''; ?>"><i class="fas fa-tasks"></i>Request Status</a>
            <a href="../user/user_help.php" class="<?php echo isActivePage('user_help.php') ? 'active' : ''; ?>"><i class="fas fa-circle-info"></i> Help</a>
            <a href="../user/user_profile.php" class="<?php echo isActivePage('volunteer_profile.php') ? 'active' : ''; ?>"><i class="fas fa-user"></i>Settings</a>
            <a href="../user_database/userlogout_process.php" class="<?php echo isActivePage('volunteerLogout.php') ? 'active' : ''; ?>"><i class="fas fa-sign-out-alt"></i>Sign Out</a>
    </div>
    <div class="main-container"><!-- main-container -->

        <div class="content">
    <center>
        <div class="page-label">USER SHELTER LIST PAGE</div>
    </center>
    <center>
        <div style="margin-top: 20px; margin-bottom: 20px;">
            <form action="supplies_list.php" method="get" style="display: inline;">
                <button type="submit" class="nav-button-outline">SUPPLY</button>
            </form>
            <form action="transport_list.php" method="get" style="display: inline;">
                <button type="submit" class="nav-button-outline">TRANSPORT</button>
            </form>
            <form action="shelter_list.php" method="get" style="display: inline;">
                <button type="submit" class="nav-button-outline">SHELTER</button>
            </form>
            <form action="recovery_list.php" method="get" style="display: inline;">
                <button type="submit" class="nav-button-outline">RECOVERY</button>
            </form>
        </div>
    </center>
</div>

        <div class="grid-card-container"><!-- grid card container -->
        <?php
        if ($results->num_rows > 0) {
            while ($row = $results->fetch_assoc()) { ?>
            <div class="card"><!-- card -->
                <div class="image"><!-- image-container -->
                    <img src="<?php echo $row['image'];?>" alt="Shelter Image">
                </div><!-- end card container -->
                <div class="details-container"><!-- details container -->
                    <div class="resource-name">
                       <?php echo $row['name'];?>
                    </div><!-- end shelter name -->
                    <div class="details">
                        Date: 
                        <?php
                                $formattedDate = date('d F Y', strtotime($row['date']));
                                echo $formattedDate;
                        ?>
                    </div><!-- end date -->
                    <div class="details">
                        Time: 
                        <?php 
                        echo $row['time']; 
                        ?>
                    </div><!-- end time -->
                    <div class="details">
                        Capacity: 
                        <?php echo $row['capacity']; ?>
                    </div><!-- end capacity -->
                    <div class="details">
                        Location: 
                        <?php echo $row['location']; ?>
                    </div><!-- end location -->
                    <div class="details">
                        Facilities: 
                        <?php echo $row['facilities']; ?>
                    </div><!-- end facilities -->
                    <div class="details">
                        Status: 
                        <?php echo $row['status_name']; ?>
                    </div><!-- end status -->

                    <div class="button"><!-- button -->
                        <form id="" action="shelter_detail.php" method="POST">
                            <input type="hidden" name="value" value=<?php echo $row['id']; ?>>
                            <button type="submit" class="link-wraper">See Details</button>
                        </form><!-- end form -->
                    </div><!-- end button -->
                </div><!-- end details container -->
            </div><!-- end card -->
            <?php
            }
        } else {
            echo "No shelters found";
        }
        ?>      
        </div><!-- end grid card container  -->
    </div><!-- end main container -->
</div>
</body>
</html>
