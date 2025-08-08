<?php
session_start();

// // Unset all of the session variables.
// unset($_SESSION['username']);
// unset($_SESSION['user_id']);

// Clear all session variables
$_SESSION = array();

// Finally, destroy the session.
session_destroy();

// Redirect the user to the login page.
header("Location: ../auth/landingpage.php");
exit;
?>