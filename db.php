<?php
// Start session only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$hostname = "localhost";
$username = "root";
$password = "";
$database = "crm_ticket";

$conn = mysqli_connect($hostname, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
