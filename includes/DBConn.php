<?php
// DBConn.php
// Database connection using improved MySQLi
// Include this file in every PHP script that needs the database

$host     = "localhost";
$dbname   = "ClothingStore";
$username = "root";
$password = "";  // XAMPP default = no password

// Create the connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check if connection worked
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>