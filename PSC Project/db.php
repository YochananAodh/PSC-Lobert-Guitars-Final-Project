<?php
// db.php - The bridge to your database
$servername = "127.0.0.1"; // Using IP prevents IPv6 resolution delays on local setups
$username = "root";        // XAMPP default username
$password = "";            // XAMPP default password (blank)
$dbname = "lobert_db";
$port = 3306;              // Pass the port as an integer variable

// Create connection with explicitly separated port
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
