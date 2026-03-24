<?php
// Database configuration
$host = "localhost";
$user = "root";
$password = "";
$database = "community_incident_reporting_systems_db"; // remove .db

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8");
?>