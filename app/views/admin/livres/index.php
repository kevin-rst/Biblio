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

        <a href="<?= BASE_URL ?>/admin/livres/showForm"><button>Ajouter un livre</button></a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Auteur</th>
                    <th>Date de publication</th>
                    <th colspan="3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre): ?>
                    <tr>
                        <td><a href="<?= BASE_URL ?>/admin/livres/<?= $livre['id'] ?>"><?= htmlspecialchars($livre['id']) ?></a></td>
                        <td><?= htmlspecialchars($livre['titre']) ?></td>
                        <td><?= htmlspecialchars($livre['description']) ?></td>
                        <td><?= htmlspecialchars($livre['auteur']) ?></td>
                        <td><?= htmlspecialchars($livre['date_publication']) ?></td>
                        <td><a href="<?= BASE_URL ?>/admin/livres/<?= $livre['id'] ?>">Voir</a></td>
                        <td><a href="<?= BASE_URL ?>/admin/livres/showForm/<?= $livre['id'] ?>">Modifier</a></td>
                        <td><a href="#">Supprimer</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>