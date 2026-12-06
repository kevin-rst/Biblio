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
    <title>Accueil</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include __DIR__ . '/menu/header.php' ?>

    <div class="container mt-5">
        <h1 class="text-center">Bienvenue sur la page d'accueil</h1>
        <p class="text-center">Vous êtes connecté en tant que : <?= $_SESSION['user']['role'] ?></p>
    </div>
</body>
</html>