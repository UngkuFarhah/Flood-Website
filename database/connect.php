<?php
// Database configuration
$host = 'localhost';
$database = 'webdb';
$username = 'root';
$password = '';

// Establish database connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
else{
    //echo "Successfully connected";
}
?>
