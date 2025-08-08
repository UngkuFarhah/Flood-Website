<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    // Redirect to the login page or any other appropriate action
    header("Location: ../auth/login.php");
    exit();
}

// Include database connection
include '../database/connect.php';

// Get user email from session
$userEmail = $_SESSION['user_email']; // Assuming user email is stored in the session

// Query to fetch all requests made by the logged-in user
$query = "SELECT rr.*, st.type_name, s. amount_needed, s. area_cover
FROM resource_requests rr
JOIN supply s ON rr. resource_id = s.id JOIN supply_type st ON st.id = s.supply_type_id
WHERE rr.user_email =? ";

function isActivePage($page)
{
    return basename($_SERVER['PHP_SELF']) == $page;
}

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
<link rel="icon" href="../auth/favicon.png" type="image/x-icon">
    <title>Supply List Page</title>
    <link rel="stylesheet" type="text/css" href="../user_css/resourcedetail.css">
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

        <div class="content">
            <center>
                <div class="page-label"> ADMIN SUPPLY LIST PAGE</div>
            </center>
            <center>
                <div style="margin-top: 20px; margin-bottom: 20px;">
                    <form action="SupplyList.php" method="get" style="display: inline;">
                        <button type="submit" class="nav-button-outline">ALL SUPPLY</button>
                    </form>
                </div>
            </center>

            <table>
                <tr>
                    <th>Resource Type</th>
                    <th>Resource Name</th>
                    <th>Status</th>
                    <th>Request Date</th>
                </tr>

                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['resource_type']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['type_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['request_status']) . "</td>"; // You can display status based on status codes
                        echo "<td>" . date('d F Y', strtotime($row['request_date'])) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No requests found.</td></tr>";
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

<?php
$stmt->close();
$conn->close();
?>