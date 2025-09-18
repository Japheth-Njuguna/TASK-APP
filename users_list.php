<?php
require 'db_connect.php'; // your PDO/MySQLi connection

$stmt = $pdo->query("SELECT id, name, email FROM users ORDER BY name ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>User List</title></head>
<body>
<h2>Registered Users</h2>
<ol>
<?php foreach ($users as $user): ?>
    <li><?= htmlspecialchars($user['name']) ?> – <?= htmlspecialchars($user['email']) ?></li>
<?php endforeach; ?>
</ol>
</body>
</html>
