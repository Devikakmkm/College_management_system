<?php
$servername = "localhost";
$username = "root";
$password = ""; // Default password for XAMPP is empty
$dbname = "web_project"; // Make sure this matches your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>
