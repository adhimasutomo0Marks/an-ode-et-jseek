<?php
// Database configuration
$servername = "your-rds-endpoint.amazonaws.com"; // Your RDS endpoint
$username = "jobseeker"; // Your RDS username
$password = "YourPassword"; // Your RDS password
$dbname = "job_seekers";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Unable to connect to database. Please try again later.");
}

// Set charset to utf8
$conn->set_charset("utf8mb4");
?>
