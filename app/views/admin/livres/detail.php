<?php
$dateActuelle = new DateTime();
?>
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

                <a href="<?= BASE_URL ?>/admin/livres/showForm/<?= $livre['id'] ?>"><button>Modifier</button></a>
                <a href="#"><button>Supprimer</button></a>
            </div>
        </div>

        <h2 class="mt-5">Historique des emprunts</h2>
        <?php if (!empty($emprunts)): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Emprunteur</th>
                        <th>Date d'emprunt</th>
                        <th>Date de retour prévue</th>
                        <th>Date de retour</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($emprunts as $emprunt):
                        $dateRetourPrevue = new DateTime($emprunt['date_retour_prevue']);
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($emprunt['id']) ?></td>
                            <td><?= htmlspecialchars($emprunt['utilisateur_nom']) ?></td>
                            <td><?= htmlspecialchars($emprunt['date_emprunt']) ?></td>
                            <td><?= htmlspecialchars($emprunt['date_retour_prevue']) ?></td>    
                            <td><?= htmlspecialchars($emprunt['date_retour'] ? $emprunt['date_retour'] : '-') ?></td>
                            <td>
                                <?php if ($emprunt['date_retour']): ?>
                                    <span class="text-success">Retourné</span>
                                <?php elseif ($dateRetourPrevue < $dateActuelle): ?>
                                    <span class="text-danger">En retard</span>
                                <?php elseif ($emprunt['date_retour'] === null): ?>
                                    <span class="text-warning">En cours</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!$emprunt['date_retour'] && $dateRetourPrevue < $dateActuelle ): ?>
                                    <a href="<?= BASE_URL ?>/admin/livres/signaler/<?= $emprunt['id'] ?>" class="btn btn-danger btn-sm">Signaler</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="mt-3">Aucun emprunt associé à ce livre.</p>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/admin/livres" class="btn btn-secondary mt-4">Retour à la liste</a>
    </div>
</body>
</html>