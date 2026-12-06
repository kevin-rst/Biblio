<?php
require_once __DIR__ . '/../../../utils/utils.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprunts - Form</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/bootstrap.min.css">
    <script src="<?= BASE_URL ?>/public/assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../menu/header.php' ?>

    <div class="container mt-5">
        <?php if ($success): ?>
            <div class="alert alert-success" role="alert">
                L'emprunt a été effectué avec succès.
            </div>
        <?php endif; ?>

        <h1 class="text-center">Réaliser un emprunt</h1>
        <form action="<?= BASE_URL ?>/utilisateur/emprunts" method="POST">
            <div class="mb-3">
                <label for="livre_id" class="form-label">Livre :</label>
                <select class="form-control <?= cls_invalid($errors, 'livre_id') ?>" id="livre_id" name="livre_id" required>
                    <option value="">Sélectionnez un livre</option>
                    <?php foreach ($livres as $livre): ?>
                        <option value="<?= $livre['id'] ?>" <?= e($values['livre_id']) == $livre['id'] ? 'selected' : '' ?>><?= $livre['titre'] ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= e($errors['livre_id'] ?? '') ?></div>
            </div>
            <div class="mb-3">
                <label for="duree_jours" class="form-label">Durée (jours) :</label>
                <input type="number" class="form-control <?= cls_invalid($errors, 'duree_jours') ?>" id="duree_jours" value="<?= e($values['duree_jours']) ?>" name="duree_jours" required>
                <div class="invalid-feedback"><?= e($errors['duree_jours'] ?? '') ?></div>  
            </div>
            <button type="submit" class="btn btn-primary">Emprunter</button>
            <a href="<?= BASE_URL ?>/utilisateur/emprunts" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>