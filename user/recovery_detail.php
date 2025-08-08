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
$stmt = $conn->prepare("SELECT compName FROM admin WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $compName = $row['compName'];
}

function isActivePage($page)
{
    return basename($_SERVER['PHP_SELF']) == $page;
}

if (isset($_POST['value'])) {
    $recoveryId = $_POST['value'];
    $query = "SELECT r.*, s.name as status_name, r.compID 
              FROM recovery r 
              JOIN status s ON r.status = s.id 
              WHERE r.id = '$recoveryId'";
    $results = $conn->query($query);

    if ($results->num_rows > 0) {
        while ($row = $results->fetch_assoc()) {
            $projectName = $row['project_name'];
            $date = $row['date'];
            $time = $row['time'];
            $location = $row['area_cover'];
            $equipmentProvided = $row['equipment_provided'];
            $statusName = $row['status_name'];
            $image = $row['filephoto'];
            $compID = $row['compID'];
?>
            <!DOCTYPE html>
            <html>

            <head>
                <link rel="icon" href="../auth/favicon.png" type="image/x-icon">
                <title>Recovery Details</title>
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
                        <div class="page-label">RECOVERY DETAILS PAGE</div>
                        <div class="container">
                            <div class="first-section">
                                <div class="image">
                                    <!-- image -->
                                    <img src="<?php echo $image; ?>" alt="Recovery Image">
                                </div>
                                <div class="details-1">
                                    <!-- project name -->
                                    <div class="resource-name">
                                        Project Name: <?php echo $projectName; ?>
                                    </div>
                                    <!-- date -->
                                    <div class="date">
                                        Date: <?php echo date('d F Y', strtotime($date)); ?>
                                    </div>
                                    <!-- time -->
                                    <div class="time">
                                        Time: <?php echo $time; ?>
                                    </div>
                                    <!-- location -->
                                    <div class="location">
                                        Location Cover: <?php echo $location; ?>
                                    </div>
                                    <!-- equipment provided -->
                                    <div class="equipment">
                                        Equipment Provided: <?php echo $equipmentProvided; ?>
                                    </div>
                                    <!-- status -->
                                    <div class="status">
                                        Status: <?php echo $statusName; ?>
                                    </div>
                                </div><!-- end details-1 -->
                            </div><!-- end first section -->

                            <div class="divider"></div>

                            <!-- third section -->
                            <div class="third-section">
                                <div class="button-container">
                                    <!-- Request Resource button -->
                                    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px;">
                                        <form action="../user_database/request_resource.php" method="POST">
                                            <input type="hidden" name="resource_type" value="Supply">
                                            <input type="hidden" name="resource_id" value="<?php echo $supplyId; ?>">
                                            <input type="hidden" name="comp_id" value="<?php echo $compID; ?>">
                                            <input type="hidden" name="user_email" value="<?php echo $_SESSION['user_email']; ?>">
                                            <button type="submit" class="link-wraper">Request Resources</button>
                                        </form>

                                        <form action="../user/recovery_list.php">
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
        echo "No recovery project found with the provided ID.";
    }
} else {
    echo "Recovery ID not provided.";
}

$conn->close();
?>