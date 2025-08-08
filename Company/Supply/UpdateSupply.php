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
    $supplyId = $_POST['value'];
    $query = "SELECT supply.*, supply_type.type_name, status.name as status_name 
              FROM supply 
              JOIN supply_type ON supply.supply_type_id = supply_type.id 
              JOIN status ON supply.distribution_status = status.id 
              WHERE supply.id = '$supplyId'";
    $results = $conn->query($query);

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
            
            // Fetch supply type names
            $supplyTypeQuery = "SELECT * FROM supply_type";
            $supplyTypeResults = $conn->query($supplyTypeQuery);

            // Fetch status names
            $statusQuery = "SELECT * FROM status";
            $statusResults = $conn->query($statusQuery);
?>
<!DOCTYPE html>
<html>
<head>
<link rel="icon" href="../../auth/favicon.png" type="image/x-icon">
    <title>Supply Details</title>
    <link rel="stylesheet" href="../../css/resourcedetails.css">
    <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
</head>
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
        <div class="page-label">UPDATE SUPPLY DETAILS PAGE</div>
        <div class="container">
            <form action="../../database/updatesupply_process.php?supplyID=<?php echo $supplyId; ?>" method="POST" enctype="multipart/form-data">
                <!-- first section -->
                <div class="first-section">
                    <div class="image">
                        <!-- image -->
                        <img src="../<?php echo $image; ?>" alt="Supply Image" style="width:100%;">
                    </div>
                    <div class="details-1">
                        <!-- supply type -->
                        <div class="supply-type">
                            Supply Type:
                            <select id="supply-type" name="supply-type">
                                <?php
                                if ($supplyTypeResults->num_rows > 0) {
                                    while ($supplyTypeRow = $supplyTypeResults->fetch_assoc()) {
                                        $selected = ($supplyTypeRow['id'] == $supplyType) ? 'selected' : '';
                                        echo "<option value='{$supplyTypeRow['id']}' $selected>{$supplyTypeRow['type_name']}</option>";
                                    }
                                } else {
                                    echo "<option>No supply types found</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <!-- date -->
                        <div class="date">
                            Date: <input type="date" id="date" name="date" value="<?php echo date('Y-m-d', strtotime($date)); ?>" required>
                        </div>
                        <!-- expiry date -->
                        <div class="expiry-date">
                            Expiry Date: <input type="date" id="expiry-date" name="expiry-date" value="<?php echo date('Y-m-d', strtotime($expiryDate)); ?>" required>
                        </div>
                        <!-- time -->
                        <div class="time">
                            Time: <input type="time" id="time" name="time" value="<?php echo date('H:i', strtotime($time)); ?>" required>
                        </div>
                        <!-- area cover -->
                        <div class="area-cover">
                            Area Cover: 
						<select name="area-cover" required>
							<option value="<?php echo $areaCover; ?>"><?php echo $areaCover; ?></option>
							<option value="Perlis">Perlis</option>
							<option value="Kedah">Kedah</option>
							<option value="Penang">Penang</option>
							<option value="Perak">Perak</option>
							<option value="Selangor">Selangor</option>
							<option value="Negeri Sembilan">Negeri Sembilan</option>
							<option value="Malacca">Melaka</option>
							<option value="Johor">Johor</option>
							<option value="Pahang">Pahang</option>
							<option value="Terengganu">Terengganu</option>
							<option value="Kelantan">Kelantan</option>
							<option value="Sabah">Sabah</option>
							<option value="Sarawak">Sarawak</option>
							<option value="Kuala Lumpur">Kuala Lumpur</option>

						</select>
							
                        </div>
                        <!-- amount needed -->
                        <div class="amount-needed">
                            Amount Needed: <input type="number" id="amount-needed" name="amount-needed" value="<?php echo $amountNeeded; ?>" required>
                        </div>
                        <!-- distribution status -->
                        <div class="distribution-status">
                            Distribution Status:
                            <select id="status" name="status">
                                <?php
                                if ($statusResults->num_rows > 0) {
                                    while ($statusRow = $statusResults->fetch_assoc()) {
                                        $statusName = $statusRow['name'];
                                        $statusID = $statusRow['id'];
                                        $selected = ($distributionStatus == $statusID) ? "selected" : "";
                                        echo "<option value='$statusID' $selected>$statusName</option>";
                                    }
                                } else {
                                    echo "<option>No status found.</option>";
                                }
                                ?>
                            </select>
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
                        <!-- Delete button -->
                        <form action="../../database/deletesupply_process.php?supplyID=<?php echo $supplyId; ?>" method="post" id="delete-form">
                        <button type="button" class="button delete-button" onclick="confirmDelete()">Delete</button>
                        </form>
                        <!-- Back button -->
                        <form action="../../Company/Supply/SupplyList.php" >
                            <button type="submit" class="button">Back</button>
                        </form>
                    </div>
                </div><!-- end third section -->
            </form>

            
            
        </div><!-- end container -->
    </div>
    <script>
        function confirmDelete() {
            var confirmed = confirm("Are you sure you want to delete this supply?");
            if (confirmed) {
                document.getElementById("delete-form").submit();
            }
        }
    </script>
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
