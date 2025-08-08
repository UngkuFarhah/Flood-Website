<?php
include("../database/connect.php");
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    // Redirect to the login page or any other appropriate action
    header("Location: ../auth/donator.php");
    exit();
}

// Retrieve the username from the session
$username = $_SESSION['user_name'];

// Retrieve the user's donatorName from the database
$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT donatorName FROM donators WHERE id = ?");
if ($stmt === false) {
    // Output the error message if query preparation fails
    die('MySQL prepare error: ' . $conn->error);
}
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();


// Retrieve supply details for the current donator
$stmt = $conn->prepare("SELECT 
                            supply.id, 
                            supply.supply_type_id, 
                            supply.date, 
                            supply.expiry_date, 
                            supply.time, 
                            supply.area_cover, 
                            supply.amount_needed, 
                            supply.fileupload, 
                            supply.distribution_status, 
                            supply_type.type_name, 
                            status.name AS status_name
                        FROM supply
                        JOIN supply_type ON supply.supply_type_id = supply_type.id
                        JOIN status ON supply.distribution_status = status.id
                        WHERE supply.compID = ?");

if ($stmt === false) {
    // Output error if query preparation fails
    die('MySQL prepare error: ' . $conn->error);
}

$stmt->bind_param("i", $userId);
$stmt->execute();
$supplyResult = $stmt->get_result();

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
    <title>Donator Supply List</title>
    <link rel="stylesheet" type="text/css" href="donator_supply.css">
    <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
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
                <p class="username"><?php echo $_SESSION['user_name']; ?></p>
            </div>

            <a href="donator_supply.php" class="<?php echo isActivePage('donator_supply.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>Donator Supply List</a>
            <a href="donator_new_supply.php" class="<?php echo isActivePage('donator_new_supply.php') ? 'active' : ''; ?>"><i class="fas fa-calendar"></i>New Supply</a>
            <a href="../auth/logout.php" class="<?php echo isActivePage('logout.php') ? 'active' : ''; ?>"><i class="fas fa-sign-in-alt"></i>Sign Out</a>
        </div>

        <div class="content">
            <center>
                <div class="page-label"> DONATOR SUPPLY LIST PAGE</div>
            </center>
            <center>
                <div style="margin-top: 20px; margin-bottom: 20px;">
                    <form action="donator_supply.php" method="get" style="display: inline;">
                        <button type="submit" class="nav-button-outline">ALL SUPPLY</button>
                    </form>
                    <form action="donator_new_supply.php" method="get" style="display: inline;">
                        <button type="submit" class="nav-button-outline">NEW SUPPLY</button>
                    </form>
                </div>

            </center>
            <table>
                <tr>
                    <th>SUPPLY TYPE</th>
                    <th>DATE</th>
                    <th>TIME</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
                <?php
                while ($supply = $supplyResult->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $supply['type_name'] . "</td>";
                    echo "<td>" . $supply['date'] . "</td>";
                    echo "<td>" . $supply['time'] . "</td>";
                    echo "<td>" . $supply['status_name'] . "</td>";
                    echo '<td>
                        <div class="dropdown">
                            <button class="dropbtn"><i class="fa fa-bars"></i></button>
                            <div class="dropdown-content">
                                <form action="update_supply.php" method="POST">
                                    <input type="hidden" name="supply_id" value="' . $supply['id'] . '">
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