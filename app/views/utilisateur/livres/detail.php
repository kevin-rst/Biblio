<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livres - Detail</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../menu/header.php' ?>

    <div class="container mt-5">
        <h1 class="text-center">Détails du livre No. <?= htmlspecialchars($livre['id']) ?></h1>
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($livre['titre']) ?></h5>
                <p class="card-text"><strong>Auteur:</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
                <p class="card-text"><strong>Date de publication:</strong> <?= htmlspecialchars($livre['date_publication']) ?></p>
                <p class="card-text"><strong>Description:</strong> <?= nl2br(htmlspecialchars($livre['description'])) ?></p>

                <?php if ($livre['is_disponible']): ?>
                    <p class="card-text"><strong>Statut:</strong> <span class="text-success">Disponible</span></p>
                    <a href="<?= BASE_URL ?>/utilisateur/emprunts/showForm/<?= $livre['id'] ?>"><button>Emprunter</button></a>
                <?php else: ?>
                    <p class="card-text"><strong>Statut:</strong> <span class="text-danger">En cours d'emprunt</span></p>
                <?php endif; ?>
            </div>
        </div>

        <a href="<?= BASE_URL ?>/utilisateur/livres" class="btn btn-secondary mt-4">Retour à la liste</a>
    </div>
</body>
</html>