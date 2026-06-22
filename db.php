<?php
// db.php
$servername = "localhost";   // usually localhost
$username   = "root";        // your MySQL username
$password   = "";            // your MySQL password (set it if you have one)
$dbname     = "anime_quiz_mini";  // database name from schema.sql

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
