<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livres - List</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../menu/header.php' ?>

    <div class="container mt-5">
        <h1 class="text-center">Liste des Livres</h1>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Auteur</th>
                    <th>Date de publication</th>
                    <th>Statut</th>
                    <th colspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre): ?>
                    <tr>
                        <td><a href="<?= BASE_URL ?>/utilisateur/livres/<?= $livre['id'] ?>"><?= htmlspecialchars($livre['id']) ?></a></td>
                        <td><?= htmlspecialchars($livre['titre']) ?></td>
                        <td><?= htmlspecialchars($livre['description']) ?></td>
                        <td><?= htmlspecialchars($livre['auteur']) ?></td>
                        <td><?= htmlspecialchars($livre['date_publication']) ?></td>
                        <td><button class="btn btn-sm <?= htmlspecialchars($livre['is_disponible']) ? 'btn-success' : 'btn-danger' ?>"><?= htmlspecialchars($livre['is_disponible']) ? 'Disponible' : 'En cours' ?></button></td>
                        <td>
                            <?php if ($livre['is_disponible']): ?>
                                <a href="<?= BASE_URL ?>/utilisateur/emprunts/showForm/<?= $livre['id'] ?>" class="btn btn-sm btn-primary">Emprunter</a>
                            <?php endif; ?>
                        </td>
                        <td><a href="<?= BASE_URL ?>/utilisateur/livres/<?= $livre['id'] ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>