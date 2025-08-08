<?php
include("../../database/connect.php");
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

function isActivePage($page) {
    return basename($_SERVER['PHP_SELF']) == $page;
}

if (isset($_POST['value'])) {
    $shelterId = $_POST['value'];
    $query = "SELECT shelters.*, status.name as status_name 
              FROM shelters 
              JOIN status ON shelters.status = status.id 
              WHERE shelters.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $shelterId);
    $stmt->execute();
    $results = $stmt->get_result();

    if ($results->num_rows > 0) {
        $row = $results->fetch_assoc();
        $name = $row['name'];
        $status = $row['status'];
        $date = $row['date'];
        $time = $row['time'];
        $capacity = $row['capacity'];
        $location = $row['location'];
        $facilities = $row['facilities'];
        $image = $row['image'];
        
        // Fetch status names
        $statusQuery = "SELECT * FROM status";
        $statusResults = $conn->query($statusQuery);
?>
<!DOCTYPE html>
<html>
<head>
<link rel="icon" href="../../auth/favicon.png" type="image/x-icon">
    <title>Shelter Details</title>
    <link rel="stylesheet" href="../../css/resourcedetails.css">
    <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <style>
        .button-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            gap: 10px; /* Adjust this value for the desired gap between buttons */
        }
        .button {
            padding: 10px 20px;
        }
        .delete-button {
            background-color: red;
            color: white;
        }
    </style>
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
            <img src="../../auth/logo.png" alt="Image">
            <p class="username"><?php echo $_SESSION['user_name']?></p>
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
        <div class="page-label">UPDATE SHELTER DETAILS PAGE</div>
        <div class="container">
            <form action="../../database/updateshelter_process.php?shelterID=<?php echo $shelterId; ?>" method="POST" enctype="multipart/form-data">
                <!-- first section -->
                <div class="first-section">
                    <div class="image">
                        <!-- image -->
                        <img src="<?php echo $image; ?>" alt="Shelter Image" style="width:100%;">
                    </div>
                    <div class="details-1">
                        <!-- shelter name -->
                        <div class="shelter-name">
                            Shelter Name:
                            <input type="text" id="shelter-name" name="shelter-name" value="<?php echo $name; ?>" required>
                        </div>
                        <!-- status -->
                        <div class="status">
                            Status:
                            <select id="status" name="status">
                                <?php
                                if ($statusResults->num_rows > 0) {
                                    while ($statusRow = $statusResults->fetch_assoc()) {
                                        $statusName = $statusRow['name'];
                                        $statusID = $statusRow['id'];
                                        $selected = ($status == $statusID) ? "selected" : "";
                                        echo "<option value='$statusID' $selected>$statusName</option>";
                                    }
                                } else {
                                    echo "<option>No status found.</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <!-- date -->
                        <div class="date">
                            Date: <input type="date" id="date" name="date" value="<?php echo date('Y-m-d', strtotime($date)); ?>" required>
                        </div>
                        <!-- time -->
                        <div class="time">
                            Time: <input type="time" id="time" name="time" value="<?php echo date('H:i', strtotime($time)); ?>" required>
                        </div>
                        <!-- capacity -->
                        <div class="capacity">
                            Capacity: <input type="number" id="capacity" name="capacity" value="<?php echo $capacity; ?>" required>
                        </div>
                        <!-- location -->
                        <div class="location">
                            Location: <input type="text" id="location" name="location" value="<?php echo $location; ?>" required>
							<select name="location" required>
								<option value="<?php echo $location; ?>"><?php echo $location; ?></option>
								<option value="Perlis">Perlis</option>
								<option value="Kedah">Kedah</option>
								<option value="Penang">Penang</option>
								<option value="Perak">Perak</option>
								<option value="Selangor">Selangor</option>
								<option value="Negeri Sembilan">Negeri Sembilan</option>
								<option value="Malacca">Malacca</option>
								<option value="Johor">Johor</option>
								<option value="Pahang">Pahang</option>
								<option value="Terengganu">Terengganu</option>
								<option value="Kelantan">Kelantan</option>
								<option value="Sabah">Sabah</option>
								<option value="Sarawak">Sarawak</option>
								<option value="Kuala Lumpur">Kuala Lumpur</option>
							</select>
                        </div>
                        <!-- facilities provided -->
                        <div class="facilities-provided">
                            Facilities Provided: <textarea id="facilities-provided" name="facilities-provided" rows="4" required><?php echo $facilities; ?></textarea>
                        </div>
                    </div><!-- end details-1 -->
                </div><!-- end first section -->

                <div class="divider"></div>

                <!-- second section -->
                <div class="second-section">
                    <!-- image upload -->
                    <div class="image-upload">
                        <label for="fileupload">Upload Photo:</label>
                        <input type="file" name="fileupload" id="fileupload" accept="image/*" required>
                    </div>
                </div><!-- end second section -->

                <div class="divider"></div>

                <!-- third section -->
                <div class="third-section">
                    <div class="button-container">
                        <!-- Update button -->
                        <button type="submit" class="button">Update</button>
                   
            </form>

            <!-- Delete form -->
            <form action="../../database/deleteshelter_process.php?shelterID=<?php echo $shelterId; ?>" method="post" id="delete-form">
                    <button type="button" class="button delete-button" onclick="confirmDelete()">Delete</button>
            </form>
            
            <!-- Back button -->
            <form action="../../Company/Shelter/ShelterList.php">
                    <button type="submit" class="button">Back</button>
            </form>
             </div>
                </div><!-- end third section -->
        </div><!-- end container -->
    </div>
    <script>
        function confirmDelete() {
            var confirmed = confirm("Are you sure you want to delete this shelter?");
            if (confirmed) {
                document.getElementById("delete-form").submit();
            }
        }
    </script>
</body>
</html>
<?php
    } else {
        echo "No shelter found with the provided ID.";
    }
    $stmt->close();
} else {
    echo "Shelter ID not provided.";
}

$conn->close();
?>
