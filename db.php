<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hardware_inventory";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

?>