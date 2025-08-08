<?php
include("../database/connect.php");
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: ../auth/login.php");
    exit();
}

$username = $_SESSION['user_name'];

// Retrieve user's compName from the database
$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name FROM `user` WHERE id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $compName = $row['name'];
}

function isActivePage($page)
{
    return basename($_SERVER['PHP_SELF']) == $page;
}

if (isset($_POST['value'])) {
    $supplyId = $_POST['value'];
    $query = "SELECT supply.*, supply_type.type_name, status.name as status_name, supply.compID 
              FROM supply 
              JOIN supply_type ON supply.supply_type_id = supply_type.id 
              JOIN status ON supply.distribution_status = status.id 
              WHERE supply.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $supplyId);
    $stmt->execute();
    $results = $stmt->get_result();

    if ($results->num_rows > 0) {
        while ($row = $results->fetch_assoc()) {
            $supplyType = $row['supply_type_id'];
            $date = $row['date'];
            $expiryDate = $row['expiry_date'];
            $time = $row['time'];
            $areaCover = $row['area_cover'];
            $amountNeeded = $row['amount_needed'];
            $distributionStatus = $row['distribution_status'];
            $image = $row['fileupload'];
            $compID = $row['compID'];
?>
            <!DOCTYPE html>
            <html>

            <head>
                <link rel="icon" href="../auth/favicon.png" type="image/x-icon">
                <title>Supply Details</title>
                <link rel="stylesheet" href="../user_css/resourcedetail.css">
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
                    <div class="content-box">
                        <div class="page-label">SUPPLY DETAILS PAGE</div>
                        <div class="container">
                            <div class="first-section">
                                <div class="image">
                                    <!-- image -->
                                    <img src="<?php echo $image; ?>" alt="Supply Image">
                                </div>
                                <div class="details-1">
                                    <!-- supply type -->
                                    <div class="supply-type">
                                        Supply Type: <?php echo $row['type_name']; ?>
                                    </div>
                                    <!-- date -->
                                    <div class="date">
                                        Date: <?php echo date('Y-m-d', strtotime($date)); ?>
                                    </div>
                                    <!-- expiry date -->
                                    <div class="expiry-date">
                                        Expiry Date: <?php echo date('Y-m-d', strtotime($expiryDate)); ?>
                                    </div>
                                    <!-- time -->
                                    <div class="time">
                                        Time: <?php echo date('H:i', strtotime($time)); ?>
                                    </div>
                                    <!-- area cover -->
                                    <div class="area-cover">
                                        Area Cover: <?php echo $areaCover; ?>
                                    </div>
                                    <!-- amount needed -->
                                    <div class="amount-needed">
                                        Amount Needed: <?php echo $amountNeeded; ?>
                                    </div>
                                    <!-- distribution status -->
                                    <div class="distribution-status">
                                        Distribution Status: <?php echo $row['status_name']; ?>
                                    </div>
                                </div><!-- end details-1 -->
                            </div><!-- end first section -->

                            <div class="divider"></div>

                            <!-- third section -->
                            <div class="third-section">
                                <div class="button-container">
                                    <!-- Participate button -->
                                    <!-- Form to request a resource -->
                                    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px;">
                                        <form action="../user_database/request_resource.php" method="POST">
                                            <input type="hidden" name="resource_type" value="Supply">
                                            <input type="hidden" name="resource_id" value="<?php echo $supplyId; ?>">
                                            <input type="hidden" name="comp_id" value="<?php echo $compID; ?>">
                                            <input type="hidden" name="user_email" value="<?php echo $_SESSION['user_email']; ?>">
                                            <button type="submit" class="link-wraper">Request Resources</button>
                                        </form>

                                        <form action="../user/supplies_list.php">
                                            <button type="submit" class="link-wraper">Back</button>
                                        </form>
                                    </div>
                                </div><!-- end third section -->
                            </div><!-- end container -->
                        </div>
            </body>

            </html>
<?php
        }
    } else {
        echo "No supply found with the provided ID.";
    }
} else {
    echo "Supply ID not provided.";
}

$conn->close();
?>