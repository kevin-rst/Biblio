<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$home = '/';
if (isset($_SESSION['user']['role'])) {
    $home = $_SESSION['user']['role'] === 'admin' ? '/admin' : '/utilisateur';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>401 - Unauthorized</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">401 - Unauthorized</h1>
        <p class="text-center">You're not authorized to access this page.</p>

        <p class="text-center">
            <a href="<?= BASE_URL ?><?= $home ?>" class="btn btn-primary">Go to Home</a>
        </p>
    </div>
</body>
</html>