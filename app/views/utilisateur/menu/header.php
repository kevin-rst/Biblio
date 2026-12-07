<?php require_once __DIR__ . '/../../../includes/utils.php'; 
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
?>

<header>
    <nav>
        <a href="<?= BASE_URL ?>/utilisateur">Accueil</a>
        <a href="<?= BASE_URL ?>/utilisateur/livres">Livres</a>
        <a href="<?= BASE_URL ?>/utilisateur/emprunts">Emprunts</a>
        <a href="<?= BASE_URL ?>/utilisateur/profil">Profil & Paramètres</a>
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