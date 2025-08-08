<?php
include("../database/connect.php");
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    // Redirect to the login page or any other appropriate action
    header("Location: ../volunteerController/volunteerLogin.php");
    exit();
}

// Retrieve the username from the session
$username = $_SESSION['user_name'];

// Fetch supplies data from the database
$query = "SELECT s.*, st.type_name, ds.name as status_name 
          FROM supply s 
          JOIN supply_type st ON s.supply_type_id = st.id 
          JOIN status ds ON s.distribution_status = ds.id";
$results = $conn->query($query);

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
    <title>User Supply List Page</title>
    <link rel="stylesheet" type="text/css" href="../user_css/resourcelist.css">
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

        <div class="main-container"><!-- main-container -->

            <div class="content">
                <center>
                    <div class="page-label">USER SUPPLY LIST PAGE</div>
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
                    // The query was successful, so we can loop through the results
                    while ($row = $results->fetch_assoc()) { ?>

                        <div class="card"><!-- card -->
                            <div class="image"><!-- image-container -->
                                <!-- example image and details -->
                                <image src="<?php echo $row['fileupload']; ?>" alt="Supply Image"></image>

                            </div><!-- end card container -->
                            <div class="details-container"><!-- details container -->
                                <div class="resource-name">
                                    <?php echo $row['type_name']; ?>
                                </div><!-- end supply name -->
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
                                    Amount Needed:
                                    <?php echo $row['amount_needed']; ?>
                                </div><!-- end amount needed -->
                                <div class="details">
                                    Area Cover:
                                    <?php echo $row['area_cover']; ?>
                                </div><!-- end area cover -->
                                <div class="details">
                                    Status:
                                    <?php echo $row['status_name']; ?>
                                </div><!-- end status -->

                                <div class="button"><!-- button -->
                                    <form action="../user_database/request_resource.php" method="POST">
                                        <input type="hidden" name="resource_id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="resource_type" value="supply">
                                        <input type="hidden" name="comp_id" value="<?php echo $row['compID']; ?>"> <!-- if compID is available -->
                                    </form>
                                    <form action="supply_detail.php" method="POST">
                                        <input type="hidden" name="value" value="<?php echo $row['id']; ?>">
                                         <button type="submit" class="link-wraper">See Details</button>
                                    </form>
                                </div><!-- end button -->
                            </div><!-- end details container -->
                        </div><!-- end card -->

                <?php
                    }
                } else {
                    // No supplies found
                    echo "No supplies found";
                }
                ?>
            </div><!-- end grid card container  -->
        </div><!-- end main container -->
    </div>
</body>

</html>