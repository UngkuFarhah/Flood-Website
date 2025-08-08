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

// Retrieve user's compImage and compName from the database
$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT compName FROM admin WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $compName = $row['compName'];
}

// Retrieve supply types from the database
$stmt = $conn->prepare("SELECT type_name FROM supply_type");
$stmt->execute();
$result = $stmt->get_result();

$categories = array();

while ($row = $result->fetch_assoc()) {
    $categories[] = $row['type_name'];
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
<link rel="icon" href="../../auth/favicon.png" type="image/x-icon">
    <title>Supply Register Page</title>
    <link rel="stylesheet" type="text/css" href="../../css/addnewresoucelist.css">
    <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
</head>
<style>
 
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
            <img src="../../auth/logo.png" alt="Image">
            <p class="username"><?php echo $_SESSION['user_name']?></p>
        </div>
        
      <a href="../../Company/Supply/SupplyList.php" class="active"><i class="fas fa-calendar"></i>Supply List</a>        
        <a href="../../Company/Shelter/ShelterList.php" class="<?php echo isActivePage('ShelterList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Shelter List</a>
        <a href="../../Company/Transport/TransportList.php" class="<?php echo isActivePage('TransportList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Transport List</a>
        <a href="../../Company/Recovery/RecoveryList.php" class="<?php echo isActivePage('RecoveryList.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Recovery List</a>
        <a href="../../Company/ResourceRequestList.php" class="<?php echo isActivePage('ResourceRequestList.php') ? 'active' : ''; ?>"><i class="fas fa-users"></i>Request Status</a>
        <a href="../../Company/Settings.php" class="<?php echo isActivePage('Settings.php') ? 'active' : ''; ?>"><i class="fas fa-cog"></i>Settings</a>
        <a href="../../auth/logout.php" class="<?php echo isActivePage('logout.php') ? 'active' : ''; ?>"><i class="fas fa-sign-in-alt"></i>Sign Out</a>
    </div>

     <div class="content">
            <center>
                <div class="page-label"> ADMIN SUPPLY REQUEST PAGE</div>
            </center>
            <center>
                <div style="margin-top: 20px; margin-bottom: 20px;">
                    <form action="SupplyList.php" method="get" style="display: inline;">
                        <button type="submit" class="nav-button-outline">ALL SUPPLY</button>
                    </form>
                    <form action="NewSupplyList.php" method="get" style="display: inline;">
                        <button type="submit" class="nav-button-outline">SUPPLY REQUEST LIST</button>
                    </form>
                </div>
            </center>

        <form action="../../database/addsupply_process.php" method="POST" enctype="multipart/form-data">
            <table>
                <tr>
                    <td>
                        <label>SUPPLY TYPE</label><br>
                        <select name="supply_type" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <label>DATE</label><br>
                        <input type="date" name="date" required>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label>EXPIRY DATE</label><br>
                        <input type="date" name="expiry_date" required>
                    </td>
                    <td>
                        <label>TIME</label><br>
                        <input type="time" name="time" required>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label>AREA COVER</label><br>
						<select name="area_cover" required>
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
                    </td>
                    <td>
                        <label>AMOUNT OF ITEMS IN HAND</label><br>
                        <input type="number" name="amount_needed" required>
                    </td>
                </tr>
                <tr>
                 
                    <td>
                        <label>UPLOAD PHOTO</label><br>
                        <input type="file" name="fileupload" id="fileupload" accept="image/*" required>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button class="add-new-button" type="submit">ADD NEW</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>
</body>
</html>
