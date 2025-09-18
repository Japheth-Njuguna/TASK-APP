<?php
// Database connection for Task App
$servername = "localhost";
$username = "root";
$password = "japhaa";
$dbname = "tasks";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
