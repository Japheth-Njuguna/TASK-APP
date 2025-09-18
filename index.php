<?php
// Signup Form
// Simple PHP signup manager

date_default_timezone_set('Africa/Nairobi');

// Database connection
$servername = "localhost";
$username = "root";
$password = "japhaa";
$dbname = "tasks";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle new user signup
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['email'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $sql = "INSERT INTO users (name, email, created_at) VALUES ('$name', '$email', NOW())";
    $conn->query($sql);
    header('Location: mail.php?name=' . urlencode($name) . '&email=' . urlencode($email));
    exit;
}
?>
<h1>Signup</h1>
<form method="POST">
    <input name="name" placeholder="Name" required>
    <input name="email" type="email" placeholder="Email" required>
    <button type="submit">Sign Up</button>
</form>
