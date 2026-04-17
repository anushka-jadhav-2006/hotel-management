<?php
// ==========================================
// db.php
// Database Connection File
// Project: Royal Stay Hotel
// ==========================================

// Database Server Name
$servername = "localhost";

// MySQL Username
$username = "root";

// MySQL Password (blank in XAMPP default)
$password = "";

// Database Name
$database = "royal_stay_hotel";


// Create Connection
$conn = mysqli_connect($servername, $username, $password, $database);


// Check Connection
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// If connected successfully
// echo "Connected Successfully";
?>