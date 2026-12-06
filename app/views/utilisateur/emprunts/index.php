<?php 
$dateActuelle = new DateTime();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprunts - List</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../menu/header.php' ?>

    <div class="container mt-5">
        <h1 class="text-center">Liste des emprunts</h1>

        <a href="<?= BASE_URL ?>/utilisateur/emprunts/showForm"><button>Emprunter un livre</button></a>

        <?php if (!empty($emprunts)): ?>
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Livre</th>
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
                            <td><?= htmlspecialchars($emprunt['livre_titre']) ?></td>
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
                                <?php if (!$emprunt['date_retour']): ?>
                                    <a href="<?= BASE_URL ?>/utilisateur/emprunts/retourner/<?= $emprunt['id'] ?>" class="btn btn-danger btn-sm">Retourner</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="mt-3">Aucun emprunt associé à vous.</p>
        <?php endif; ?>
    </div>
</body>
</html>