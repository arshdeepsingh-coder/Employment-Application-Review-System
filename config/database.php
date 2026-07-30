<?php
// Database Configuration

$host = "localhost";
$dbname = "ears_db";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8");
?>