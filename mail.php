<?php
// Validate email and send welcome email
if (!isset($_GET['name'], $_GET['email'])) {
    die('Missing parameters.');
}
$name = htmlspecialchars($_GET['name']);
$email = htmlspecialchars($_GET['email']);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email address.');
}

$subject = "Welcome to Task App, $name!";
$message = "Hi $name,\n\nThank you for signing up for Task App!";
$headers = "From: noreply@taskapp.local";

// Uncomment the next line to actually send email (requires mail server)
// mail($email, $subject, $message, $headers);

print "<h1>Welcome, $name!</h1>";
print "<p>A welcome email would be sent to <b>$email</b>.</p>";
?>
