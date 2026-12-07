<?php 
require_once __DIR__ . '/../../../includes/utils.php'; 
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
?>

<header>
    <nav>
        <a href="<?= BASE_URL ?>/admin">Dashboard</a>
        <a href="<?= BASE_URL ?>/admin/utilisateurs">Utilisateurs</a>
        <a href="<?= BASE_URL ?>/admin/livres">Livres</a>
        <a href="<?= BASE_URL ?>/admin/emprunts">Emprunts</a>
        <a href="<?= BASE_URL ?>/admin/profil">Profil & Paramètres</a>
        <a href="<?= BASE_URL ?>/logout">Déconnexion</a>
    </nav>

    <?php if ($flashSuccess): ?>
        <div class="alert alert-success" role="alert">
            <?= e($flashSuccess) ?>
        </div>
    <?php elseif ($flashError): ?>
        <div class="alert alert-danger" role="alert">
            <?= e($flashError) ?>
        </div>
    <?php endif; ?>
</header>