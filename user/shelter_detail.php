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
    $shelterId = $_POST['value'];
    $query = "SELECT s.*, st.name as status_name, s.compID 
              FROM shelters s 
              JOIN status st ON s.status = st.id 
              WHERE s.id = '$shelterId'";
    $results = $conn->query($query);

    if ($results->num_rows > 0) {
        while ($row = $results->fetch_assoc()) {
            $shelterName = $row['name'];
            $date = $row['date'];
            $time = $row['time'];
            $capacity = $row['capacity'];
            $location = $row['location'];
            $facilities = $row['facilities'];
            $statusName = $row['status_name'];
            $image = $row['image'];
            $compID = $row['compID'];
?>
            <!DOCTYPE html>
            <html>

            <head>
                <link rel="icon" href="../auth/favicon.png" type="image/x-icon">
                <title>Shelter Details</title>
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
                        <div class="page-label">SHELTER DETAILS PAGE</div>
                        <div class="container">
                            <div class="first-section">
                                <div class="image">
                                    <!-- image -->
                                    <img src="<?php echo $image; ?>" alt="Shelter Image">
                                </div>
                                <div class="details-1">
                                    <!-- shelter name -->
                                    <div class="resource-name">
                                        Shelter Name: <?php echo $shelterName; ?>
                                    </div>
                                    <!-- date -->
                                    <div class="date">
                                        Date: <?php echo date('d F Y', strtotime($date)); ?>
                                    </div>
                                    <!-- time -->
                                    <div class="time">
                                        Time: <?php echo $time; ?>
                                    </div>
                                    <!-- capacity -->
                                    <div class="capacity">
                                        Capacity: <?php echo $capacity; ?>
                                    </div>
                                    <!-- location -->
                                    <div class="location">
                                        Location: <?php echo $location; ?>
                                    </div>
                                    <!-- facilities -->
                                    <div class="facilities">
                                        Facilities: <?php echo $facilities; ?>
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

                                        <form action="../user/shelter_list.php">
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
        echo "No shelter found with the provided ID.";
    }
} else {
    echo "Shelter ID not provided.";
}

$conn->close();
?>