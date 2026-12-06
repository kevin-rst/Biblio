<?php
require_once __DIR__ . '/../../../utils/utils.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livres - Form</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../menu/header.php' ?>
    
    <div class="container mt-5">
        <?php if (!empty($success)): ?>
            <div class="alert alert-success" role="alert">
                Le livre a été ajouté avec succès.
            </div>
        <?php endif; ?>

        <h1 class="text-center">Ajouter un nouveau livre</h1>
        <form action="<?= BASE_URL ?>/admin/livres" method="POST">
            <input type="hidden" name="id" value="<?= e($values['id']) ?>">

            <div class="mb-3">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" class="form-control <?= cls_invalid($errors, 'titre') ?>" id="titre" name="titre" value="<?= e($values['titre']) ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['titre'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control <?= cls_invalid($errors, 'description') ?>" id="description" name="description" rows="3" required><?= e($values['description']) ?></textarea>
                <div class="invalid-feedback">
                    <?= e($errors['description'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="auteur" class="form-label">Auteur</label>
                <input type="text" class="form-control <?= cls_invalid($errors, 'auteur') ?>" id="auteur" name="auteur" value="<?= e($values['auteur']) ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['auteur'] ?? '') ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="date_publication" class="form-label">Date de publication</label>
                <input type="date" class="form-control <?= cls_invalid($errors, 'date_publication') ?>" id="date_publication" name="date_publication" value="<?= e($values['date_publication']) ?>" required>
                <div class="invalid-feedback">
                    <?= e($errors['date_publication'] ?? '') ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Ajouter le livre</button>
            <a href="<?= BASE_URL ?>/admin/livres" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>