<?php
// Start the session
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the login page or any other appropriate action
echo "<script>alert('Successfully Logout'); window.location.href = '../auth/landingpage.php';</script>";
exit();
?>
