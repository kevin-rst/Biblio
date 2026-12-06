<?php 
$dateActuelle = new DateTime();
$dateArrivee = new DateTime($utilisateur['date_arrivee']);
$anciennete = $dateArrivee->diff($dateActuelle)->y;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../menu/header.php' ?>
    
    <div class="container mt-5">
        <h1 class="text-center">Profil</h1>
        <p class="text-center">Nom: <?= htmlspecialchars($utilisateur['nom']) ?></p>
        <p class="text-center">Email: <?= htmlspecialchars($utilisateur['email']) ?></p>
        <p class="text-center">Ancienneté: <?= htmlspecialchars($anciennete) ?> ans</p>
        <p class="text-center">Compte: <span class="badge bg-<?= $utilisateur['actif'] ? 'success' : 'danger' ?>"><?= htmlspecialchars($utilisateur['actif'] ? 'Actif' : 'Inactif') ?></span></p>

        <div>
            <a href="<?= BASE_URL ?>/utilisateur/profil/showForm/<?= $utilisateur['id'] ?>"><button class="btn btn-primary">Modifier le profil</button></a>
            <a href="<?= BASE_URL ?>/utilisateur/profil/showMdpForm/<?= $utilisateur['id'] ?>" class="btn btn-secondary">Modifier le mot de passe</a>
        </div>

        <?php if (count($notifications) > 0) : ?>
            <h4 class="mt-4">Notifications</h4>
            <div class="list-group">
                <?php foreach ($notifications as $notification) : ?>
                    <div class="list-group-item">
                        <small><span class="fw-bold"><?= htmlspecialchars($notification['expediteur_nom']) ?></span> (<?= htmlspecialchars($notification['expediteur_email']) ?>)</small>
                        <p><?= htmlspecialchars($notification['message']) ?></p>
                        <small class="text-muted"><?= htmlspecialchars($notification['date_notification']) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
        <p class="text-center">Aucune notification disponible.</p>
        <?php endif; ?>
    </div>
</body>
</html>