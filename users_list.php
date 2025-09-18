<?php
require_once 'db.php';
$result = $conn->query("SELECT name, email, created_at FROM users ORDER BY created_at DESC");
print "<h1>Users List</h1><ol>";
$num = 1;
while ($row = $result->fetch_assoc()) {
    print "<li>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['email']) . ")" . "</li>";
    $num++;
}
print "</ol>";
$conn->close();
?>
