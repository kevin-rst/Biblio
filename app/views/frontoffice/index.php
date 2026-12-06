<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body>
    <p><?= htmlspecialchars($_SESSION['user']['nom'] ?? 'Guest') ?></p>
    <a href="/logout">Logout</a>
</body>
</html>